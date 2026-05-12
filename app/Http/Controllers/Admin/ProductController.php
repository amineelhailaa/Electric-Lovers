<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Cloudinary\Cloudinary;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('sort_order')->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function show(Product $product)
    {
        return redirect()->route('admin.products.edit', $product);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_fr' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'required|string',
            'description_fr' => 'required|string',
            'description_en' => 'required|string',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'currency' => 'required|string|max:10',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'volume_qty' => 'nullable|array',
            'volume_qty.*' => 'nullable|integer|min:2',
            'volume_price' => 'nullable|array',
            'volume_price.*' => 'nullable|numeric|min:0',
        ]);

        $volumePrices = null;
        if (!empty($validated['volume_qty']) && !empty($validated['volume_price'])) {
            $volumePrices = [];
            foreach ($validated['volume_qty'] as $index => $qty) {
                if ($qty && isset($validated['volume_price'][$index])) {
                    $volumePrices[(string)$qty] = (float) $validated['volume_price'][$index];
                }
            }
            if (empty($volumePrices)) {
                $volumePrices = null;
            }
        }

        $data = [
            'name' => ['ar' => $validated['name_ar'], 'fr' => $validated['name_fr'], 'en' => $validated['name_en']],
            'description' => ['ar' => $validated['description_ar'], 'fr' => $validated['description_fr'], 'en' => $validated['description_en']],
            'price' => $validated['price'],
            'old_price' => $validated['old_price'] ?? null,
            'currency' => $validated['currency'],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
            'volume_prices' => $volumePrices,
        ];

        if ($request->hasFile('image')) {
            $cloudinary = new Cloudinary(env('CLOUDINARY_URL'));
            $result = $cloudinary->uploadApi()->upload(
                $request->file('image')->getRealPath(),
                [
                    'folder' => 'products',
                    'transformation' => [
                        'width' => 1000,
                        'crop' => 'scale',
                        'quality' => 80,
                        'format' => 'webp',
                    ],
                ]
            );
            $data['image'] = $result['secure_url'];
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', __('products.created'));
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_fr' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'required|string',
            'description_fr' => 'required|string',
            'description_en' => 'required|string',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'currency' => 'required|string|max:10',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'volume_qty' => 'nullable|array',
            'volume_qty.*' => 'nullable|integer|min:2',
            'volume_price' => 'nullable|array',
            'volume_price.*' => 'nullable|numeric|min:0',
        ]);

        $volumePrices = null;
        if (!empty($validated['volume_qty']) && !empty($validated['volume_price'])) {
            $volumePrices = [];
            foreach ($validated['volume_qty'] as $index => $qty) {
                if ($qty && isset($validated['volume_price'][$index])) {
                    $volumePrices[(string)$qty] = (float) $validated['volume_price'][$index];
                }
            }
            if (empty($volumePrices)) {
                $volumePrices = null;
            }
        }

        $data = [
            'name' => ['ar' => $validated['name_ar'], 'fr' => $validated['name_fr'], 'en' => $validated['name_en']],
            'description' => ['ar' => $validated['description_ar'], 'fr' => $validated['description_fr'], 'en' => $validated['description_en']],
            'price' => $validated['price'],
            'old_price' => $validated['old_price'] ?? null,
            'currency' => $validated['currency'],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
            'volume_prices' => $volumePrices,
        ];

        if ($request->hasFile('image')) {
            if ($product->image) {
                $this->deleteCloudinaryImage($product->image);
            }

            $cloudinary = new Cloudinary(env('CLOUDINARY_URL'));
            $result = $cloudinary->uploadApi()->upload(
                $request->file('image')->getRealPath(),
                [
                    'folder' => 'products',
                    'transformation' => [
                        'width' => 1000,
                        'crop' => 'scale',
                        'quality' => 80,
                        'format' => 'webp',
                    ],
                ]
            );
            $data['image'] = $result['secure_url'];
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', __('products.updated'));
    }

    public function destroy(Product $product)
    {
        if ($product->orders()->exists()) {
            return redirect()->back()->with('error', __('products.has_orders'));
        }

        if ($product->image) {
            $this->deleteCloudinaryImage($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', __('products.deleted'));
    }

    private function deleteCloudinaryImage(string $url): void
    {
        if (!str_starts_with($url, 'http')) {
            return;
        }

        try {
            if (preg_match('#/upload/(?:v\d+/)?(.+)\.\w+$#', $url, $matches)) {
                $cloudinary = new Cloudinary(env('CLOUDINARY_URL'));
                $cloudinary->uploadApi()->destroy($matches[1]);
            }
        } catch (\Throwable) {
        }
    }
}
