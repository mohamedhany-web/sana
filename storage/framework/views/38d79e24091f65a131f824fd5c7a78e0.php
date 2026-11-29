
<?php
    $fav32 = \App\Support\Math2goBrand::assetUrl('favicon_32') ?? asset('favicon-32x32.png');
    $fav16 = \App\Support\Math2goBrand::assetUrl('favicon_16') ?? $fav32;
    $apple = \App\Support\Math2goBrand::assetUrl('apple_touch') ?? asset('apple-touch-icon.png');
    $master = \App\Support\Math2goBrand::assetUrl('favicon_master') ?? $fav32;
?>
<link rel="icon" type="image/png" sizes="32x32" href="<?php echo e($fav32); ?>">
<link rel="icon" type="image/png" sizes="16x16" href="<?php echo e($fav16); ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?php echo e($apple); ?>">
<link rel="shortcut icon" href="<?php echo e($master); ?>">
<meta name="theme-color" content="<?php echo e(config('brand.colors.purple_dark', '#2A1050')); ?>">
<?php /**PATH /Users/cityphone/Documents/math2go/resources/views/partials/favicon-links.blade.php ENDPATH**/ ?>