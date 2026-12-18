<?php

namespace App\Http\Controllers\Admin;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends CrudController
{
    protected string $model = Role::class;
    protected string $route = 'admin.roles';
    protected string $title = 'Role';
    protected string $permission = 'roles.manage';
    protected array $searchFields = ['name', 'slug', 'description'];

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Role name', 'type' => 'text', 'required' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'slug_from' => 'name', 'help' => 'Used internally. Leave blank to auto-generate.'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 3],
            ['name' => 'permissions', 'label' => 'Permissions', 'type' => 'checkboxes', 'pseudo' => true, 'options' => Permission::orderBy('module')->orderBy('name')->pluck('name', 'slug')->all(), 'help' => 'Select everything this role is allowed to do.'],
            ['name' => 'is_system', 'label' => 'System role (cannot be deleted)', 'type' => 'checkbox'],
        ];
    }

    protected array $columns = [
        ['key' => 'name', 'label' => 'Role'],
        ['key' => 'slug', 'label' => 'Slug'],
        ['key' => 'description', 'label' => 'Description', 'limit' => 70],
        ['key' => 'is_system', 'label' => 'System', 'format' => 'bool'],
        ['key' => 'created_at', 'label' => 'Created', 'format' => 'date'],
    ];

    protected array $rules = [
        'name' => 'required|string|max:100',
        'slug' => 'nullable|string|max:100|unique:roles,slug',
        'description' => 'nullable|string',
        'permissions' => 'nullable|array',
        'permissions.*' => 'exists:permissions,slug',
        'is_system' => 'boolean',
    ];

    protected function afterSave($item, Request $request, bool $created): void
    {
        $permissions = Permission::whereIn('slug', $request->array('permissions', []))->pluck('id');
        $item->permissions()->sync($permissions);
    }

    protected function canDestroy($item): bool
    {
        return ! $item->is_system;
    }
}
