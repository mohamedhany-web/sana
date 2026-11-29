<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'account_number',
        'bank_name',
        'account_holder',
        'notes',
        'is_active',
        'balance',
        'pending_balance',
        'currency',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'pending_balance' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /** أنواع حسابات الاستلام المعروضة للتحويل اليدوي من الموقع */
    public const RECEIVING_TYPES = ['vodafone_cash', 'instapay', 'bank_transfer'];

    /**
     * خريطة أنواع المحافظ
     */
    public static function typeLabels(): array
    {
        return [
            'vodafone_cash' => 'فودافون كاش',
            'instapay' => 'إنستا باي',
            'bank_transfer' => 'تحويل بنكي',
            'cash' => 'كاش',
            'other' => 'أخرى',
        ];
    }

    /**
     * محافظ/حسابات استلام المنصة (تحويل أو بنكي) الظاهرة في الشيك أوت العام.
     */
    public static function receivingAccountsQuery(bool $activeOnly = true)
    {
        $query = static::query()
            ->whereIn('type', self::RECEIVING_TYPES)
            ->where(function ($q) {
                $q->whereNotNull('account_number')->orWhereNotNull('name');
            })
            ->orderBy('type')
            ->orderBy('name');

        if ($activeOnly) {
            $query->where('is_active', true);
        }

        return $query;
    }

    public function isReceivingAccount(): bool
    {
        return in_array((string) $this->type, self::RECEIVING_TYPES, true);
    }

    public function displayLabel(): string
    {
        $parts = array_filter([
            $this->name ?: static::typeLabel($this->type),
            $this->account_number,
            $this->bank_name,
        ]);

        return implode(' — ', $parts) ?: static::typeLabel($this->type);
    }

    /**
     * الحصول على تسمية نوع محدد
     */
    public static function typeLabel(?string $type): string
    {
        if ($type === null || $type === '') {
            return 'غير محدد';
        }

        return static::typeLabels()[$type] ?? $type;
    }

    /**
     * العلاقة مع المعاملات
     */
    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    /**
     * العلاقة مع المستخدم
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * العلاقة مع التقارير
     */
    public function reports()
    {
        return $this->hasMany(WalletReport::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    /**
     * إيداع مبلغ
     */
    public function deposit($amount, $paymentId = null, $transactionId = null, $notes = null)
    {
        $balanceBefore = (float) $this->balance;
        $this->increment('balance', $amount);
        $balanceAfter = (float) $this->fresh()->balance;

        $table = (new WalletTransaction)->getTable();

        $data = [
            'wallet_id' => $this->id,
            'type' => 'deposit',
            'amount' => $amount,
            'balance_after' => $balanceAfter,
        ];

        if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'balance_before')) {
            $data['balance_before'] = $balanceBefore;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'description')) {
            $data['description'] = $notes ?? '';
        } elseif (\Illuminate\Support\Facades\Schema::hasColumn($table, 'notes')) {
            $data['notes'] = $notes;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'payment_id')) {
            $data['payment_id'] = $paymentId;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'transaction_id')) {
            $data['transaction_id'] = $transactionId;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'created_by')) {
            $data['created_by'] = auth()->id();
        }

        return WalletTransaction::create($data);
    }

    /**
     * سحب مبلغ
     */
    public function withdraw($amount, $notes = null)
    {
        $amount = round((float) $amount, 2);
        if ($amount <= 0) {
            return null;
        }

        if ((float) $this->balance < $amount) {
            throw new \Exception('رصيد المحفظة غير كافي');
        }

        $balanceBefore = (float) $this->balance;
        $this->decrement('balance', $amount);
        $this->refresh();
        $balanceAfter = (float) $this->balance;

        $table = (new WalletTransaction)->getTable();
        $data = [
            'wallet_id' => $this->id,
            'type' => 'withdrawal',
            'amount' => $amount,
            'balance_after' => $balanceAfter,
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'balance_before')) {
            $data['balance_before'] = $balanceBefore;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'description')) {
            $data['description'] = $notes ?? 'سحب من المحفظة';
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'notes')) {
            $data['notes'] = $notes;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'status')) {
            $data['status'] = 'completed';
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'created_by')) {
            $data['created_by'] = auth()->id();
        }

        return WalletTransaction::create($data);
    }

    /**
     * الحصول على نوع المحفظة بالعربية
     */
    public function getTypeNameAttribute()
    {
        return static::typeLabel($this->type);
    }
}
