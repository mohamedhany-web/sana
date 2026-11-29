<?php

namespace Database\Seeders;

use App\Models\EducationCurriculum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class EducationCurriculumSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('education_curricula')) {
            $this->command?->warn('جدول education_curricula غير موجود.');

            return;
        }

        $rows = [
            [
                'code' => 'saudi',
                'name_ar' => 'المنهج السعودي',
                'name_en' => 'Saudi curriculum',
                'country_code' => 'SA',
                'description' => 'منهج وزارة التعليم في المملكة العربية السعودية',
                'sort_order' => 1,
            ],
            [
                'code' => 'egyptian',
                'name_ar' => 'المنهج المصري',
                'name_en' => 'Egyptian curriculum',
                'country_code' => 'EG',
                'description' => 'منهج وزارة التربية والتعليم المصرية',
                'sort_order' => 2,
            ],
            [
                'code' => 'american',
                'name_ar' => 'المنهج الأمريكي',
                'name_en' => 'American curriculum',
                'country_code' => null,
                'description' => 'مسارات أمريكية / Common Core',
                'sort_order' => 3,
            ],
            [
                'code' => 'british',
                'name_ar' => 'المنهج البريطاني',
                'name_en' => 'British curriculum',
                'country_code' => null,
                'description' => 'Cambridge / British National',
                'sort_order' => 4,
            ],
            [
                'code' => 'ib',
                'name_ar' => 'البكالوريا الدولية (IB)',
                'name_en' => 'International Baccalaureate (IB)',
                'country_code' => null,
                'description' => 'IB PYP / MYP / DP',
                'sort_order' => 5,
            ],
        ];

        foreach ($rows as $row) {
            EducationCurriculum::updateOrCreate(
                ['code' => $row['code']],
                array_merge($row, ['is_active' => true])
            );
        }

        $this->command?->info('✓ مناهج التسجيل جاهزة (سعودي / مصري / …).');
    }
}
