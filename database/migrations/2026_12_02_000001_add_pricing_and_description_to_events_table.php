<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->text('description')->nullable()->after('title');
            $table->boolean('is_paid')->default(false)->after('seating_capacity');
            $table->unsignedInteger('price')->nullable()->after('is_paid'); // stored in cents
        });

        Schema::table('event_attendees', function (Blueprint $table) {
            $table->string('stripe_payment_intent')->nullable()->index()->after('registered_at');
            $table->unsignedInteger('amount_paid')->nullable()->after('stripe_payment_intent');
            $table->string('payment_status')->nullable()->after('amount_paid');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['description', 'is_paid', 'price']);
        });

        Schema::table('event_attendees', function (Blueprint $table) {
            $table->dropIndex(['stripe_payment_intent']);
            $table->dropColumn(['stripe_payment_intent', 'amount_paid', 'payment_status']);
        });
    }
};
