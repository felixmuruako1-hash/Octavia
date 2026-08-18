<?php

namespace App\Domain\Community\Actions;

use App\Domain\Community\Models\CommunityPost;
use App\Domain\Community\Models\CommunityReaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ToggleReaction
{
    public function handle(User $user, Model $reactable, string $type = 'like'): bool
    {
        $existing = CommunityReaction::where([
            'user_id' => $user->id,
            'reactable_type' => $reactable->getMorphClass(),
            'reactable_id' => $reactable->id,
            'type' => $type,
        ])->first();

        if ($existing) {
            $existing->delete();
            $this->syncCount($reactable, -1);

            return false;
        }

        CommunityReaction::create([
            'user_id' => $user->id,
            'reactable_type' => $reactable->getMorphClass(),
            'reactable_id' => $reactable->id,
            'type' => $type,
        ]);
        $this->syncCount($reactable, 1);

        return true;
    }

    private function syncCount(Model $reactable, int $delta): void
    {
        if ($reactable instanceof CommunityPost) {
            $reactable->increment('reactions_count', $delta);
        }
    }
}
