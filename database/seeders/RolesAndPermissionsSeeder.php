<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'manage-institutions',
            'manage-students',
            'manage-teachers',
            'manage-guardians',
            'manage-classes',
            'manage-subjects',
            'manage-schedules',
            'view-attendance',
            'mark-attendance',
            'view-grades',
            'manage-grades',
            'view-tahfiz',
            'manage-tahfiz',
            'manage-payments',
            'view-audit-logs',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles and assign permissions
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $roleAdmin->givePermissionTo(Permission::all());

        $roleTeacher = Role::firstOrCreate(['name' => 'teacher']);
        $roleTeacher->givePermissionTo([
            'view-attendance',
            'mark-attendance',
            'view-grades',
            'manage-grades',
            'view-tahfiz',
            'manage-tahfiz',
            'manage-classes',
            'manage-subjects',
            'manage-schedules',
        ]);

        $roleGuardian = Role::firstOrCreate(['name' => 'guardian']);
        $roleGuardian->givePermissionTo([
            'view-attendance',
            'view-grades',
            'view-tahfiz',
        ]);

        $roleStudent = Role::firstOrCreate(['name' => 'student']);
        $roleStudent->givePermissionTo([
            'view-attendance',
            'view-grades',
            'view-tahfiz',
        ]);

        $roleInstitutionManager = Role::firstOrCreate(['name' => 'institution-manager']);
        $roleInstitutionManager->givePermissionTo([
            'manage-students',
            'manage-teachers',
            'manage-guardians',
            'manage-classes',
            'manage-subjects',
            'manage-schedules',
            'view-attendance',
            'view-grades',
            'view-tahfiz',
        ]);

        // Create a super admin user if not exists
        $admin = User::firstOrCreate(
            ['email' => 'admin@rutaf.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
            ]
        );
        $admin->assignRole($roleAdmin);
    }
}
