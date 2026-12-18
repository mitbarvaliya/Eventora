<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;

class CategoryController extends CrudController
{
    protected string $model = Category::class;
    protected string $route = 'admin.categories';
    protected string $title = 'Category';
    protected string $permission = 'categories.manage';
    protected string $orderBy = 'sort_order';
    protected string $orderDirection = 'asc';
    protected array $searchFields = ['name', 'slug', 'short_description'];

    protected array $fields = [
        ['name' => 'name', 'label' => 'Category name', 'type' => 'text', 'required' => true],
        ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'slug_from' => 'name', 'help' => 'Leave blank to generate from the name.'],
        ['name' => 'short_description', 'label' => 'Short description', 'type' => 'textarea', 'rows' => 3],
        ['name' => 'description', 'label' => 'Full description', 'type' => 'textarea', 'rows' => 6],
        ['name' => 'image', 'label' => 'Category image', 'type' => 'image', 'folder' => 'categories'],
        ['name' => 'color', 'label' => 'Accent colour', 'type' => 'text', 'placeholder' => '#9b2c4f'],
        ['name' => 'is_active', 'label' => 'Visible on website', 'type' => 'checkbox', 'default' => true],
        ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0],
    ];

    protected array $columns = [
        ['key' => 'image', 'label' => '', 'format' => 'image'],
        ['key' => 'name', 'label' => 'Category'],
        ['key' => 'slug', 'label' => 'Slug'],
        ['key' => 'short_description', 'label' => 'Description', 'limit' => 60],
        ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
        ['key' => 'sort_order', 'label' => 'Order'],
    ];

    protected array $rules = [
        'name' => 'required|string|max:100',
        'slug' => 'nullable|string|max:120|unique:categories,slug',
        'short_description' => 'nullable|string|max:500',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'color' => 'nullable|string|max:20',
        'is_active' => 'boolean',
        'sort_order' => 'nullable|integer',
    ];
}
