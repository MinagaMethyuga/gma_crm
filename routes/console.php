<?php

use App\Models\TeamInvitation;
use Illuminate\Support\Facades\Schedule;

Schedule::call(function () {
    TeamInvitation::query()
        ->whereNotNull('expires_at')
        ->where('expires_at', '<', now())
        ->delete();
})->daily()->description('Delete expired team invitations');

Schedule::command('checkout:send-reminders')
    ->hourly()
    ->description('Send abandoned checkout reminder emails');

Schedule::command('users:process-unpaid-registrations')
    ->hourly()
    ->withoutOverlapping()
    ->description('Send 24h/7d/13d unpaid registration reminders and delete unpaid accounts on day 14');
