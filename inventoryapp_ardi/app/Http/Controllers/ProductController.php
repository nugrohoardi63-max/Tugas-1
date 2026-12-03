<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $query = Product::with('category')->latest();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->get();

        return view('product.index', compact('products', 'categories'));
    }

    public function create(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $selectedCategoryId = $request->query('category_id');

        return view('product.create', compact('categories', 'selectedCategoryId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'required|string',
            'price'       => 'required|integer|min:0',
            'stock'       => 'required|integer|min:0',
        ], [
            'name.required'        => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'image.required'       => 'Gambar produk wajib diunggah.',
            'image.image'          => 'Berkas harus berupa gambar.',
            'image.mimes'          => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max'            => 'Ukuran gambar maksimal 2 MB.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'price.required'       => 'Harga produk wajib diisi.',
            'price.integer'        => 'Harga harus berupa angka bulat.',
            'price.min'            => 'Harga tidak boleh kurang dari 0.',
            'stock.required'       => 'Stok produk wajib diisi.',
            'stock.integer'        => 'Stok harus berupa angka bulat.',
            'stock.min'            => 'Stok tidak boleh kurang dari 0.',
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        Product::create([
            'name'        => $validated['name'],
            'category_id' => $validated['category_id'],
            'image'       => $imagePath,
            'description' => $validated['description'],
            'price'       => $validated['price'],
            'stock'       => $validated['stock'],
        ]);

        return redirect()
            ->route('product.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $product = Product::with([
            'category',
            'transactions' => fn ($query) => $query->with('user')->latest(),
        ])->findOrFail($id);

        return view('product.show', compact('product'));
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'required|string',
            'price'       => 'required|integer|min:0',
            'stock'       => 'required|integer|min:0',
        ], [
            'name.required'        => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'image.image'          => 'Berkas harus berupa gambar.',
            'image.mimes'          => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max'            => 'Ukuran gambar maksimal 2 MB.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'price.required'       => 'Harga produk wajib diisi.',
            'price.integer'        => 'Harga harus berupa angka bulat.',
            'price.min'            => 'Harga tidak boleh kurang dari 0.',
            'stock.required'       => 'Stok produk wajib diisi.',
            'stock.integer'        => 'Stok harus berupa angka bulat.',
            'stock.min'            => 'Stok tidak boleh kurang dari 0.',
        ]);

        $imagePath = $product->image;

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name'        => $validated['name'],
            'category_id' => $validated['category_id'],
            'image'       => $imagePath,
            'description' => $validated['description'],
            'price'       => $validated['price'],
            'stock'       => $validated['stock'],
        ]);

        return redirect()
            ->route('product.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('product.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
