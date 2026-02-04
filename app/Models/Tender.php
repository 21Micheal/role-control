<?php

namespace App\Models;

use DB;

class Tender
{
    public static function find(int $id): ?array
    {
        return DB::fetch(
            "SELECT * FROM tenders WHERE id = ?",
            [$id]
        );
    }
}
