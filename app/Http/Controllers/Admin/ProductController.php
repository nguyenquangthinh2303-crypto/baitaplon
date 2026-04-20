<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const SYSTEM_SIZES = ['M', 'L', 'XL'];

    public function index(Request $request): View
    {
        $query = Product::with(['category', 'variants'])->latest();

        if ($request->filled('q')) {
            $q = $request->string('q')->trim();
            $query->where('name', 'like', '%'.$q.'%');
        }

        $products = $query->paginate(12)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $systemColors = (array) config('atelier.system_colors', []);
        $systemSizes = self::SYSTEM_SIZES;

        return view('admin.products.create', compact('categories', 'systemColors', 'systemSizes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'images' => ['nullable', 'array', 'max:4'],
            'images.*' => ['image', 'max:4096'],
            'colors' => ['required', 'array', 'min:1'],
            'sizes' => ['required', 'array', 'min:1'],
            'sizes.*' => ['string'],
            'stocks' => ['nullable', 'array'],
        ]);

        $colorRows = $request->input('colors', []);
        $sizes = $request->input('sizes', []);
        $stocks = $request->input('stocks', []);

        $errors = [];
        if (! $this->hasAnyColorEnabled($colorRows)) {
            $errors['colors'] = 'Bạn phải chọn ít nhất 1 màu.';
        }
        if (! $this->hasAnySizeSelected($sizes)) {
            $errors['sizes'] = 'Bạn phải chọn ít nhất 1 size (M/L/XL).';
        }
        if ($errors !== []) {
            return back()->withErrors($errors)->withInput();
        }
        if (! $this->hasAnyVariantEnabled($colorRows, $sizes, $stocks)) {
            return back()->withErrors([
                'stocks' => 'Cần nhập tồn kho > 0 cho ít nhất một biến thể (màu × size).',
            ])->withInput();
        }

        unset($data['images']);

        $product = Product::create($data);

        $this->syncVariantsFromMatrix($request, $product);
        $this->syncImages($request, $product);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Đã tạo sản phẩm.');
    }

    public function edit(Product $product): View
    {
        $product->load(['variants', 'images']);
        $categories = Category::orderBy('name')->get();
        $systemColors = (array) config('atelier.system_colors', []);
        $systemSizes = self::SYSTEM_SIZES;

        return view('admin.products.edit', compact('product', 'categories', 'systemColors', 'systemSizes'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'images' => ['nullable', 'array', 'max:4'],
            'images.*' => ['image', 'max:4096'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
            'colors' => ['required', 'array', 'min:1'],
            'sizes' => ['required', 'array', 'min:1'],
            'sizes.*' => ['string'],
            'stocks' => ['nullable', 'array'],
        ]);

        $colorRows = $request->input('colors', []);
        $sizes = $request->input('sizes', []);
        $stocks = $request->input('stocks', []);

        $errors = [];
        if (! $this->hasAnyColorEnabled($colorRows)) {
            $errors['colors'] = 'Bạn phải chọn ít nhất 1 màu.';
        }
        if (! $this->hasAnySizeSelected($sizes)) {
            $errors['sizes'] = 'Bạn phải chọn ít nhất 1 size (M/L/XL).';
        }
        if ($errors !== []) {
            return back()->withErrors($errors)->withInput();
        }
        if (! $this->hasAnyVariantEnabled($colorRows, $sizes, $stocks)) {
            return back()->withErrors([
                'stocks' => 'Cần nhập tồn kho > 0 cho ít nhất một biến thể (màu × size).',
            ])->withInput();
        }

        unset($data['images'], $data['remove_images']);

        $product->update($data);

        $product->variants()->delete();
        $this->syncVariantsFromMatrix($request, $product);
        $this->syncImages($request, $product);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Đã cập nhật sản phẩm.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->load('images');
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->path);
        }
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Đã xóa sản phẩm.');
    }

    private function hasAnyVariantEnabled(mixed $rows, mixed $sizes, mixed $stocks): bool
    {
        if (! is_array($rows) || ! is_array($sizes) || $sizes === []) {
            return false;
        }

        $allowedSizes = self::SYSTEM_SIZES;
        $sizes = array_values(array_intersect($allowedSizes, array_map('strval', $sizes)));
        if ($sizes === []) {
            return false;
        }

        $stocksArr = is_array($stocks) ? $stocks : [];

        foreach ($rows as $colorKey => $row) {
            if (! is_array($row)) continue;
            $enabled = (bool) ($row['enabled'] ?? false);
            if (! $enabled) continue;

            foreach ($sizes as $size) {
                $stock = 0;
                if (isset($stocksArr[$colorKey]) && is_array($stocksArr[$colorKey]) && isset($stocksArr[$colorKey][$size])) {
                    $stock = (int) $stocksArr[$colorKey][$size];
                }
                if ($stock > 0) {
                    return true;
                }
            }
        }
        return false;
    }

    private function hasAnyColorEnabled(mixed $rows): bool
    {
        if (! is_array($rows)) {
            return false;
        }
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            if ((bool) ($row['enabled'] ?? false)) {
                return true;
            }
        }
        return false;
    }

    private function hasAnySizeSelected(mixed $sizes): bool
    {
        if (! is_array($sizes)) {
            return false;
        }
        $allowedSizes = self::SYSTEM_SIZES;
        $sizes = array_values(array_intersect($allowedSizes, array_map('strval', $sizes)));

        return $sizes !== [];
    }

    private function syncVariantsFromMatrix(Request $request, Product $product): void
    {
        $rows = $request->input('colors', []);
        $sizes = $request->input('sizes', []);
        $stocks = $request->input('stocks', []);
        $systemColors = (array) config('atelier.system_colors', []);
        $allowedSizes = self::SYSTEM_SIZES;
        $sizes = is_array($sizes) ? array_values(array_intersect($allowedSizes, array_map('strval', $sizes))) : [];
        $stocks = is_array($stocks) ? $stocks : [];

        foreach ($systemColors as $key => $_meta) {
            $row = is_array($rows) ? ($rows[$key] ?? null) : null;
            if (! is_array($row)) continue;
            if (! ((bool) ($row['enabled'] ?? false))) continue;

            foreach ($sizes as $size) {
                $stock = 0;
                if (isset($stocks[$key]) && is_array($stocks[$key]) && isset($stocks[$key][$size])) {
                    $stock = max(0, (int) $stocks[$key][$size]);
                }
                if ($stock < 1) {
                    continue;
                }
                ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => (string) $size,
                    'color' => (string) $key,
                    'stock' => $stock,
                ]);
            }
        }
    }

    private function syncImages(Request $request, Product $product): void
    {
        $product->load('images');

        $remove = $request->input('remove_images', []);
        if (is_array($remove) && $remove !== []) {
            $toRemove = $product->images->whereIn('id', array_map('intval', $remove));
            foreach ($toRemove as $img) {
                Storage::disk('public')->delete($img->path);
                $img->delete();
            }
        }

        $product->refresh()->load('images');
        $remainingSlots = max(0, 4 - $product->images->count());

        $files = $request->file('images', []);
        if (! is_array($files)) $files = [];

        $sort = (int) ($product->images->max('sort_order') ?? -1) + 1;
        foreach (array_slice($files, 0, $remainingSlots) as $file) {
            $path = $file->store('products/'.$product->id, 'public');
            $path = str_replace('\\', '/', (string) $path);
            ProductImage::create([
                'product_id' => $product->id,
                'path' => $path,
                'sort_order' => $sort++,
            ]);
        }

        $product->refresh()->load('images');
        // keep legacy column for convenience (index cards, etc.)
        if ($product->images->isNotEmpty()) {
            $product->image = $product->images->first()->path;
            $product->save();
        }
    }
}
