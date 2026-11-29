<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\AdvancedCourse;
use App\Models\Order;
use App\Models\StudentCourseEnrollment;
use App\Models\User;
use App\Models\Wallet;
use App\Support\PublicCourseCatalog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$course = AdvancedCourse::find(1);
if (! $course) {
    echo "NO_COURSE\n";
    exit(1);
}

$data = [
    'title' => 'أساسيات الرياضيات للمنصة',
    'is_active' => 1,
];
if (Schema::hasColumn('advanced_courses', 'is_published')) {
    $data['is_published'] = 1;
}
if (Schema::hasColumn('advanced_courses', 'status')) {
    $data['status'] = 'published';
}
if (Schema::hasColumn('advanced_courses', 'price') && (float) $course->price <= 0) {
    $data['price'] = 150;
}
$course->forceFill($data)->save();

// Ensure at least one lesson/lecture so PublicCourseCatalog accepts it
$lessonCreated = false;
if (class_exists(\App\Models\CourseLesson::class) && Schema::hasTable('course_lessons')) {
    $exists = DB::table('course_lessons')->where('advanced_course_id', $course->id)->exists();
    if (! $exists) {
        $row = [
            'advanced_course_id' => $course->id,
            'title' => 'درس تمهيدي',
            'created_at' => now(),
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('course_lessons', 'order')) {
            $row['order'] = 1;
        }
        if (Schema::hasColumn('course_lessons', 'sort_order')) {
            $row['sort_order'] = 1;
        }
        if (Schema::hasColumn('course_lessons', 'is_published')) {
            $row['is_published'] = 1;
        }
        if (Schema::hasColumn('course_lessons', 'is_active')) {
            $row['is_active'] = 1;
        }
        DB::table('course_lessons')->insert($row);
        $lessonCreated = true;
    }
} elseif (Schema::hasTable('lectures')) {
    $courseCol = Schema::hasColumn('lectures', 'advanced_course_id') ? 'advanced_course_id' : (Schema::hasColumn('lectures', 'course_id') ? 'course_id' : null);
    if ($courseCol) {
        $exists = DB::table('lectures')->where($courseCol, $course->id)->exists();
        if (! $exists) {
            $row = [
                $courseCol => $course->id,
                'title' => 'محاضرة تمهيدية',
                'created_at' => now(),
                'updated_at' => now(),
            ];
            DB::table('lectures')->insert($row);
            $lessonCreated = true;
        }
    }
}

$visible = PublicCourseCatalog::publiclyVisibleQuery()->where('id', $course->id)->exists();
echo 'course_visible='.($visible ? 'yes' : 'no').' lesson_touch='.($lessonCreated ? 'yes' : 'no').PHP_EOL;
echo 'title='.$course->fresh()->title.PHP_EOL;

$student = User::where('email', 'student1@math2go.test')->first();
if ($student) {
    StudentCourseEnrollment::where('user_id', $student->id)
        ->where('advanced_course_id', $course->id)
        ->delete();
    Order::where('user_id', $student->id)
        ->where('advanced_course_id', $course->id)
        ->where('status', Order::STATUS_PENDING)
        ->update(['status' => Order::STATUS_REJECTED]);
    echo "student_cleared=#{$student->id}\n";
}

echo 'wallets='.Wallet::receivingAccountsQuery()->count().PHP_EOL;
echo 'OK course_id='.$course->id.PHP_EOL;
