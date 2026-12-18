<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;

class TestimonialController extends CrudController
{
    protected string $model = Testimonial::class;
    protected string $route = 'admin.testimonials';
    protected string $title = 'Testimonial';
    protected string $permission = 'testimonials.manage';
    protected string $orderBy = 'sort_order';
    protected string $orderDirection = 'asc';
    protected array $searchFields = ['name', 'city', 'message'];

    protected array $fields = [
        ['name' => 'name', 'label' => 'Client name', 'type' => 'text', 'required' => true],
        ['name' => 'designation', 'label' => 'Designation', 'type' => 'text', 'placeholder' => 'e.g. Bride & Groom'],
        ['name' => 'city', 'label' => 'City', 'type' => 'text'],
        ['name' => 'message', 'label' => 'Testimonial', 'type' => 'textarea', 'rows' => 5, 'required' => true],
        ['name' => 'rating', 'label' => 'Rating', 'type' => 'select', 'options' => [5 => '5 stars', 4 => '4 stars', 3 => '3 stars', 2 => '2 stars', 1 => '1 star']],
        ['name' => 'image', 'label' => 'Photo (optional)', 'type' => 'image', 'folder' => 'testimonials'],
        ['name' => 'is_active', 'label' => 'Visible on website', 'type' => 'checkbox', 'default' => true],
        ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0],
    ];

    protected array $columns = [
        ['key' => 'name', 'label' => 'Client'],
        ['key' => 'city', 'label' => 'City'],
        ['key' => 'message', 'label' => 'Message', 'limit' => 70],
        ['key' => 'rating', 'label' => 'Rating', 'format' => 'rating'],
        ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
    ];

    protected array $rules = [
        'name' => 'required|string|max:100',
        'designation' => 'nullable|string|max:100',
        'city' => 'nullable|string|max:100',
        'message' => 'required|string',
        'rating' => 'nullable|integer|min:1|max:5',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'is_active' => 'boolean',
        'sort_order' => 'nullable|integer',
    ];
}
