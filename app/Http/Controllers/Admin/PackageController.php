<?php

namespace App\Http\Controllers\Admin;

use App\Models\Package;

class PackageController extends CrudController
{
    protected string $model = Package::class;
    protected string $route = 'admin.packages';
    protected string $title = 'Package';
    protected string $permission = 'packages.manage';
    protected string $orderBy = 'sort_order';
    protected string $orderDirection = 'asc';
    protected array $searchFields = ['name', 'tagline', 'description'];

    protected array $fields = [
        ['name' => 'name', 'label' => 'Package name', 'type' => 'text', 'required' => true],
        ['name' => 'tagline', 'label' => 'Tagline', 'type' => 'text'],
        ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 4],
        ['name' => 'features', 'label' => 'Features', 'type' => 'textarea', 'rows' => 7, 'array' => true, 'help' => 'One feature per line.'],
        ['name' => 'price', 'label' => 'Price (₹)', 'type' => 'number'],
        ['name' => 'image', 'label' => 'Package image', 'type' => 'image', 'folder' => 'packages'],
        ['name' => 'is_popular', 'label' => 'Mark as popular', 'type' => 'checkbox'],
        ['name' => 'is_active', 'label' => 'Visible on website', 'type' => 'checkbox', 'default' => true],
        ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0],
    ];

    protected array $columns = [
        ['key' => 'name', 'label' => 'Package'],
        ['key' => 'tagline', 'label' => 'Tagline'],
        ['key' => 'price', 'label' => 'Price', 'format' => 'money'],
        ['key' => 'is_popular', 'label' => 'Popular', 'format' => 'bool'],
        ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
    ];

    protected array $rules = [
        'name' => 'required|string|max:100',
        'tagline' => 'nullable|string|max:120',
        'description' => 'nullable|string',
        'features' => 'nullable|array',
        'price' => 'nullable|numeric|min:0',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'is_popular' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'nullable|integer',
    ];
}
