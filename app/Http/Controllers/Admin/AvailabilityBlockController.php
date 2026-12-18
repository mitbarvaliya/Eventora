<?php

namespace App\Http\Controllers\Admin;

use App\Models\AvailabilityBlock;
use App\Models\Booking;

class AvailabilityBlockController extends CrudController
{
    protected string $model = AvailabilityBlock::class;
    protected string $route = 'admin.availability-blocks';
    protected string $title = 'Availability block';
    protected string $permission = 'bookings.manage';
    protected string $orderBy = 'date';
    protected string $orderDirection = 'desc';
    protected array $searchFields = ['venue', 'staff_name', 'reason', 'source'];

    protected function fields(): array
    {
        return [
            ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'required' => true],
            ['name' => 'venue', 'label' => 'Venue'],
            ['name' => 'staff_name', 'label' => 'Staff member'],
            ['name' => 'reason', 'label' => 'Reason'],
            ['name' => 'source', 'label' => 'Source', 'type' => 'select', 'options' => ['manual' => 'Manual block', 'maintenance' => 'Maintenance', 'booking' => 'Booking']],
            ['name' => 'booking_id', 'label' => 'Linked booking', 'type' => 'select', 'options' => Booking::orderBy('reference')->pluck('reference', 'id')->all()],
        ];
    }

    protected function columns(): array
    {
        return [
            ['key' => 'date', 'label' => 'Date', 'format' => 'date'],
            ['key' => 'venue', 'label' => 'Venue'],
            ['key' => 'staff_name', 'label' => 'Staff'],
            ['key' => 'reason', 'label' => 'Reason'],
            ['key' => 'source', 'label' => 'Source', 'format' => 'status'],
        ];
    }

    protected function rulesFor(?int $id): array
    {
        return [
            'date' => 'required|date',
            'venue' => 'nullable|string|max:150',
            'staff_name' => 'nullable|string|max:120',
            'reason' => 'nullable|string|max:200',
            'source' => 'nullable|string|max:40',
            'booking_id' => 'nullable|exists:bookings,id',
        ];
    }
}
