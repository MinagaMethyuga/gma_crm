<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Mail\UnpaidRegistrationReminderMail;
use App\Models\Order;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ProcessUnpaidRegistrations extends Command
{
    protected $signature = 'users:process-unpaid-registrations';

    protected $description = 'Send 24h, 7d, and 13d unpaid registration reminders and delete still-unpaid accounts on day 14';

    public function handle(): int
    {
        $users = User::query()
            ->where('role', UserRole::Member)
            ->whereNull('plan_id')
            ->get();

        $sent1 = 0;
        $sent2 = 0;
        $sent3 = 0;
        $deleted = 0;

        foreach ($users as $user) {
            if ($this->hasPaidOrActiveMembership($user)) {
                continue;
            }

            // Stage 4 (Day 14): Delete pending unpaid account 24h after the Day-13 final warning
            if (
                $user->created_at->lte(now()->subDays(14))
                && $user->registration_reminder_3_sent_at !== null
                && $user->registration_reminder_3_sent_at->lte(now()->subHours(24))
            ) {
                Log::info('Deleting unpaid pending registration after 14 days', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'registered_at' => $user->created_at->toIso8601String(),
                ]);
                $user->delete();
                $deleted++;

                continue;
            }

            // Stage 3 (Day 13): Final 24-hour warning before deletion
            if ($user->registration_reminder_3_sent_at === null && $user->created_at->lte(now()->subDays(13))) {
                if ($this->sendReminder(
                    $user,
                    'emails.registration-reminder-3',
                    '24 hours left before your pending GMA registration is removed'
                )) {
                    $user->update(['registration_reminder_3_sent_at' => now()]);
                    $sent3++;
                }

                continue;
            }

            // Stage 2 (Day 7): 7-day reminder
            if ($user->registration_reminder_2_sent_at === null && $user->created_at->lte(now()->subDays(7))) {
                if ($this->sendReminder(
                    $user,
                    'emails.registration-reminder-2',
                    "It's been 7 days — your GMA membership is still waiting"
                )) {
                    $user->update(['registration_reminder_2_sent_at' => now()]);
                    $sent2++;
                }

                continue;
            }

            // Stage 1 (24 Hours): Friendly first reminder
            if ($user->registration_reminder_1_sent_at === null && $user->created_at->lte(now()->subHours(24))) {
                if ($this->sendReminder(
                    $user,
                    'emails.registration-reminder-1',
                    "Still thinking it over? Here's what's waiting inside GMA"
                )) {
                    $user->update(['registration_reminder_1_sent_at' => now()]);
                    $sent1++;
                }
            }
        }

        $this->info("Processed unpaid registrations: 24h={$sent1}, 7d={$sent2}, 13d={$sent3}, deleted={$deleted}");

        return self::SUCCESS;
    }

    private function hasPaidOrActiveMembership(User $user): bool
    {
        if ($user->plan_id !== null || $user->hasActiveMembership()) {
            return true;
        }

        return Order::query()
            ->where('user_id', $user->id)
            ->where('status', 'paid')
            ->exists();
    }

    private function sendReminder(User $user, string $view, string $subject): bool
    {
        if (! $user->email) {
            return false;
        }

        try {
            Mail::to($user->email)->send(new UnpaidRegistrationReminderMail($user, $subject, $view));

            return true;
        } catch (\Throwable $e) {
            Log::warning('Failed to send unpaid registration reminder email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'view' => $view,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
