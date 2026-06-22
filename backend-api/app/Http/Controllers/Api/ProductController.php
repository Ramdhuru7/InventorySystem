<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('in_stock')) {
            if ($request->in_stock == 'true') {
                $query->where('stock_quantity', '>', 0);
            }
        }

        $products = $query->paginate(10);

        return response()->json($products);
    }
}
