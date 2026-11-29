<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * تسجيل فاتورة + دفعة مكتملة + إيداع محفظة المنصة + معاملة محاسبية
 * لمسارات الدفع اليدوي (إيصال تحويل) بعد موافقة الأدمن.
 */
class ManualInboundPaymentRecorder
{
    /**
     * @param  array{
     *   user_id:int,
     *   amount:float|int|string,
     *   original_amount?:float|int|string|null,
     *   discount_amount?:float|int|string|null,
     *   invoice_type:string,
     *   invoice_description:string,
     *   item_description?:string|null,
     *   payment_method:string,
     *   wallet_id?:int|null,
     *   require_wallet?:bool,
     *   transaction_category?:string,
     *   transaction_description?:string|null,
     *   notes?:string|null,
     *   metadata?:array<string,mixed>,
     *   processed_by?:int|null,
     * }  $opts
     * @return array{invoice: Invoice, payment: Payment, transaction: Transaction, wallet: ?Wallet}
     */
    public static function record(array $opts): array
    {
        $amount = round((float) ($opts['amount'] ?? 0), 2);
        if ($amount < 0) {
            throw new \InvalidArgumentException('المبلغ غير صالح.');
        }

        $original = round((float) ($opts['original_amount'] ?? $amount), 2);
        $discount = round((float) ($opts['discount_amount'] ?? max(0, $original - $amount)), 2);
        $walletId = isset($opts['wallet_id']) && $opts['wallet_id'] !== '' ? (int) $opts['wallet_id'] : null;
        $requireWallet = (bool) ($opts['require_wallet'] ?? in_array(($opts['payment_method'] ?? ''), ['bank_transfer', 'wallet'], true));

        if ($requireWallet && ! $walletId) {
            throw new \RuntimeException('يجب تحديد حساب الاستلام (محفظة/تحويل بنكي) قبل الموافقة.');
        }

        $wallet = null;
        if ($walletId) {
            $wallet = Wallet::query()->whereKey($walletId)->first();
            if (! $wallet || ! $wallet->is_active) {
                throw new \RuntimeException('حساب الاستلام غير موجود أو غير مفعّل.');
            }
        }

        $paymentMethodMap = [
            'bank_transfer' => 'bank_transfer',
            'cash' => 'cash',
            'online' => 'online',
            'wallet' => 'wallet',
            'other' => 'other',
        ];
        $paymentMethod = $paymentMethodMap[$opts['payment_method'] ?? 'other'] ?? 'other';

        $invoiceNumber = 'INV-'.str_pad((string) (Invoice::count() + 1), 8, '0', STR_PAD_LEFT);
        $itemDescription = (string) ($opts['item_description'] ?? $opts['invoice_description']);

        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'user_id' => (int) $opts['user_id'],
            'type' => $opts['invoice_type'],
            'description' => $opts['invoice_description'],
            'subtotal' => $original,
            'tax_amount' => 0,
            'discount_amount' => $discount,
            'total_amount' => $amount,
            'status' => 'paid',
            'due_date' => now(),
            'paid_at' => now(),
            'notes' => $opts['notes'] ?? null,
            'items' => [
                [
                    'description' => $itemDescription,
                    'quantity' => 1,
                    'price' => $original,
                    'total' => $original,
                ],
            ],
        ]);

        $paymentNumber = 'PAY-'.now()->format('YmdHis').'-'.strtoupper(Str::random(4));
        $processedBy = $opts['processed_by'] ?? Auth::id();

        $payment = Payment::create([
            'payment_number' => $paymentNumber,
            'invoice_id' => $invoice->id,
            'user_id' => (int) $opts['user_id'],
            'payment_method' => $paymentMethod,
            'wallet_id' => $wallet?->id,
            'amount' => $amount,
            'currency' => currency_code(),
            'status' => 'completed',
            'paid_at' => now(),
            'processed_by' => $processedBy,
            'notes' => $opts['notes'] ?? null,
        ]);

        if ($wallet && $amount > 0) {
            $wallet->deposit(
                $amount,
                $payment->id,
                null,
                'إيداع يدوي — فاتورة '.$invoice->invoice_number.($opts['transaction_description'] ? ' — '.$opts['transaction_description'] : '')
            );
        }

        $transactionNumber = 'TXN-'.now()->format('YmdHisu').'-'.strtoupper(Str::random(6));
        $transaction = Transaction::create([
            'transaction_number' => $transactionNumber,
            'user_id' => (int) $opts['user_id'],
            'payment_id' => $payment->id,
            'invoice_id' => $invoice->id,
            'expense_id' => null,
            'subscription_id' => null,
            'type' => 'credit',
            'category' => $opts['transaction_category'] ?? 'other',
            'amount' => $amount,
            'currency' => currency_code(),
            'description' => $opts['transaction_description'] ?? $opts['invoice_description'],
            'status' => 'completed',
            'metadata' => array_merge($opts['metadata'] ?? [], [
                'invoice_id' => $invoice->id,
                'payment_id' => $payment->id,
                'wallet_id' => $wallet?->id,
            ]),
            'created_by' => $processedBy,
        ]);

        if ($wallet) {
            $walletTxn = WalletTransaction::query()
                ->where('wallet_id', $wallet->id)
                ->where('payment_id', $payment->id)
                ->where('type', 'deposit')
                ->latest('id')
                ->first();
            if ($walletTxn && \Illuminate\Support\Facades\Schema::hasColumn($walletTxn->getTable(), 'transaction_id')) {
                $walletTxn->update(['transaction_id' => $transaction->id]);
            }
        }

        return [
            'invoice' => $invoice,
            'payment' => $payment,
            'transaction' => $transaction,
            'wallet' => $wallet,
        ];
    }
}
