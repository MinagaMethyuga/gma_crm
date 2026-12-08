<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('registration_reminder_1_sent_at')->nullable()->after('plan_subscribed_at');
            $table->timestamp('registration_reminder_2_sent_at')->nullable()->after('registration_reminder_1_sent_at');
            $table->timestamp('registration_reminder_3_sent_at')->nullable()->after('registration_reminder_2_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'registration_reminder_1_sent_at',
                'registration_reminder_2_sent_at',
                'registration_reminder_3_sent_at',
            ]);
        });
    }
};
