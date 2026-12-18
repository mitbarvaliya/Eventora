<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('vendors')) {
            Schema::create('vendors', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('type')->default('other');
                $table->string('contact_person')->nullable();
                $table->string('phone')->nullable();
                $table->string('email')->nullable();
                $table->string('city')->nullable();
                $table->text('address')->nullable();
                $table->decimal('price_from', 12, 2)->nullable();
                $table->boolean('is_active')->default(true);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('bookings')) {
            Schema::create('bookings', function (Blueprint $table) {
                $table->id();
                $table->string('reference')->unique();
                $table->string('portal_token')->unique();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('event_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('inquiry_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
                $table->string('customer_name');
                $table->string('email');
                $table->string('phone');
                $table->date('event_date');
                $table->string('event_time')->nullable();
                $table->string('venue')->nullable();
                $table->string('city')->nullable();
                $table->unsignedInteger('guests')->default(0);
                $table->decimal('base_price', 12, 2)->default(0);
                $table->decimal('customization_price', 12, 2)->default(0);
                $table->decimal('total_price', 12, 2)->default(0);
                $table->string('payment_status')->default('pending');
                $table->string('payment_reference')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->string('status')->default('pending');
                $table->string('approval_status')->default('pending');
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->index('event_date');
                $table->index('status');
            });
        }

        if (! Schema::hasTable('booking_customizations')) {
            Schema::create('booking_customizations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
                $table->unsignedInteger('guest_count')->default(0);
                $table->string('theme')->nullable();
                $table->json('colors')->nullable();
                $table->json('menu')->nullable();
                $table->json('decor')->nullable();
                $table->json('add_ons')->nullable();
                $table->decimal('estimate', 12, 2)->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('booking_tasks')) {
            Schema::create('booking_tasks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->date('due_date')->nullable();
                $table->string('status')->default('pending');
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('booking_documents')) {
            Schema::create('booking_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->string('file');
                $table->string('uploaded_by')->default('client');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('booking_messages')) {
            Schema::create('booking_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
                $table->string('sender_name');
                $table->text('message');
                $table->boolean('is_admin')->default(false);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('booking_approvals')) {
            Schema::create('booking_approvals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('status')->default('pending');
                $table->text('decision_note')->nullable();
                $table->timestamp('decided_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('vendor_assignments')) {
            Schema::create('vendor_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
                $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();
                $table->string('role')->nullable();
                $table->date('assigned_date')->nullable();
                $table->string('status')->default('assigned');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('availability_blocks')) {
            Schema::create('availability_blocks', function (Blueprint $table) {
                $table->id();
                $table->date('date');
                $table->string('venue')->nullable();
                $table->string('staff_name')->nullable();
                $table->string('reason')->nullable();
                $table->string('source')->default('manual');
                $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
                $table->timestamps();
                $table->index('date');
            });
        }

        if (! Schema::hasTable('app_notifications')) {
            Schema::create('app_notifications', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('message');
                $table->string('channel')->default('in_app');
                $table->string('recipient')->nullable();
                $table->string('status')->default('pending');
                $table->string('notifiable_type')->nullable();
                $table->unsignedBigInteger('notifiable_id')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
                $table->index('status');
            });
        }

        if (! Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->nullable();
                $table->unsignedTinyInteger('rating')->default(5);
                $table->string('title')->nullable();
                $table->text('message');
                $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
                $table->boolean('is_verified')->default(false);
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('blog_posts')) {
            Schema::create('blog_posts', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('excerpt', 500)->nullable();
                $table->longText('body');
                $table->string('image')->nullable();
                $table->string('meta_title')->nullable();
                $table->string('meta_description')->nullable();
                $table->boolean('is_published')->default(false);
                $table->timestamp('published_at')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('app_notifications');
        Schema::dropIfExists('availability_blocks');
        Schema::dropIfExists('vendor_assignments');
        Schema::dropIfExists('booking_approvals');
        Schema::dropIfExists('booking_messages');
        Schema::dropIfExists('booking_documents');
        Schema::dropIfExists('booking_tasks');
        Schema::dropIfExists('booking_customizations');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('vendors');
    }
};
