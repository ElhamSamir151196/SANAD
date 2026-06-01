<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\StudentRelation;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

       /* User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);*/

        // المرشد الطلابي
        $counselor = User::create([
            'name'           => 'أحمد محمد',
            'email'          => 'counselor@sanad.test',
            'password'       => bcrypt('password'),
            'role'           => 'counselor',
            'specialization' => 'الإرشاد النفسي',
            'is_active'      => true,
        ]);

        // ولي الأمر
        $parent = User::create([
            'name'      => 'محمد علي',
            'email'     => 'parent@sanad.test',
            'password'  => bcrypt('password'),
            'role'      => 'parent',
            'phone'     => '0501234567',
            'is_active' => true,
        ]);

        // الطالب
        $student = User::create([
            'name'       => 'سارة محمد',
            'email'      => 'student@sanad.test',
            'password'   => bcrypt('password'),
            'role'       => 'student',
            'gender'     => 'female',
            'grade'      => 'الصف الثامن',
            'class_name' => '8A',
            'birth_date' => '2011-05-15',
            'is_active'  => true,
        ]);

        // ربط الطالب بولي الأمر
        StudentRelation::create([
            'student_id'      => $student->id,
            'related_user_id' => $parent->id,
            'role'            => 'parent',
        ]);

        // ربط الطالب بالمرشد
        StudentRelation::create([
            'student_id'      => $student->id,
            'related_user_id' => $counselor->id,
            'role'            => 'counselor',
        ]);

        
    }
}
