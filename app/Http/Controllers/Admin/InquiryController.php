<?php

namespace App\Http\Controllers\Admin;

use App\Models\Event;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends CrudController
{
    protected string $model = Inquiry::class;
    protected string $route = 'admin.inquiries';
    protected string $title = 'Enquiry';
    protected string $permission = 'inquiries.manage';
    protected array $searchFields = ['reference', 'name', 'email', 'phone'];
    protected bool $hasShow = true;

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Client name', 'type' => 'text', 'required' => true],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
            ['name' => 'phone', 'label' => 'Phone', 'type' => 'text', 'required' => true],
            ['name' => 'event_id', 'label' => 'Related event', 'type' => 'select', 'options' => ['' => 'None'] + Event::orderBy('title')->pluck('title', 'id')->all()],
            ['name' => 'event_type', 'label' => 'Event type', 'type' => 'text'],
            ['name' => 'event_date', 'label' => 'Event date', 'type' => 'date'],
            ['name' => 'guests', 'label' => 'Guests', 'type' => 'number'],
            ['name' => 'city', 'label' => 'City', 'type' => 'text'],
            ['name' => 'message', 'label' => 'Message', 'type' => 'textarea', 'rows' => 5],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => array_combine(Inquiry::$statuses, array_map('ucfirst', Inquiry::$statuses))],
            ['name' => 'admin_note', 'label' => 'Internal note', 'type' => 'textarea', 'rows' => 4],
        ];
    }

    protected array $columns = [
        ['key' => 'reference', 'label' => 'Reference'],
        ['key' => 'name', 'label' => 'Client'],
        ['key' => 'email', 'label' => 'Email'],
        ['key' => 'event_type', 'label' => 'Type'],
        ['key' => 'event_date', 'label' => 'Event date', 'format' => 'date'],
        ['key' => 'status', 'label' => 'Status', 'format' => 'status'],
        ['key' => 'created_at', 'label' => 'Received', 'format' => 'datetime'],
    ];

    protected array $rules = [
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:150',
        'phone' => 'required|string|max:30',
        'event_id' => 'nullable|exists:events,id',
        'event_type' => 'nullable|string|max:100',
        'event_date' => 'nullable|date',
        'guests' => 'nullable|integer|min:1',
        'city' => 'nullable|string|max:100',
        'message' => 'nullable|string',
        'status' => 'required|in:new,contacted,confirmed,cancelled',
        'admin_note' => 'nullable|string',
    ];

    public function show($id)
    {
        $inquiry = Inquiry::with('event')->findOrFail($id);

        return view('admin.inquiries.show', [
            'inquiry' => $inquiry,
            'title' => 'Enquiry '.$inquiry->reference,
        ]);
    }

    public function update(Request $request, $id)
    {
        return parent::update($request, $id);
    }

    protected function viewData(array $extra = []): array
    {
        return array_merge($extra, ['hasShow' => true]);
    }
}
