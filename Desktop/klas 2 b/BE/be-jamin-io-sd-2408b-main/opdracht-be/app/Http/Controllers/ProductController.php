<?php

namespace App\Http\Controllers;

use App\Models\ProductModel;
use App\Models\LeverantModel;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private ProductModel $productModel;
    private LeverantModel $leverantModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->leverantModel = new LeverantModel();
    }

    /**
     * Overzicht van alle producten in het magazijn.
     */
    public function index()
    {
        $products = $this->productModel->sp_GetAllProducts();

        return view('product.index', [
            'title' => 'Overzicht Magazijn Jamin',
            'products' => $products,
        ]);
    }

    /**
     * Toon alle allergenen van een product.
     *
     * @param int $id Product ID
     */
    public function allergenenInfo($id)
    {
        $allergenen = $this->productModel->sp_GetProductAllergenen($id) ?: [];

        return view('product.allergeenInfo', [
            'title' => 'Allergeen Informatie',
            'allergenen' => $allergenen,
        ]);
    }

    /**
     * Toon leverantie-informatie van een product.
     *
     * @param int $id Product ID
     */
    public function leverantieInfo($id)
    {
        $leverancierInfo = $this->leverantModel->sp_GetLeverancierInfo($id) ?: [];
        $productLeveranties = $this->leverantModel->sp_GetLeverantieInfo($id) ?: [];

        return view('product.leverantieInfo', [
            'title' => 'Leverantie Informatie',
            'Leverancier' => $leverancierInfo,
            'leverant' => $productLeveranties,
        ]);
    }

    /**
     * Formulier voor het toevoegen van een nieuwe levering.
     */
    public function create()
    {
        return view('product.create', [
            'title' => 'Nieuwe Levering Toevoegen',
        ]);
    }

    /**
     * Opslaan van een nieuwe levering in het magazijn.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer',
            'aantal' => 'required|integer|min:1',
            'datum_eerstvolgende_levering' => 'required|date',
        ]);

        $this->productModel->addProductLevering(
            $validated['product_id'],
            $validated['aantal'],
            $validated['datum_eerstvolgende_levering']
        );

        return redirect()->route('products.leverantieInfo', $validated['product_id'])
                         ->with('success', 'Levering succesvol toegevoegd.');
    }

    /**
     * Extra methodes (show, edit, update, destroy) kun je later toevoegen indien nodig.
     */
}
