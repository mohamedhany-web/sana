<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$c = App\Models\AdvancedCourse::find(1);
echo 'course='.($c ? 'yes' : 'no').PHP_EOL;
if ($c) {
    foreach (['id', 'title', 'price', 'is_active', 'is_published', 'status'] as $f) {
        echo $f.'='.json_encode($c->{$f} ?? null).PHP_EOL;
    }
}

try {
    echo 'route='.route('public.course.checkout', 1).PHP_EOL;
} catch (Throwable $e) {
    echo 'route_err='.$e->getMessage().PHP_EOL;
}

$req = Illuminate\Http\Request::create('/course/1/checkout', 'GET');
try {
    $route = app('router')->getRoutes()->match($req);
    echo 'matched='.$route->getName().' action='.$route->getActionName().PHP_EOL;
} catch (Throwable $e) {
    echo 'match_fail='.$e->getMessage().PHP_EOL;
}

// Inspect CheckoutController show signature expectations
$ref = new ReflectionMethod(App\Http\Controllers\Public\CheckoutController::class, 'show');
echo 'show_params=';
foreach ($ref->getParameters() as $p) {
    echo $p->getName().' ';
}
echo PHP_EOL;
