<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @tags Products
 */
class ProductController extends Controller
{
    /**
     * List all products.
     *
     * Returns a paginated list of all active products.
     * Supports filtering by `category` and `is_active` query parameters.
     *
     * @queryParam category string Filter products by category. Example: Electronics
     * @queryParam is_active boolean Filter by active status (1 or 0). Example: 1
     * @queryParam per_page int Number of items per page (default: 15). Example: 10
     *
     * @response AnonymousResourceCollection<ProductResource>
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Product::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        $products = $query->latest()->paginate($request->get('per_page', 15));

        return ProductResource::collection($products);
    }

    /**
     * Create a new product.
     *
     * Stores a newly created product in the database and returns the product data.
     *
     * @response 201 ProductResource
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Show a product.
     *
     * Returns the details of a single product by its ID.
     *
     * @response ProductResource
     */
    public function show(Product $product): ProductResource
    {
        return new ProductResource($product);
    }

    /**
     * Update a product.
     *
     * Updates an existing product's data. Only send the fields you want to update.
     *
     * @response ProductResource
     */
    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $product->update($request->validated());

        return new ProductResource($product->fresh());
    }

    /**
     * Delete a product.
     *
     * Soft-deletes a product by its ID. The record is retained in the database
     * but will no longer appear in the product list.
     *
     * @response 204
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json(null, 204);
    }
}
