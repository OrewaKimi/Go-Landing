<!-- ================================== -->
<!-- resources/views/admin/products/edit.blade.php -->
<!-- ================================== -->
@extends('admin.layouts.app')

@section('title', 'Edit Template')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.products.index') }}" class="mr-4 p-2 hover:bg-gray-800 rounded-lg transition">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold">Edit Template</h1>
    </div>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="bg-[#1a1a1a] rounded-lg p-8 border border-gray-800">
            <div class="space-y-6">
                <!-- Nama Template -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Nama Template <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" required value="{{ old('name', $product->name) }}"
                        class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white">
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-medium mb-2">Deskripsi <span class="text-red-500">*</span></label>
                    <textarea name="description" rows="5" required
                        class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white">{{ old('description', $product->description) }}</textarea>
                </div>

                <!-- Kategori & Harga -->
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Kategori</label>
                        <select name="category" required
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white">
                            <option value="Business" {{ $product->category == 'Business' ? 'selected' : '' }}>Business</option>
                            <option value="E-commerce" {{ $product->category == 'E-commerce' ? 'selected' : '' }}>E-commerce</option>
                            <option value="Portfolio" {{ $product->category == 'Portfolio' ? 'selected' : '' }}>Portfolio</option>
                            <option value="Corporate" {{ $product->category == 'Corporate' ? 'selected' : '' }}>Corporate</option>
                            <option value="Real Estate" {{ $product->category == 'Real Estate' ? 'selected' : '' }}>Real Estate</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white">
                    </div>
                </div>

                <!-- Harga Diskon & Stok -->
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Harga Diskon</label>
                        <input type="number" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Stok</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                            class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white">
                    </div>
                </div>

                <!-- Demo URL -->
                <div>
                    <label class="block text-sm font-medium mb-2">Demo URL</label>
                    <input type="url" name="demo_url" value="{{ old('demo_url', $product->demo_url) }}"
                        class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white">
                </div>

                <!-- Image Upload -->
                <div>
                    <label class="block text-sm font-medium mb-2">Gambar Produk</label>
                    @if($product->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover rounded-lg">
                    </div>
                    @endif
                    <input type="file" name="image" accept="image/*"
                        class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-red-600 file:text-white">
                </div>

                <!-- File Template -->
                <div>
                    <label class="block text-sm font-medium mb-2">File Template (ZIP)</label>
                    @if($product->file_path)
                    <p class="text-sm text-gray-400 mb-2">File saat ini: {{ basename($product->file_path) }}</p>
                    @endif
                    <input type="file" name="file_path" accept=".zip"
                        class="w-full bg-[#0a0a0a] border border-gray-800 rounded-lg px-4 py-3 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-red-600 file:text-white">
                </div>

                <!-- Settings -->
                <div class="border-t border-gray-800 pt-6">
                    <h3 class="text-lg font-bold mb-4">Pengaturan</h3>
                    <div class="space-y-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_popular" value="1" {{ $product->is_popular ? 'checked' : '' }}
                                class="w-4 h-4 text-red-600 bg-gray-800 border-gray-600 rounded">
                            <span class="ml-2">Produk Populer</span>
                        </label>

                        <label class="flex items-center">
                            <input type="checkbox" name="is_new" value="1" {{ $product->is_new ? 'checked' : '' }}
                                class="w-4 h-4 text-red-600 bg-gray-800 border-gray-600 rounded">
                            <span class="ml-2">Produk Baru</span>
                        </label>

                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}
                                class="w-4 h-4 text-red-600 bg-gray-800 border-gray-600 rounded">
                            <span class="ml-2">Aktif</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-800">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-3 bg-gray-800 hover:bg-gray-700 rounded-lg transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 rounded-lg transition">
                    Update Template
                </button>
            </div>
        </div>
    </form>
</div>
@endsection