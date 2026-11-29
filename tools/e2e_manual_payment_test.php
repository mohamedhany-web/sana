<?php

/**
 * E2E: manual transfer wallets → pending request → approve → invoice/payment/activate
 * Run on production: php tools/e2e_manual_payment_test.php
 */

use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Models\AdvancedCourse;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use App\Models\StudentCourseEnrollment;
use App\Models\Subscription;
use App\Models\SubscriptionRequest;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

function out(string $msg): void
{
    echo $msg.PHP_EOL;
}

out('=== SETUP WALLETS ===');
$bank = Wallet::firstOrCreate(
    ['name' => 'الحساب البنكي — Math2Go', 'type' => 'bank_transfer'],
    [
        'user_id' => null,
        'account_number' => 'SA0000000000000000000001',
        'bank_name' => 'البنك الأهلي',
        'account_holder' => 'Math2Go Education',
        'balance' => 0,
        'pending_balance' => 0,
        'currency' => currency_code(),
        'notes' => 'حساب تجريبي للتحويل اليدوي',
        'is_active' => true,
    ]
);
$bank->forceFill([
    'is_active' => true,
    'user_id' => null,
    'account_number' => $bank->account_number ?: 'SA0000000000000000000001',
    'bank_name' => $bank->bank_name ?: 'البنك الأهلي',
    'account_holder' => $bank->account_holder ?: 'Math2Go Education',
])->save();

$cash = Wallet::firstOrCreate(
    ['name' => 'فودافون كاش — Math2Go', 'type' => 'vodafone_cash'],
    [
        'user_id' => null,
        'account_number' => '01001234567',
        'account_holder' => 'Math2Go',
        'balance' => 0,
        'pending_balance' => 0,
        'currency' => currency_code(),
        'is_active' => true,
    ]
);
$cash->forceFill([
    'is_active' => true,
    'user_id' => null,
    'account_number' => $cash->account_number ?: '01001234567',
])->save();

out('receiving_wallets='.Wallet::receivingAccountsQuery()->count()." bank=#{$bank->id} vodafone=#{$cash->id}");

$admin = User::where('email', 'admin@math2goedu.com')->first()
    ?: User::where('role', 'super_admin')->first();
if (! $admin) {
    out('FAIL_NO_ADMIN');
    exit(1);
}

$student = User::where('email', 'student1@math2go.test')->first();
if (! $student) {
    $student = User::create([
        'name' => 'طالب اختبار',
        'email' => 'e2e.student@math2go.test',
        'password' => bcrypt('password123'),
        'role' => 'student',
        'is_active' => 1,
        'email_verified_at' => now(),
        'phone' => '0501111222',
    ]);
}
out("admin=#{$admin->id} student=#{$student->id} {$student->email}");

$course = AdvancedCourse::query()->orderBy('id')->first();
if (! $course) {
    $attrs = [
        'title' => 'كورس اختبار الدفع اليدوي',
        'description' => 'اختبار',
        'price' => 150,
    ];
    foreach (['slug', 'is_active', 'is_published', 'status'] as $col) {
        // ignore unknown columns at create time
    }
    try {
        $course = AdvancedCourse::create(array_filter([
            'title' => 'كورس اختبار الدفع اليدوي',
            'slug' => 'e2e-manual-pay-'.Str::random(6),
            'description' => 'اختبار',
            'price' => 150,
            'is_active' => 1,
            'is_published' => 1,
        ]));
    } catch (Throwable $e) {
        out('FAIL_CREATE_COURSE: '.$e->getMessage());
        exit(1);
    }
}
$price = (float) ($course->price_after_discount ?? $course->price ?? 0);
if ($price <= 0) {
    try {
        $course->price = 150;
        $course->save();
        $price = 150;
    } catch (Throwable $e) {
        $price = 150;
    }
}
out("course=#{$course->id} price={$price}");

Storage::disk('public')->makeDirectory('payment-proofs');
$proof = 'payment-proofs/e2e-'.time().'.jpg';
Storage::disk('public')->put($proof, 'fake-image-bytes-for-e2e');

Auth::login($admin);

out('=== COURSE ORDER FLOW ===');
$orderData = [
    'user_id' => $student->id,
    'advanced_course_id' => $course->id,
    'amount' => $price,
    'payment_method' => 'bank_transfer',
    'wallet_id' => $bank->id,
    'payment_proof' => $proof,
    'status' => Order::STATUS_PENDING,
    'notes' => 'E2E manual payment test',
];
foreach (['original_amount' => $price, 'discount_amount' => 0, 'wallet_credit_amount' => 0] as $k => $v) {
    if (\Illuminate\Support\Facades\Schema::hasColumn('orders', $k)) {
        $orderData[$k] = $v;
    }
}
$order = Order::create($orderData);
out("order_created=#{$order->id} status={$order->status}");

$beforeBal = (float) $bank->fresh()->balance;
$beforeInv = Invoice::count();
$beforePay = Payment::count();
$beforeTxn = Transaction::count();

