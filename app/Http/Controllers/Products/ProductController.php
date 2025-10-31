<?php

namespace App\Http\Controllers\Products;

use App\Actions\Product\InitCompanyProductAction;
use App\Actions\Product\InitProductGroupAction;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Tender;
use App\Models\TenderProduct;
use App\Services\Tender\TenderStatusUpdateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public TenderStatusUpdateService $statusUpdate;

    public function __construct(TenderStatusUpdateService $statusUpdate)
    {
        $this->statusUpdate = $statusUpdate;
    }

    public function index()
    {
        $products = Product::with('companyProducts')
            ->orderBy('code');

        return view('products.main', [
            'products' => $products->paginate(50)
        ]);
    }

    public function edit(Product $product)
    {
        $product = Product::where('id', $product->id)
            ->first();

        return view('products.edit', [
            'product' => $product
        ]);
    }

    public function update(Product $product, Request $request)
    {
        $product->update([
            'feature' => $request->feature
        ]);

        return redirect('products');
    }

    public function show(int $id)
    {
        $product = Product::where('id', $id)
            ->with('companyProducts', 'tenders.status', 'tenders')
            ->first();

        if ($product->tenders) {
            $tenders = $product->tenders->unique()->paginate();
        }

        return view('products.show', [
            'product' => $product ?? null,
            'tenders' => $tenders ?? null
        ]);
    }
}
