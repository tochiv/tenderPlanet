<?php

namespace App\Http\Controllers\TrashProducts;

use App\Http\Controllers\Controller;
use App\Models\TrashProduct;
use Illuminate\Http\Request;

class TrashProductsController extends Controller
{
    public function index()
    {
        $products = TrashProduct::orderBy('id')
            ->paginate(10);

        return view('trash-products.main', [
            'products' => $products
        ]);
    }

    public function delete(int $id)
    {
        TrashProduct::find($id)->delete();

        return back();
    }
}
