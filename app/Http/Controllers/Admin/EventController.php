<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Event;

class EventController extends CrudController
{
    protected string $model = Event::class;
    protected string $route = 'admin.events';
    protected string $title = 'Event';
    protected string $permission = 'events.manage';
    protected array $searchFields = ['title', 'slug', 'city', 'short_description'];
    protected bool $hasShow = true;

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Event title', 'type' => 'text', 'required' => true],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'slug_from' => 'title', 'help' => 'Leave blank to generate from the title.'],
            ['name' => 'category_id', 'label' => 'Category', 'type' => 'select', 'options' => Category::orderBy('name')->pluck('name', 'id')->all(), 'placeholder' => 'Choose a category'],
            ['name' => 'short_description', 'label' => 'Short description', 'type' => 'textarea', 'rows' => 3, 'required' => true],
            ['name' => 'description', 'label' => 'Full description', 'type' => 'textarea', 'rows' => 8, 'required' => true],
            ['name' => 'venue', 'label' => 'Venue', 'type' => 'text'],
            ['name' => 'city', 'label' => 'City', 'type' => 'text', 'required' => true],
            ['name' => 'state', 'label' => 'State', 'type' => 'text'],
            ['name' => 'event_date', 'label' => 'Event date', 'type' => 'date'],
            ['name' => 'event_time', 'label' => 'Event time', 'type' => 'time'],
            ['name' => 'duration_days', 'label' => 'Duration (days)', 'type' => 'number', 'default' => 1],
            ['name' => 'guests', 'label' => 'Expected guests', 'type' => 'number'],
            ['name' => 'starting_price', 'label' => 'Starting price (₹)', 'type' => 'number'],
            ['name' => 'image', 'label' => 'Cover image', 'type' => 'image', 'folder' => 'events'],
            ['name' => 'highlights', 'label' => 'Highlights', 'type' => 'textarea', 'rows' => 6, 'array' => true, 'help' => 'One highlight per line.'],
            ['name' => 'is_featured', 'label' => 'Featured on homepage', 'type' => 'checkbox'],
            ['name' => 'is_active', 'label' => 'Published', 'type' => 'checkbox', 'default' => true],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0],
            ['name' => 'meta_title', 'label' => 'SEO title', 'type' => 'text'],
            ['name' => 'meta_description', 'label' => 'SEO description', 'type' => 'textarea', 'rows' => 3],
        ];
    }

    protected array $columns = [
        ['key' => 'image', 'label' => '', 'format' => 'image'],
        ['key' => 'title', 'label' => 'Event'],
        ['key' => 'category.name', 'label' => 'Category'],
        ['key' => 'city', 'label' => 'City'],
        ['key' => 'event_date', 'label' => 'Date', 'format' => 'date'],
        ['key' => 'starting_price', 'label' => 'Price', 'format' => 'money'],
        ['key' => 'is_featured', 'label' => 'Featured', 'format' => 'bool'],
        ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
    ];

    protected array $rules = [
        'title' => 'required|string|max:150',
        'slug' => 'nullable|string|max:180|unique:events,slug',
        'category_id' => 'nullable|exists:categories,id',
        'short_description' => 'required|string|max:600',
        'description' => 'required|string',
        'venue' => 'nullable|string|max:150',
        'city' => 'required|string|max:100',
        'state' => 'nullable|string|max:100',
        'event_date' => 'nullable|date',
        'event_time' => 'nullable',
        'duration_days' => 'nullable|integer|min:1',
        'guests' => 'nullable|integer|min:1',
        'starting_price' => 'nullable|numeric|min:0',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'highlights' => 'nullable|array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'nullable|integer',
        'meta_title' => 'nullable|string|max:150',
        'meta_description' => 'nullable|string|max:300',
    ];

    protected function viewData(array $extra = []): array
    {
        return array_merge($extra, ['hasShow' => true]);
    }
}
