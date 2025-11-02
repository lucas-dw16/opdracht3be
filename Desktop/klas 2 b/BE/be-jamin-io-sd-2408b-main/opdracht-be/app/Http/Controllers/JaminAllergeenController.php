<?php

namespace App\Http\Controllers;

use App\Models\JaminAllergeenModel;

class JaminAllergeenController extends Controller
{
    protected JaminAllergeenModel $allergenenModel;

    public function __construct(JaminAllergeenModel $allergenenModel)
    {
        $this->allergenenModel = $allergenenModel;
    }

    /**
     * Toon allergeneninformatie voor een product.
     *
     * @param string $barcode
     * @return \Illuminate\View\View
     */
    public function index(string $barcode)
    {
        $data = $this->allergenenModel->getAllergeenData($barcode);

        return view('product.allergenenInfo', [
            'title' => 'Overzicht Allergenen',
            'product' => $data['product'] ?? null,
            'allergenen' => $data['allergenen'] ?? []
        ]);
    }
}
