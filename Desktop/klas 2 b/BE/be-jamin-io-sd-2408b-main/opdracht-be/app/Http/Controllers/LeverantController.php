<?php

namespace App\Http\Controllers;

use App\Models\LeverantModel;
use Illuminate\Http\Request;

class LeverantController extends Controller
{
    private LeverantModel $leverantModel;

    public function __construct()
    {
        $this->leverantModel = new LeverantModel();
    }

    /**
     * Toon leveringsinformatie van een product.
     *
     * @param int $id Product ID
     * @return \Illuminate\View\View
     */
    public function index($id)
    {
        // Haal leverancierinformatie op via stored procedure
        $leverancierInfo = $this->leverantModel->sp_GetLeverancierInfo($id) ?: [];

        // Haal alle leveringen van dit product op via stored procedure
        $productLeveranties = $this->leverantModel->sp_GetLeverantieInfo($id) ?: [];

        $leverancierInfo = collect($this->leverantModel->sp_GetLeverancierInfo($id));
        $productLeveranties = collect($this->leverantModel->sp_GetLeverantieInfo($id));


        // Stuur data naar de view
        return view('product.leverantieInfo', [
            'title'       => 'Leverings Informatie',
            'Leverancier' => $leverancierInfo,      // info van leverancier
            'leverant'    => $productLeveranties,   // alle leveringen van het product
        ]);
    }

    // Standaard CRUD-methodes (voorlopig leeg)
    public function create() {}
    public function store(Request $request) {}
    public function show(LeverantModel $leverantModel) {}
    public function edit(LeverantModel $leverantModel) {}
    public function update(Request $request, LeverantModel $leverantModel) {}
    public function destroy(LeverantModel $leverantModel) {}
}
