<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LeverantModel extends Model
{
    /**
     * Haal het magazijn overzicht op.
     *
     * @return array
     */
    public function getMagazijnOverzicht()
    {
        return DB::select("
            SELECT 
                P.Barcode,
                P.Naam,
                COALESCE(M.VerpakkingsEenheid, '-') AS VerpakkingsEenheid,
                SUM(M.AantalAanwezig) AS AantalAanwezig,
                GROUP_CONCAT(DISTINCT A.Naam ORDER BY A.Naam SEPARATOR ', ') AS Allergenen,
                L.Naam AS LeverancierNaam,
                MAX(PPL.DatumLevering) AS LaatsteLevering
            FROM product P
            LEFT JOIN magazijn M ON P.Id = M.ProductId
            LEFT JOIN productperallergeen PPA ON P.Id = PPA.ProductId
            LEFT JOIN allergeen A ON PPA.AllergeenId = A.Id
            LEFT JOIN productperleverancier PPL ON P.Id = PPL.ProductId
            LEFT JOIN leverancier L ON PPL.LeverancierId = L.Id
            GROUP BY P.Id, M.VerpakkingsEenheid
            ORDER BY P.Naam ASC
        ");
    }

    /**
     * Haal leveringsinformatie van een product op.
     */
    public function sp_GetLeverantieInfo($id)
    {
        return DB::select('CALL sp_GetLeverantieInfo(?)', [$id]);
    }

    /**
     * Haal leverancierinformatie van een product op.
     */
    public function sp_GetLeverancierInfo($id)
    {
        return DB::select('CALL sp_GetLeverancierInfo(?)', [$id]);
    }
}
