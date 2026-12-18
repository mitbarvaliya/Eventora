<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;

class FaqController extends CrudController
{
    protected string $model = Faq::class;
    protected string $route = 'admin.faqs';
    protected string $title = 'FAQ';
    protected string $permission = 'faqs.manage';
    protected string $orderBy = 'sort_order';
    protected string $orderDirection = 'asc';
    protected array $searchFields = ['question', 'answer'];

    protected array $fields = [
        ['name' => 'question', 'label' => 'Question', 'type' => 'text', 'required' => true],
        ['name' => 'answer', 'label' => 'Answer', 'type' => 'textarea', 'rows' => 6, 'required' => true],
        ['name' => 'is_active', 'label' => 'Visible on website', 'type' => 'checkbox', 'default' => true],
        ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'default' => 0],
    ];

    protected array $columns = [
        ['key' => 'question', 'label' => 'Question'],
        ['key' => 'answer', 'label' => 'Answer', 'limit' => 90],
        ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
    ];

    protected array $rules = [
        'question' => 'required|string|max:250',
        'answer' => 'required|string',
        'is_active' => 'boolean',
        'sort_order' => 'nullable|integer',
    ];
}
