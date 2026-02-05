<?php

class TenderRepository
{
    public static function find(int $id): ?array
    {
        $stmt = DB::pdo()->prepare(
            "SELECT * FROM tenders WHERE id = ?"
        );
        $stmt->execute([$id]);

        $tender = $stmt->fetch();

        if (!$tender) {
            return null;
        }

        $tender['_type'] = 'Tender';

        return $tender;
    }

    public static function approve(int $id): void
    {
        DB::pdo()
            ->prepare("UPDATE tenders SET status = 'approved' WHERE id = ?")
            ->execute([$id]);
    }
}
