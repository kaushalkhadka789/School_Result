<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions if they don't exist
        $permissions = [
            // User Management
            'view users',
            'create users',
            'edit users',
            'delete users',
            // Class Management
            'view classes',
            'create classes',
            'edit classes',
            'delete classes',
            // Subject Management
            'view subjects',
            'create subjects',
            'edit subjects',
            'delete subjects',
            // Student Management
            'view students',
            'create students',
            'edit students',
            'delete students',
            // Teacher Management
            'view teachers',
            'create teachers',
            'edit teachers',
            'delete teachers',
            // Results
            'view results',
            'create results',
            'edit results',
            'delete results',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create or get roles and assign permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions(Permission::all());

        $teacherRole = Role::firstOrCreate(['name' => 'teacher']);
        $teacherRole->syncPermissions([
            'view students',
            'view results',
            'create results',
            'edit results',
            'view classes',
            'view subjects',
        ]);

        $studentRole = Role::firstOrCreate(['name' => 'student']);
        $studentRole->syncPermissions([
            'view results',
        ]);

        // Create or update admin user
        $admin = User::updateOrCreate(
            ['email' => 'kaushalkhadka789@gmail.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin123'), // Default password, should be changed after first login
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $admin->syncRoles(['admin']);

        // Create a sample teacher
        $teacher = User::create([
            'name' => 'John Doe',
            'email' => 'teacher@school.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);
        $teacher->assignRole('teacher');

        // Create a sample student
        $student = User::create([
            'name' => 'Jane Smith',
            'email' => 'student@school.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
        $student->assignRole('student');

        // Create some sample subjects
        $subjects = [
            ['name' => 'Mathematics', 'code' => 'MATH'],
            ['name' => 'Science', 'code' => 'SCI'],
            ['name' => 'English', 'code' => 'ENG'],
            ['name' => 'Nepali', 'code' => 'NEP'],
            ['name' => 'Social Studies', 'code' => 'SOC'],
            ['name' => 'Computer Science', 'code' => 'COMP'],
        ];

        foreach ($subjects as $subject) {
            \App\Models\Subject::create($subject);
        }

        // Create some sample classes
        $classes = [
            ['name' => 'Nursery', 'numeric_value' => 0],
            ['name' => 'LKG', 'numeric_value' => 1],
            ['name' => 'UKG', 'numeric_value' => 2],
            ['name' => 'Class 1', 'numeric_value' => 3],
            ['name' => 'Class 2', 'numeric_value' => 4],
            ['name' => 'Class 3', 'numeric_value' => 5],
            ['name' => 'Class 4', 'numeric_value' => 6],
            ['name' => 'Class 5', 'numeric_value' => 7],
            ['name' => 'Class 6', 'numeric_value' => 8],
            ['name' => 'Class 7', 'numeric_value' => 9],
            ['name' => 'Class 8', 'numeric_value' => 10],
            ['name' => 'Class 9', 'numeric_value' => 11],
            ['name' => 'Class 10', 'numeric_value' => 12],
        ];

        foreach ($classes as $class) {
            \App\Models\ClassLevel::create($class);
        }
    }
}
