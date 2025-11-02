<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ProductModel extends Model
{
public function sp_GetAllProducts()
{
    return DB::select("
        SELECT 
            p.Barcode,
            p.Naam,
            GROUP_CONCAT(DISTINCT COALESCE(m.VerpakkingsEenheid, '') SEPARATOR ', ') AS VerpakkingsEenheid,
            SUM(COALESCE(m.AantalAanwezig,0)) AS AantalAanwezig
        FROM product p
        LEFT JOIN magazijn m ON p.Id = m.ProductId
        GROUP BY p.Id, p.Barcode, p.Naam
        ORDER BY p.Naam
    ");
}


}
