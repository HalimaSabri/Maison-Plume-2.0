<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier'])
            ->active()
            ->inStock();

        // Filter by category
        if ($request->has('category')) {
            $query->byCategory($request->category);
        }

        // Filter by supplier
        if ($request->has('supplier')) {
            $query->bySupplier($request->supplier);
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by color
        if ($request->has('color')) {
            $query->where('color', $request->color);
        }

        // Search
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Sort
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $products = $query->paginate(12);

        return response()->json([
            'data' => $products->items(),
            'pagination' => [
                'currentPage' => $products->currentPage(),
                'totalPages' => $products->lastPage(),
                'totalItems' => $products->total(),
                'itemsPerPage' => $products->perPage(),
            ],
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['category', 'supplier', 'reviews' => function($query) {
            $query->approved()->latest();
        }]);

        return response()->json([
            'product' => $product,
        ]);
    }

    public function featured()
    {
        $products = Product::with(['category', 'supplier'])
            ->active()
            ->featured()
            ->inStock()
            ->take(8)
            ->get();

        return response()->json([
            'data' => $products,
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query) {
            return response()->json([
                'data' => [],
            ]);
        }

        $products = Product::with(['category', 'supplier'])
            ->active()
            ->inStock()
            ->where('name', 'like', '%' . $query . '%')
            ->orWhere('description', 'like', '%' . $query . '%')
            ->take(10)
            ->get();

        return response()->json([
            'data' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'promo_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'images' => 'nullable|array',
            'images.*' => 'string',
            'weight' => 'nullable|numeric|min:0',
            'color' => 'nullable|string|max:50',
            'size' => 'nullable|string|max:50',
            'is_featured' => 'boolean',
        ]);

        $product = Product::create([
            ...$request->all(),
            'supplier_id' => $request->user()->supplier->id ?? null,
            'sku' => 'PRD-' . strtoupper(uniqid()),
        ]);

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product->load(['category', 'supplier']),
        ], 201);
    }

    public function update(Request $request, Product $product)
    {
        // Check if user owns this product (supplier) or is admin
        if ($request->user()->role !== 'admin' && 
            ($request->user()->role !== 'supplier' || $product->supplier_id !== $request->user()->supplier->id)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'promo_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'images' => 'nullable|array',
            'images.*' => 'string',
            'weight' => 'nullable|numeric|min:0',
            'color' => 'nullable|string|max:50',
            'size' => 'nullable|string|max:50',
            'is_featured' => 'boolean',
        ]);

        $product->update($request->all());

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product->load(['category', 'supplier']),
        ]);
    }

    public function destroy(Request $request, Product $product)
    {
        // Check if user owns this product (supplier) or is admin
        if ($request->user()->role !== 'admin' && 
            ($request->user()->role !== 'supplier' || $product->supplier_id !== $request->user()->supplier->id)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully',
        ]);
    }

    public function supplierProducts(Request $request)
    {
        $products = Product::with(['category', 'supplier'])
            ->where('supplier_id', $request->user()->supplier->id)
            ->paginate(12);

        return response()->json([
            'data' => $products->items(),
            'pagination' => [
                'currentPage' => $products->currentPage(),
                'totalPages' => $products->lastPage(),
                'totalItems' => $products->total(),
                'itemsPerPage' => $products->perPage(),
            ],
        ]);
    }
}
