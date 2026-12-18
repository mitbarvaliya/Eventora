<?php

namespace App\Http\Controllers\Admin;

use App\Models\Slider;

class SliderController extends CrudController
{
    protected string $model = Slider::class;
    protected string $route = 'admin.sliders';
    protected string $title = 'Banner';
    protected string $permission = 'sliders.manage';
    protected string $orderBy = 'sort_order';
    protected string $orderDirection = 'asc';
    protected array $searchFields = ['title', 'subtitle', 'description'];

    protected array $fields = [
        ['name' => 'title', 'label' => 'Banner title', 'type' => 'text', 'required' => true],
        ['name' => 'subtitle', 'label' => 'Small heading', 'type' => 'text'],
        ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 3],
        ['name' => 'image', 'label' => 'Background image', 'type' => 'image', 'folder' => 'sliders'],
        ['name' => 'button_text', 'label' => 'Button text', 'type' => 'text'],
        ['name' => 'button_link', 'label' => 'Button link', 'type' => 'text', 'placeholder' => '/events'],
        ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'default' => true],
        ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0],
    ];

    protected array $columns = [
        ['key' => 'image', 'label' => '', 'format' => 'image'],
        ['key' => 'title', 'label' => 'Title'],
        ['key' => 'subtitle', 'label' => 'Heading'],
        ['key' => 'button_text', 'label' => 'Button'],
        ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
    ];

    protected array $rules = [
        'title' => 'required|string|max:150',
        'subtitle' => 'nullable|string|max:100',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        'button_text' => 'nullable|string|max:60',
        'button_link' => 'nullable|string|max:150',
        'is_active' => 'boolean',
        'sort_order' => 'nullable|integer',
    ];
}
