<?php

namespace App\Actions\Community;

use App\Models\CommunityGroup;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class JoinOfficialGroup
{
    /**
     * Enrol a user in the official association group.
     *
     * Every member is added automatically when they register. Safe to call
     * repeatedly: an existing membership keeps its current role and join date.
     */
    public function handle(User $user, string $role = 'member'): void
    {
        if (! Schema::hasTable('community_groups')) {
            return;
        }

        $group = CommunityGroup::where('slug', CommunityGroup::SLUG_OFFICIAL)->first();

        if (! $group) {
            return;
        }

        $group->members()->syncWithoutDetaching([
            $user->id => ['role' => $role, 'joined_at' => now()],
        ]);
    }
}
