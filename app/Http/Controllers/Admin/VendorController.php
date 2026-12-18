<?php

namespace App\Http\Controllers\Admin;

use App\Models\Vendor;

class VendorController extends CrudController
{
    protected string $model = Vendor::class;
    protected string $route = 'admin.vendors';
    protected string $title = 'Vendor';
    protected string $permission = 'vendors.manage';
    protected array $searchFields = ['name', 'type', 'contact_person', 'phone', 'city'];

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Vendor name', 'required' => true],
            ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'required' => true, 'options' => [
                'venue' => 'Venue', 'caterer' => 'Caterer', 'decorator' => 'Decorator',
                'photographer' => 'Photographer', 'entertainment' => 'Entertainment', 'other' => 'Other',
            ]],
            ['name' => 'contact_person', 'label' => 'Contact person'],
            ['name' => 'phone', 'label' => 'Phone'],
            ['name' => 'email', 'label' => 'Email'],
            ['name' => 'city', 'label' => 'City'],
            ['name' => 'address', 'label' => 'Address', 'type' => 'textarea', 'rows' => 2],
            ['name' => 'price_from', 'label' => 'Price from (INR)'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
            ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea', 'rows' => 3],
        ];
    }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Vendor'],
            ['key' => 'type', 'label' => 'Type'],
            ['key' => 'contact_person', 'label' => 'Contact'],
            ['key' => 'phone', 'label' => 'Phone'],
            ['key' => 'city', 'label' => 'City'],
            ['key' => 'price_from', 'label' => 'Price from', 'format' => 'money'],
            ['key' => 'is_active', 'label' => 'Active', 'format' => 'bool'],
        ];
    }

    protected function rulesFor(?int $id): array
    {
        return [
            'name' => 'required|string|max:150',
            'type' => 'required|string|max:60',
            'contact_person' => 'nullable|string|max:120',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'city' => 'nullable|string|max:80',
            'address' => 'nullable|string',
            'price_from' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ];
    }
}
