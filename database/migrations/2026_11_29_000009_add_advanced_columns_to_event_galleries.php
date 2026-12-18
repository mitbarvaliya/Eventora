<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('event_galleries')) {
            Schema::table('event_galleries', function (Blueprint $table) {
                if (! Schema::hasColumn('event_galleries', 'tags')) {
                    $table->json('tags')->nullable()->after('caption');
                }
                if (! Schema::hasColumn('event_galleries', 'is_approved')) {
                    $table->boolean('is_approved')->default(true)->after('tags');
                }
                if (! Schema::hasColumn('event_galleries', 'client_approved')) {
                    $table->boolean('client_approved')->default(false)->after('is_approved');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('event_galleries')) {
            Schema::table('event_galleries', function (Blueprint $table) {
                $table->dropColumn(['tags', 'is_approved', 'client_approved']);
            });
        }
    }
};
