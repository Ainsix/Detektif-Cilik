<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class AchievementService
{
    public static function berikan(int $userId, string $caseNo): void
    {
        DB::transaction(function () use ($userId, $caseNo) {

            $player = DB::table('players')
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();

            if (!$player) {
                return;
            }

            $achievement = DB::table('achievements')
                ->where('case_id', (int) $caseNo)
                ->first();

            if (!$achievement) {
                return;
            }

            $sudahAda = DB::table('player_achievements')
                ->where('player_id', $player->player_id)
                ->where('achievement_id', $achievement->achievement_id)
                ->exists();

            if ($sudahAda) {
                return;
            }

            DB::table('player_achievements')->insert([
                'player_id' => $player->player_id,
                'achievement_id' => $achievement->achievement_id,
                'earned_at' => now(),
            ]);

            DB::table('players')
                ->where('player_id', $player->player_id)
                ->increment('xp', $achievement->xp_bonus ?? 0);
        });
    }
}
