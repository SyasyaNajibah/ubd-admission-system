<?php

namespace Database\Seeders;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoursesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('programmes')->insert([
            [
                'name' => 'Bachelor of Science',
                'level' => 'Undergraduate',
                'duration' => '4 Years',
                'description' => 'A comprehensive programme covering core areas of biological, physical, and environmental sciences.',
                'admission_requirements' => 'Minimum of 5 credits at O-Level including English, Mathematics, and Science; relevant A-Level qualifications or equivalent.',
                'tuition_fees' => 9600.00,
                'credits' => 120,
                'start_date' => '2025-08-01',
                'application_deadline' => '2025-06-01',
                'image' => 'bsc.png',
                'image_url' => '/images/programmes/bsc.png',
                'link' => '/programmes/bachelor-of-science',
                'status' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Bachelor of Digital Science',
                'level' => 'Undergraduate',
                'duration' => '4 Years',
                'description' => 'Focuses on digital innovation, computing, and data analytics to equip students with modern technological skills.',
                'admission_requirements' => 'Minimum of 5 credits at O-Level including English and Mathematics; A-Level passes in Computing, Mathematics, or Science.',
                'tuition_fees' => 10000.00,
                'credits' => 120,
                'start_date' => '2025-08-01',
                'application_deadline' => '2025-06-01',
                'image' => 'bds.png',
                'image_url' => '/images/programmes/bds.png',
                'link' => '/programmes/bachelor-of-digital-science',
                'status' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Bachelor of Engineering',
                'level' => 'Undergraduate',
                'duration' => '4 Years',
                'description' => 'Provides strong foundations in mechanical, electrical, and civil engineering disciplines.',
                'admission_requirements' => 'Minimum of 5 credits at O-Level including English, Mathematics, and Physics; A-Level passes in Mathematics and Physics.',
                'tuition_fees' => 11000.00,
                'credits' => 120,
                'start_date' => '2025-08-01',
                'application_deadline' => '2025-06-01',
                'image' => 'beng.png',
                'image_url' => '/images/programmes/beng.png',
                'link' => '/programmes/bachelor-of-engineering',
                'status' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
