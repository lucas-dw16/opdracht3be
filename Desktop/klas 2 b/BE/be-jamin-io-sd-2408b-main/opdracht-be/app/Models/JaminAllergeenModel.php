<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class JaminAllergeenModel extends Model
{
    /**
     * Haal productinformatie en bijbehorende allergenen op.
     *
     * @param int|string $productId
     * @return array
     */
    public function getAllergeenData(int|string $productId): array
    {
        // Haal productinformatie op via stored procedure
        $productResult = DB::select('CALL sp_GetAllergeenProInfo(?)', [$productId]);
        $product = $productResult[0] ?? null;

        // Haal allergeneninformatie op via stored procedure
        $allergenen = DB::select('CALL sp_GetAllergeenInfo(?)', [$productId]);


        return [
            'product' => $product,
            'allergenen' => $allergenen,
        ];
    }
}
