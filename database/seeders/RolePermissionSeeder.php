<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'categories.view' => ['View categories', 'Categories'],
            'categories.manage' => ['Add, edit and delete categories', 'Categories'],
            'events.view' => ['View events', 'Events'],
            'events.manage' => ['Add, edit and delete events', 'Events'],
            'gallery.manage' => ['Manage event photos', 'Events'],
            'inquiries.view' => ['View enquiries', 'Enquiries'],
            'inquiries.manage' => ['Reply to and delete enquiries', 'Enquiries'],
            'bookings.manage' => ['Manage bookings, calendar and client portals', 'Clients'],
            'vendors.manage' => ['Manage vendors and assignments', 'Clients'],
            'reviews.manage' => ['Moderate customer reviews', 'Clients'],
            'testimonials.manage' => ['Manage testimonials', 'Content'],
            'sliders.manage' => ['Manage homepage banners', 'Content'],
            'packages.manage' => ['Manage packages', 'Content'],
            'blog.manage' => ['Publish and edit blog posts', 'Content'],
            'faqs.manage' => ['Manage FAQs', 'Content'],
            'settings.manage' => ['Change website settings and photos', 'Settings'],
            'users.manage' => ['Manage admin users', 'Access control'],
            'roles.manage' => ['Manage roles and permissions', 'Access control'],
            'permissions.manage' => ['View all permissions', 'Access control'],
        ];

        $permissionModels = [];
        foreach ($permissions as $slug => [$name, $module]) {
            $permissionModels[$slug] = Permission::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'module' => $module, 'is_system' => true]
            );
        }

        $all = array_values($permissionModels);

        $managerSlugs = [
            'categories.view', 'categories.manage', 'events.view', 'events.manage',
            'gallery.manage', 'inquiries.view', 'inquiries.manage', 'bookings.manage',
            'vendors.manage', 'reviews.manage', 'testimonials.manage', 'sliders.manage',
            'packages.manage', 'blog.manage', 'faqs.manage',
        ];

        $editorSlugs = [
            'categories.view', 'events.view', 'events.manage', 'gallery.manage',
            'testimonials.manage', 'sliders.manage', 'packages.manage', 'blog.manage',
            'faqs.manage',
        ];

        $roles = [
            'super-admin' => ['Super Admin', 'Full access to every part of the website.', $all],
            'manager' => ['Manager', 'Can manage events, content and enquiries.', collect($permissionModels)->only($managerSlugs)->values()->all()],
            'editor' => ['Editor', 'Can publish events and website content.', collect($permissionModels)->only($editorSlugs)->values()->all()],
            'support' => ['Support Executive', 'Can view and respond to enquiries only.', [$permissionModels['inquiries.view'], $permissionModels['inquiries.manage']]],
        ];

        foreach ($roles as $slug => [$name, $description, $rolePermissions]) {
            $role = Role::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $description, 'is_system' => true]
            );
            $role->permissions()->sync(collect($rolePermissions)->pluck('id'));
        }
    }
}
