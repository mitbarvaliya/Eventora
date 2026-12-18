<?php

namespace App\Http\Controllers\Admin;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends CrudController
{
    protected string $model = User::class;
    protected string $route = 'admin.users';
    protected string $title = 'Admin user';
    protected string $permission = 'users.manage';
    protected array $searchFields = ['name', 'email', 'phone'];

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Full name', 'type' => 'text', 'required' => true],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
            ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
            ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'help' => 'Leave blank when editing to keep the current password.'],
            ['name' => 'password_confirmation', 'label' => 'Confirm password', 'type' => 'password', 'pseudo' => true],
            ['name' => 'avatar', 'label' => 'Profile photo', 'type' => 'image', 'folder' => 'users'],
            ['name' => 'roles', 'label' => 'Roles', 'type' => 'checkboxes', 'pseudo' => true, 'options' => Role::orderBy('name')->pluck('name', 'slug')->all()],
            ['name' => 'permissions', 'label' => 'Extra individual permissions', 'type' => 'checkboxes', 'pseudo' => true, 'options' => Permission::orderBy('module')->orderBy('name')->pluck('name', 'slug')->all(), 'help' => 'These are added on top of the permissions from the selected roles.'],
            ['name' => 'status', 'label' => 'Active account', 'type' => 'checkbox', 'default' => true],
        ];
    }

    protected array $columns = [
        ['key' => 'name', 'label' => 'Name'],
        ['key' => 'email', 'label' => 'Email'],
        ['key' => 'phone', 'label' => 'Phone'],
        ['key' => 'status', 'label' => 'Status', 'format' => 'bool'],
        ['key' => 'created_at', 'label' => 'Joined', 'format' => 'date'],
    ];

    protected function rulesFor(?int $id): array
    {
        return [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'password' => ($id ? 'nullable' : 'required').'|string|min:8|confirmed',
            'password_confirmation' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,slug',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,slug',
            'status' => 'boolean',
        ];
    }

    protected function afterSave($item, Request $request, bool $created): void
    {
        $item->roles()->sync(Role::whereIn('slug', $request->array('roles', []))->pluck('id'));
        $item->permissions()->sync(Permission::whereIn('slug', $request->array('permissions', []))->pluck('id'));
    }

    protected function canDestroy($item): bool
    {
        return $item->id !== auth()->id();
    }
}
