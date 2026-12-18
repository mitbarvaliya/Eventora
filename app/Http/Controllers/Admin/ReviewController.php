<?php

namespace App\Http\Controllers\Admin;

use App\Models\Booking;
use App\Models\Review;

class ReviewController extends CrudController
{
    protected string $model = Review::class;
    protected string $route = 'admin.reviews';
    protected string $title = 'Review';
    protected string $permission = 'reviews.manage';
    protected array $searchFields = ['name', 'email', 'title', 'message'];

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Customer name', 'required' => true],
            ['name' => 'email', 'label' => 'Email'],
            ['name' => 'rating', 'label' => 'Rating', 'type' => 'select', 'required' => true, 'options' => [5 => '5 stars', 4 => '4 stars', 3 => '3 stars', 2 => '2 stars', 1 => '1 star']],
            ['name' => 'title', 'label' => 'Title'],
            ['name' => 'message', 'label' => 'Message', 'type' => 'textarea', 'required' => true, 'rows' => 4],
            ['name' => 'booking_id', 'label' => 'Linked booking', 'type' => 'select', 'options' => Booking::orderBy('reference')->pluck('reference', 'id')->all()],
            ['name' => 'is_verified', 'label' => 'Verified customer', 'type' => 'checkbox'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected']],
        ];
    }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Customer'],
            ['key' => 'rating', 'label' => 'Rating', 'format' => 'rating'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'status', 'label' => 'Status', 'format' => 'status'],
            ['key' => 'is_verified', 'label' => 'Verified', 'format' => 'bool'],
            ['key' => 'created_at', 'label' => 'Submitted', 'format' => 'datetime'],
        ];
    }

    protected function rulesFor(?int $id): array
    {
        return [
            'name' => 'required|string|max:120',
            'email' => 'nullable|email|max:150',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:120',
            'message' => 'required|string',
            'booking_id' => 'nullable|exists:bookings,id',
            'is_verified' => 'nullable|boolean',
            'status' => 'required|in:pending,approved,rejected',
        ];
    }
}
