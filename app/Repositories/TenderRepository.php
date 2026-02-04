<?php

class TenderRepository
{
    public static function find(int $id): ?array
    {
        $pdo = DB::pdo();

        $stmt = $pdo->prepare("SELECT * FROM tenders WHERE id = ?");
        $stmt->execute([$id]);

        $tender = $stmt->fetch();

        if (!$tender) {
            return null;
        }

        $tender['_policy'] = TenderPolicy::class;

        return $tender;
    }

    public static function approve(int $id): void
    {
        DB::pdo()
            ->prepare("UPDATE tenders SET status = 'approved' WHERE id = ?")
            ->execute([$id]);
    }
}
