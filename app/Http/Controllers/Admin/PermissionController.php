<?php

namespace App\Http\Controllers\Admin;

use App\Models\Permission;

class PermissionController extends CrudController
{
    protected string $model = Permission::class;
    protected string $route = 'admin.permissions';
    protected string $title = 'Permission';
    protected string $permission = 'permissions.manage';
    protected array $searchFields = ['name', 'slug', 'module'];

    protected array $fields = [
        ['name' => 'name', 'label' => 'Permission name', 'type' => 'text', 'required' => true],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'slug_from' => 'name', 'help' => 'Lowercase code used in the code, e.g. events.manage'],
        ['name' => 'module', 'label' => 'Module', 'type' => 'text', 'placeholder' => 'Events'],
        ['name' => 'is_system', 'label' => 'System permission (cannot be deleted)', 'type' => 'checkbox'],
    ];

    protected array $columns = [
        ['key' => 'name', 'label' => 'Permission'],
        ['key' => 'slug', 'label' => 'Slug'],
        ['key' => 'module', 'label' => 'Module'],
        ['key' => 'is_system', 'label' => 'System', 'format' => 'bool'],
    ];

    protected array $rules = [
        'name' => 'required|string|max:100',
        'slug' => 'nullable|string|max:100|unique:permissions,slug',
        'module' => 'nullable|string|max:100',
        'is_system' => 'boolean',
    ];

    protected function canDestroy($item): bool
    {
        return ! $item->is_system;
    }
}
