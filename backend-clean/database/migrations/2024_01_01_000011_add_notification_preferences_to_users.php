<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notifications_enabled')->default(true);
            $table->boolean('order_notifications')->default(true);
            $table->boolean('campaign_notifications')->default(true);
            $table->boolean('promotional_notifications')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'notifications_enabled',
                'order_notifications',
                'campaign_notifications',
                'promotional_notifications'
            ]);
        });
    }
};
