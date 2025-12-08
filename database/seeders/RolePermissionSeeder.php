<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Posts
            'posts.view',
            'posts.create',
            'posts.edit',
            'posts.delete',
            
            // Pages
            'pages.view',
            'pages.create',
            'pages.edit',
            'pages.delete',
            
            // Events
            'events.view',
            'events.create',
            'events.edit',
            'events.delete',
            
            // Programs
            'programs.view',
            'programs.create',
            'programs.edit',
            'programs.delete',
            
            // Media
            'media.view',
            'media.create',
            'media.edit',
            'media.delete',
            
            // Complaints
            'complaints.view',
            'complaints.respond',
            
            // Users
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            
            // Settings
            'settings.view',
            'settings.edit',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions

        // Super Admin - Full access
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $superAdmin->syncPermissions(Permission::all());

        // Admin - Manage all content but limited user management
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $admin->syncPermissions([
            'posts.view', 'posts.create', 'posts.edit', 'posts.delete',
            'pages.view', 'pages.create', 'pages.edit', 'pages.delete',
            'events.view', 'events.create', 'events.edit', 'events.delete',
            'programs.view', 'programs.create', 'programs.edit', 'programs.delete',
            'media.view', 'media.create', 'media.edit', 'media.delete',
            'complaints.view', 'complaints.respond',
            'users.view',
        ]);

        // Editor - Can create and edit content
        $editor = Role::firstOrCreate(['name' => 'Editor']);
        $editor->syncPermissions([
            'posts.view', 'posts.create', 'posts.edit',
            'pages.view', 'pages.create', 'pages.edit',
            'events.view', 'events.create', 'events.edit',
            'programs.view', 'programs.create', 'programs.edit',
            'media.view', 'media.create', 'media.edit',
            'complaints.view',
        ]);

        // Viewer - Read only access
        $viewer = Role::firstOrCreate(['name' => 'Viewer']);
        $viewer->syncPermissions([
            'posts.view',
            'pages.view',
            'events.view',
            'programs.view',
            'media.view',
            'complaints.view',
        ]);

        $this->command->info('Roles and permissions created successfully!');
    }
}
