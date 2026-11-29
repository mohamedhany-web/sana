<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\Admin\OrderController;
use App\Models\Order;
use App\Models\StudentCourseEnrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

$order = Order::query()
    ->where('status', Order::STATUS_PENDING)
    ->latest('id')
    ->first();

if (! $order) {
    echo "NO_PENDING_ORDER\n";
    exit(1);
}

echo "pending_order=#{$order->id} user={$order->user_id} course={$order->advanced_course_id} wallet={$order->wallet_id} proof={$order->payment_proof}\n";

$admin = User::where('email', 'admin@math2goedu.com')->first()
    ?: User::where('role', 'super_admin')->first();
Auth::login($admin);

$req = Request::create('/admin/orders/'.$order->id.'/approve', 'POST', ['_token' => 'e2e']);
$req->setLaravelSession(app('session.store'));
$req->setUserResolver(fn () => $admin);

app(OrderController::class)->approve($req, $order->fresh());
$order->refresh();

$enroll = StudentCourseEnrollment::where('user_id', $order->user_id)
    ->where('advanced_course_id', $order->advanced_course_id)
    ->where('status', 'active')
    ->exists();

echo "after_status={$order->status} invoice={$order->invoice_id} payment={$order->payment_id} enroll=".($enroll ? 'yes' : 'no').PHP_EOL;
echo (($order->status === Order::STATUS_APPROVED && $order->invoice_id && $enroll) ? 'HTTP_FLOW_OK' : 'HTTP_FLOW_FAIL').PHP_EOL;
exit(($order->status === Order::STATUS_APPROVED && $order->invoice_id && $enroll) ? 0 : 1);
