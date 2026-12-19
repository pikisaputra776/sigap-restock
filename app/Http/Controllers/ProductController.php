<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'size' => ['nullable', 'in:A4,A5'],
            'color' => ['nullable', 'in:Merah,Biru,Hitam,Hijau'],
        ]);

        $products = Product::active()
            ->when($validated['q'] ?? null, function ($query, $q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('code', 'like', "%{$q}%")
                        ->orWhere('name', 'like', "%{$q}%")
                        ->orWhere('edition', 'like', "%{$q}%");
                });
            })
            ->when($validated['size'] ?? null, fn ($query, $size) => $query->where('size', $size))
            ->when($validated['color'] ?? null, fn ($query, $color) => $query->where('color', $color))
            ->orderBy('name')->orderBy('edition')->orderBy('size')->orderBy('color')
            ->paginate(50)->withQueryString();

        return view('products.index', [
            'products' => $products,
            'totalVariants' => Product::active()->count(),
            'lowStockCount' => Product::active()
                ->where('minimum_stock', '>', 0)
                ->whereColumn('stock', '<=', 'minimum_stock')->count(),
        ]);
    }

    public function edit(Product $product): View
    {
        return view('products.edit', ['product' => $product]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'minimum_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'target_stock' => ['required', 'integer', 'min:0', 'max:1000000', 'gte:minimum_stock'],
        ], [
            'target_stock.gte' => 'Target stok tidak boleh lebih kecil dari stok minimum.',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Data ' . $product->code . ' berhasil diperbarui.');
    }
}