$request = Request::create('/admin/orders/'.$order->id.'/approve', 'POST', ['_token' => 'e2e']);
$request->setLaravelSession(app('session.store'));
$request->setUserResolver(fn () => $admin);

try {
    /** @var OrderController $ctrl */
    $ctrl = app(OrderController::class);
    $ctrl->approve($request, $order->fresh());
} catch (Throwable $e) {
    out('FAIL_ORDER_APPROVE_EXCEPTION: '.$e->getMessage());
    out($e->getFile().':'.$e->getLine());
    exit(1);
}

$order->refresh();
$bank->refresh();
$enrollQuery = StudentCourseEnrollment::where('user_id', $student->id);
if (\Illuminate\Support\Facades\Schema::hasColumn((new StudentCourseEnrollment)->getTable(), 'advanced_course_id')) {
    $enrollQuery->where('advanced_course_id', $course->id);
} elseif (\Illuminate\Support\Facades\Schema::hasColumn((new StudentCourseEnrollment)->getTable(), 'course_id')) {
    $enrollQuery->where('course_id', $course->id);
}
$enroll = $enrollQuery->where('status', 'active')->exists();

out("order_after={$order->status} invoice={$order->invoice_id} payment={$order->payment_id}");
out("wallet_balance_before={$beforeBal} after={$bank->balance}");
out('invoice_delta='.(Invoice::count() - $beforeInv).' payment_delta='.(Payment::count() - $beforePay).' txn_delta='.(Transaction::count() - $beforeTxn));
out('enrollment_active='.($enroll ? 'yes' : 'no'));

if ($order->status !== Order::STATUS_APPROVED) {
    out('FAIL_ORDER_STATUS');
    exit(1);
}
if (! $order->invoice_id || ! $order->payment_id) {
    out('FAIL_INVOICE_PAYMENT_LINK');
    exit(1);
}
if ((float) $bank->balance + 0.001 < $beforeBal + (float) $order->amount) {
    out('FAIL_WALLET_DEPOSIT');
    exit(1);
}
if (! $enroll) {
    out('FAIL_ENROLLMENT');
    exit(1);
}
out('COURSE_FLOW_OK');

out('=== SUBSCRIPTION REQUEST FLOW ===');
// avoid unique pending conflict
SubscriptionRequest::where('user_id', $student->id)
    ->where('teacher_plan_key', 'teacher_starter')
    ->where('status', SubscriptionRequest::STATUS_PENDING)
    ->update(['status' => SubscriptionRequest::STATUS_REJECTED]);

$subReq = SubscriptionRequest::create([
    'user_id' => $student->id,
    'teacher_plan_key' => 'teacher_starter',
    'plan_name' => 'الباقة الأساسية',
    'price' => 200,
    'original_price' => 200,
    'discount_amount' => 0,
    'billing_cycle' => 'monthly',
    'request_type' => 'new',
    'payment_method' => 'bank_transfer',
    'payment_proof' => $proof,
    'wallet_id' => $cash->id,
    'status' => SubscriptionRequest::STATUS_PENDING,
]);

$beforeCash = (float) $cash->fresh()->balance;
$subRequest = Request::create('/admin/subscription-requests/'.$subReq->id.'/approve', 'POST', [
    '_token' => 'e2e',
    'wallet_id' => $cash->id,
]);
$subRequest->setLaravelSession(app('session.store'));
$subRequest->setUserResolver(fn () => $admin);

try {
    /** @var SubscriptionController $subCtrl */
    $subCtrl = app(SubscriptionController::class);
    $subCtrl->approveRequest($subRequest, $subReq->fresh());
} catch (Throwable $e) {
    out('FAIL_SUB_APPROVE_EXCEPTION: '.$e->getMessage());
    out($e->getFile().':'.$e->getLine());
    exit(1);
}

$subReq->refresh();
$sub = Subscription::where('user_id', $student->id)
    ->where('status', 'active')
    ->where('teacher_plan_key', 'teacher_starter')
    ->latest('id')
    ->first();
$cash->refresh();
$inv = $sub ? Invoice::find($sub->invoice_id) : null;
$paidPayment = $inv ? Payment::where('invoice_id', $inv->id)->where('status', 'completed')->exists() : false;

out('sub_req_status='.$subReq->status.' subscription='.($sub->id ?? 'none').' inv_status='.($inv->status ?? 'none').' payment_ok='.($paidPayment ? 'yes' : 'no')." cash_before={$beforeCash} after={$cash->balance}");

if ($subReq->status !== SubscriptionRequest::STATUS_APPROVED || ! $sub || ! $inv || $inv->status !== 'paid' || ! $paidPayment) {
    out('FAIL_SUBSCRIPTION_FLOW');
    exit(1);
}
if ((float) $cash->balance + 0.001 < $beforeCash + 200) {
    out('FAIL_SUB_WALLET');
    exit(1);
}
out('SUBSCRIPTION_FLOW_OK');
out('ALL_E2E_OK');
exit(0);
