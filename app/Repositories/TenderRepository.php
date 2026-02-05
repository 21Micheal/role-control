<?php

class TenderRepository
{
    protected static function hydrate(array $data): array
    {
        $data['_model'] = 'Tender';
        return $data;
    }


    public static function approve(int $id): void
    {
        DB::pdo()
            ->prepare("UPDATE tenders SET status = 'approved' WHERE id = ?")
            ->execute([$id]);
    }
}
