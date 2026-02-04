<?php

namespace App\Services;

use DB;

class TenderService
{
    public static function approve(int $tenderId, int $userId): void
    {
        DB::beginTransaction();

        try {
            DB::execute(
                "UPDATE tenders SET status = 'awarded' WHERE id = ?",
                [$tenderId]
            );

            DB::execute(
                "INSERT INTO logs (user_id, action) VALUES (?, ?)",
                [$userId, "Approved tender ID {$tenderId}"]
            );

            DB::commit();

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }
}