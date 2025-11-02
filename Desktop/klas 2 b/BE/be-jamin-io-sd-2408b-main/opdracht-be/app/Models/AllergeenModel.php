<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AllergeenModel extends Model
{
    /**
     * Haal alle allergenen op.
     *
     * @return array
     */
    public function sp_GetAllAllergenen(): array
    {
        return DB::select('CALL Sp_GetAllAllergenen');
    }

    /**
     * Maak een nieuwe allergeen aan.
     */
    public function sp_CreateAllergeen(string $name, string $description): int
    {
        $row = DB::selectOne(
            'CALL sp_CreateAllergeen(:name, :description)',
            ['name' => $name, 'description' => $description]
        );
        return $row->new_id ?? 0;
    }

    /**
     * Verwijder een allergeen.
     */
    public function sp_DeleteAllergeen(int $id): int
    {
        $result = DB::selectOne(
            'CALL sp_DeleteAllergeen(:id)',
            ['id' => $id]
        );
        return $result->affected ?? 0;
    }

    /**
     * Haal een allergeen op via ID.
     */
    public function sp_GetAllergeenById(int $id): object|null
    {
        return DB::selectOne('CALL sp_GetAllergeenById(:id)', ['id' => $id]);
    }

    /**
     * Update een allergeen.
     */
    public function sp_UpdateAllergeen(int $id, string $naam, string $omschrijving): int
    {
        $row = DB::selectOne(
            'CALL sp_UpdateAllergeen(:id, :naam, :omschrijving)',
            ['id' => $id, 'naam' => $naam, 'omschrijving' => $omschrijving]
        );
        return $row->affected ?? 0;
    }
}
