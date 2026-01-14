@extends('admin.layouts.app')

@section('title', 'Upload Template Baru')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800">
    <div class="max-w-5xl mx-auto px-4 py-12">
        <!-- Header -->
        <div class="text-center mb-12 animate-fade-in">
            <div class="inline-block mb-4 px-4 py-2 bg-red-600/20 text-red-400 rounded-full text-xs font-semibold uppercase tracking-wider border border-red-600/30 backdrop-blur-sm">
                ✨ Bagikan Template Terbaik Anda
            </div>
            <h1 class="text-4xl md:text-5xl font-black text-white mb-3">Upload Template Baru</h1>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto">Ikuti langkah-langkah di bawah untuk mengunggah template berkualitas tinggi dan mulai dapatkan penghasilan</p>
        </div>

        <!-- Progress Steps -->
        <div class="mb-16 animate-fade-in-delay">
            <div class="flex items-center justify-between px-4 py-8 bg-gradient-to-r from-gray-800/50 to-gray-900/50 rounded-2xl border border-gray-700/50 backdrop-blur-sm">
                <!-- Step 1 -->
                <div class="flex flex-col items-center flex-1">
                    <div class="flex items-center justify-center w-14 h-14 rounded-full bg-gradient-to-br from-red-600 to-red-700 text-white font-bold mb-3 shadow-lg shadow-red-600/30 transition-all duration-300" id="step-1">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-white" id="label-1">Informasi Dasar</span>
                </div>
                
                <!-- Divider 1 -->
                <div class="flex-1 h-1 mx-4 bg-gradient-to-r from-gray-700 to-gray-700 transition-all duration-500" id="line-1"></div>
                
                <!-- Step 2 -->
                <div class="flex flex-col items-center flex-1">
                    <div class="flex items-center justify-center w-14 h-14 rounded-full bg-gray-700 text-gray-400 font-bold mb-3 shadow-lg transition-all duration-300" id="step-2">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6l1.586-1.586a2 2 0 012.828 0L20 4m-6-2h.01M4 20h16a2 2 0 002-2V6a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-gray-400 transition-colors" id="label-2">Media & Preview</span>
                </div>
                
                <!-- Divider 2 -->
                <div class="flex-1 h-1 mx-4 bg-gray-700 transition-all duration-500" id="line-2"></div>
                
                <!-- Step 3 -->
                <div class="flex flex-col items-center flex-1">
                    <div class="flex items-center justify-center w-14 h-14 rounded-full bg-gray-700 text-gray-400 font-bold mb-3 shadow-lg transition-all duration-300" id="step-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-gray-400 transition-colors" id="label-3">Upload Files</span>
                </div>
            </div>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-8 animate-fade-in bg-red-900/20 border border-red-600/40 rounded-2xl p-6 backdrop-blur-sm">
                <div class="flex items-start">
                    <svg class="w-6 h-6 text-red-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    <div class="ml-4">
                        <h3 class="text-red-400 font-bold text-lg mb-3">Validasi Gagal</h3>
                        <ul class="text-red-300 space-y-2 text-sm">
                            @foreach ($errors->all() as $error)
                                <li class="flex items-center">
                                    <span class="inline-block w-1.5 h-1.5 bg-red-400 rounded-full mr-2"></span>
                                    {{ $error }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="upload-form">
            @csrf

            <!-- Step 1: Informasi Dasar -->
            <div id="section-1" class="space-y-6 animate-fade-in">
                <div class="bg-gradient-to-br from-gray-800/60 to-gray-900/60 rounded-2xl p-8 md:p-12 border border-gray-700/50 backdrop-blur-sm shadow-2xl">
                    <div class="flex items-center mb-8">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-gradient-to-br from-red-600 to-red-700 mr-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-white">Informasi Dasar</h2>
                    </div>
                
                    <!-- Nama Template -->
                    <div class="space-y-2 mb-6">
                        <label class="text-sm font-semibold text-gray-200 flex items-center">
                            <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-red-600/20 text-red-400 rounded mr-2 font-bold">*</span>
                            Nama Template
                        </label>
                        <input type="text" name="name" required value="{{ old('name') }}"
                            class="w-full bg-gray-900/50 border border-gray-600/50 focus:border-red-500 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-300 backdrop-blur-sm"
                            placeholder="Contoh: Modern E-commerce Dashboard">
                        <p class="text-xs text-gray-400">Nama template yang menarik dan deskriptif</p>
                        @error('name')
                            <p class="text-red-400 text-xs mt-1 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="space-y-2 mb-6">
                        <label class="text-sm font-semibold text-gray-200 flex items-center">
                            <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-red-600/20 text-red-400 rounded mr-2 font-bold">*</span>
                            Deskripsi Template
                        </label>
                        <textarea name="description" rows="5" required
                            class="w-full bg-gray-900/50 border border-gray-600/50 focus:border-red-500 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-300 backdrop-blur-sm resize-none"
                            placeholder="Jelaskan fitur utama, keunggulan, dan use case template...">{{ old('description') }}</textarea>
                        <div class="flex justify-between items-center">
                            <p class="text-xs text-gray-400">Minimal 200 karakter untuk deskripsi yang informatif</p>
                            <span id="char-count" class="text-xs text-gray-500">0/500</span>
                        </div>
                        @error('description')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori & Tipe Harga -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Kategori -->
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-200 flex items-center">
                                <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-red-600/20 text-red-400 rounded mr-2 font-bold">*</span>
                                Kategori
                            </label>
                            <select name="category" required
                                class="w-full bg-gray-900/50 border border-gray-600/50 focus:border-red-500 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-300 backdrop-blur-sm appearance-none"
                                style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 20 20%22 fill=%22%239CA3AF%22%3E%3Cpath fill-rule=%22evenodd%22 d=%22M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z%22 clip-rule=%22evenodd%22/%3E%3C/svg%3E'); background-position: right 0.75rem center; background-repeat: no-repeat; background-size: 1.5em 1.5em; padding-right: 2.5rem;">
                                <option value="">Pilih kategori...</option>
                                <option value="Business">💼 Business</option>
                                <option value="E-commerce">🛍️ E-commerce</option>
                                <option value="Portfolio">🎨 Portfolio</option>
                                <option value="Corporate">🏢 Corporate</option>
                                <option value="Real Estate">🏠 Real Estate</option>
                                <option value="Restaurant">🍽️ Restaurant</option>
                                <option value="Education">📚 Education</option>
                                <option value="Healthcare">⚕️ Healthcare</option>
                                <option value="SaaS">⚙️ SaaS</option>
                            </select>
                        </div>

                        <!-- Tipe Harga -->
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-200 flex items-center">
                                <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-red-600/20 text-red-400 rounded mr-2 font-bold">*</span>
                                Tipe Harga
                            </label>
                            <div class="grid grid-cols-2 gap-3">
                                <button type="button" onclick="setPrice('free')" id="btn-free"
                                    class="p-3 border-2 border-gray-600/50 rounded-lg text-center font-medium text-gray-300 hover:border-red-500 hover:bg-red-600/10 transition-all duration-300">
                                    <p class="font-semibold mb-1">Gratis</p>
                                    <p class="text-xs text-gray-400">Untuk semua</p>
                                </button>
                                <button type="button" onclick="setPrice('premium')" id="btn-premium"
                                    class="p-3 border-2 border-red-600/50 rounded-lg text-center font-medium text-red-400 bg-red-600/10 hover:border-red-500 transition-all duration-300">
                                    <p class="font-semibold mb-1">Premium</p>
                                    <p class="text-xs text-red-300">Tentukan harga</p>
                                </button>
                            </div>
                            <input type="hidden" name="price_type" id="price-type" value="premium">
                        </div>
                    </div>

                    <!-- Harga Premium -->
                    <div id="price-section" class="space-y-2 mb-6">
                        <label class="text-sm font-semibold text-gray-200 flex items-center">
                            <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-red-600/20 text-red-400 rounded mr-2 font-bold">*</span>
                            Harga (Rp)
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-semibold">Rp</span>
                            <input type="number" name="price" value="{{ old('price', 0) }}" 
                                class="w-full bg-gray-900/50 border border-gray-600/50 focus:border-red-500 rounded-lg pl-12 pr-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-300 backdrop-blur-sm"
                                placeholder="250000">
                        </div>
                        <p class="text-xs text-gray-400">💡 Komisi Platform 15% → Anda terima 85%</p>
                    </div>

                    <!-- Tags & Demo URL -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Tags -->
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-200">Tags (Opsional)</label>
                            <div class="flex items-center gap-2">
                                <input type="text" id="tag-input"
                                    class="flex-1 bg-gray-900/50 border border-gray-600/50 focus:border-red-500 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-300"
                                    placeholder="Contoh: responsive, modern">
                                <button type="button" onclick="addTag()" class="bg-gradient-to-br from-red-600 to-red-700 hover:from-red-500 hover:to-red-600 text-white px-4 py-3 rounded-lg transition-all duration-300 shadow-lg shadow-red-600/30">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/></path></svg>
                                </button>
                            </div>
                            <div id="tags-container" class="flex flex-wrap gap-2 mt-2"></div>
                            <input type="hidden" name="tags" id="tags-hidden">
                        </div>

                        <!-- Demo URL -->
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-200 flex items-center">
                                <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-red-600/20 text-red-400 rounded mr-2 font-bold">*</span>
                                Demo URL
                            </label>
                            <div class="relative">
                                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.658 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                </svg>
                                <input type="url" name="demo_url" value="{{ old('demo_url') }}"
                                    class="w-full bg-gray-900/50 border border-gray-600/50 focus:border-red-500 rounded-lg pl-12 pr-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-300"
                                    placeholder="https://demo.example.com">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 1 Buttons -->
                <div class="flex justify-end gap-3 pt-6 border-t border-gray-700/50">
                    <button type="button" onclick="nextStep(2)" class="group relative px-8 py-3 rounded-lg font-semibold text-white overflow-hidden transition-all duration-300">
                        <div class="absolute inset-0 bg-gradient-to-r from-red-600 to-red-700 transition-all duration-300 group-hover:shadow-lg group-hover:shadow-red-600/50"></div>
                        <div class="relative flex items-center justify-center">
                            <span>Lanjutkan</span>
                            <svg class="w-5 h-5 ml-2 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Step 2: Media & Preview -->
            <div id="section-2" class="space-y-6 hidden animate-fade-in">
                <div class="bg-gradient-to-br from-gray-800/60 to-gray-900/60 rounded-2xl p-8 md:p-12 border border-gray-700/50 backdrop-blur-sm shadow-2xl">
                    <div class="flex items-center mb-8">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-gradient-to-br from-red-600 to-red-700 mr-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6l1.586-1.586a2 2 0 012.828 0L20 4m-6-2h.01M4 20h16a2 2 0 002-2V6a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-white">Media & Preview</h2>
                    </div>

                    <!-- Product Image Thumbnail -->
                    <div class="space-y-3 mb-8">
                        <label class="text-sm font-semibold text-gray-200 flex items-center">
                            <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-red-600/20 text-red-400 rounded mr-2 font-bold">*</span>
                            Gambar Produk (Thumbnail)
                        </label>
                        <div class="group relative bg-gradient-to-br from-gray-900/50 to-gray-800/50 border-2 border-dashed border-gray-600/50 hover:border-red-500/50 rounded-xl p-8 text-center transition-all duration-300 cursor-pointer" id="image-zone">
                            <div class="absolute inset-0 bg-gradient-to-br from-red-600/0 to-red-600/0 group-hover:from-red-600/5 group-hover:to-red-600/0 rounded-xl transition-all duration-300"></div>
                            <div class="relative">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-500 group-hover:text-red-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6l1.586-1.586a2 2 0 012.828 0L20 4m-6-2h.01M4 20h16a2 2 0 002-2V6a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-gray-300 font-semibold mb-1">Drag & drop atau klik untuk upload</p>
                                <p class="text-sm text-gray-400 mb-4">PNG, JPG, WebP • Maksimal 5MB</p>
                                <input type="file" name="image" accept="image/*" class="hidden" id="product-image" required>
                                <button type="button" onclick="document.getElementById('product-image').click()" 
                                    class="inline-block bg-gradient-to-br from-red-600 to-red-700 hover:from-red-500 hover:to-red-600 text-white px-6 py-2 rounded-lg font-medium transition-all duration-300 shadow-lg shadow-red-600/30" id="image-btn">
                                    Pilih Gambar
                                </button>
                            </div>
                        </div>
                        <div id="image-preview" class="hidden mt-3">
                            <img id="image-preview-img" src="" alt="Preview" class="w-32 h-32 object-cover rounded-lg mx-auto">
                        </div>
                        <p id="image-name" class="text-sm text-green-500 hidden flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></path></svg>Gambar terpilih: <span id="image-file-name">0</span></p>
                        @error('image')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Screenshot Upload -->
                    <div class="space-y-3 mb-8">
                        <label class="text-sm font-semibold text-gray-200 flex items-center">
                            <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-red-600/20 text-red-400 rounded mr-2 font-bold">*</span>
                            Screenshot / Preview Images
                        </label>
                        <div class="group relative bg-gradient-to-br from-gray-900/50 to-gray-800/50 border-2 border-dashed border-gray-600/50 hover:border-red-500/50 rounded-xl p-8 md:p-12 text-center transition-all duration-300 cursor-pointer" id="screenshots-zone">
                            <div class="absolute inset-0 bg-gradient-to-br from-red-600/0 to-red-600/0 group-hover:from-red-600/5 group-hover:to-red-600/0 rounded-xl transition-all duration-300"></div>
                            <div class="relative">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-500 group-hover:text-red-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6l1.586-1.586a2 2 0 012.828 0L20 4m-6-2h.01M4 20h16a2 2 0 002-2V6a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-gray-300 font-semibold mb-1">Drag & drop atau klik untuk upload</p>
                                <p class="text-sm text-gray-400 mb-4">PNG, JPG, WebP • Maksimal 5MB per file • 3-10 gambar</p>
                                <input type="file" name="screenshots[]" multiple accept="image/*" class="hidden" id="screenshots" required>
                                <button type="button" onclick="document.getElementById('screenshots').click()" 
                                    class="inline-block bg-gradient-to-br from-red-600 to-red-700 hover:from-red-500 hover:to-red-600 text-white px-6 py-2 rounded-lg font-medium transition-all duration-300 shadow-lg shadow-red-600/30" id="screenshots-btn">
                                    Pilih Gambar
                                </button>
                            </div>
                        </div>
                        <p id="screenshots-count" class="text-sm text-green-500 hidden flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></path></svg>Gambar terpilih: <span id="screenshot-num">0</span>/10</p>
                        @error('screenshots')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Fitur Template -->
                    <div class="space-y-3 mb-8">
                        <label class="text-sm font-semibold text-gray-200">Fitur Template</label>
                        <div class="space-y-2" id="features-container">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">✓</span>
                                    <input type="text" name="features[]" placeholder="Contoh: Responsive Design"
                                        class="w-full bg-gray-900/50 border border-gray-600/50 focus:border-red-500 rounded-lg pl-10 pr-4 py-2 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-300">
                                </div>
                                <button type="button" onclick="addFeature()" class="bg-gradient-to-br from-red-600 to-red-700 hover:from-red-500 hover:to-red-600 text-white px-3 py-2 rounded-lg transition-all duration-300 shadow-lg shadow-red-600/30">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Video Preview -->
                    <div class="space-y-3">
                        <label class="text-sm font-semibold text-gray-200">Video Preview URL (Opsional)</label>
                        <div class="relative">
                            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <input type="url" name="video_url"
                                class="w-full bg-gray-900/50 border border-gray-600/50 focus:border-red-500 rounded-lg pl-12 pr-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-300"
                                placeholder="https://youtube.com/watch?v=...">
                        </div>
                        <p class="text-xs text-gray-400">Opsional: Link video demo dari YouTube</p>
                    </div>
                </div>

                <!-- Step 2 Buttons -->
                <div class="flex justify-between gap-3 pt-6 border-t border-gray-700/50">
                    <button type="button" onclick="prevStep(1)" class="group relative px-8 py-3 rounded-lg font-semibold text-white overflow-hidden transition-all duration-300">
                        <div class="absolute inset-0 bg-gray-700 group-hover:bg-gray-600 transition-all duration-300"></div>
                        <div class="relative flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                            </svg>
                            <span>Sebelumnya</span>
                        </div>
                    </button>
                    <button type="button" onclick="nextStep(3)" class="group relative px-8 py-3 rounded-lg font-semibold text-white overflow-hidden transition-all duration-300">
                        <div class="absolute inset-0 bg-gradient-to-r from-red-600 to-red-700 transition-all duration-300 group-hover:shadow-lg group-hover:shadow-red-600/50"></div>
                        <div class="relative flex items-center justify-center">
                            <span>Lanjutkan</span>
                            <svg class="w-5 h-5 ml-2 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Step 3: Upload Files -->
            <div id="section-3" class="space-y-6 hidden animate-fade-in">
                <div class="bg-gradient-to-br from-gray-800/60 to-gray-900/60 rounded-2xl p-8 md:p-12 border border-gray-700/50 backdrop-blur-sm shadow-2xl">
                    <div class="flex items-center mb-8">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-gradient-to-br from-red-600 to-red-700 mr-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-white">Upload Files</h2>
                    </div>

                    <!-- File Upload with Modern Design -->
                    <div class="space-y-4 mb-8">
                        <label class="text-sm font-semibold text-gray-200 flex items-center">
                            <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-red-600/20 text-red-400 rounded mr-2 font-bold">*</span>
                            File Template (ZIP/RAR)
                        </label>
                        
                        <!-- Upload Zone -->
                        <div class="group relative bg-gradient-to-br from-gray-900/50 to-gray-800/50 border-2 border-dashed border-gray-600/50 hover:border-red-500/50 active:border-red-600 rounded-2xl p-12 text-center transition-all duration-300 cursor-pointer" id="file-upload-zone">
                            <div class="absolute inset-0 bg-gradient-to-br from-red-600/0 to-red-600/0 group-hover:from-red-600/5 group-hover:to-red-600/0 rounded-2xl transition-all duration-300"></div>
                            <div class="relative">
                                <div class="inline-block p-4 bg-gradient-to-br from-red-600/20 to-red-500/10 rounded-full mb-4 group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-8 h-8 text-red-400 group-hover:text-red-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                                    </svg>
                                </div>
                                <p class="text-white font-bold text-lg mb-2">Drag file template di sini</p>
                                <p class="text-gray-400 text-sm mb-5">atau</p>
                                <input type="file" name="file_path" accept=".zip,.rar" class="hidden" id="template-file" required>
                                <button type="button" onclick="document.getElementById('template-file').click()" 
                                    class="inline-block bg-gradient-to-br from-red-600 to-red-700 hover:from-red-500 hover:to-red-600 text-white px-8 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg shadow-red-600/30 hover:scale-105 group-hover:shadow-red-600/50">
                                    <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Pilih File
                                </button>
                            </div>
                        </div>

                        <!-- File Info Box -->
                        <div id="file-info-box" class="hidden bg-gradient-to-br from-green-900/20 to-emerald-900/10 border border-green-500/30 rounded-xl p-4">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 p-2 bg-green-500/20 rounded-lg">
                                    <svg class="w-6 h-6 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-green-300 font-semibold text-sm mb-2">File Terpilih</h4>
                                    <p class="text-green-200 text-sm font-medium truncate" id="file-name-display">-</p>
                                    <div class="flex gap-4 mt-2 text-xs text-green-300">
                                        <span>📦 Ukuran: <span id="file-size-display">0</span></span>
                                        <span>✓ <span id="file-type-display">-</span></span>
                                    </div>
                                </div>
                                <button type="button" onclick="removeFile()" class="text-green-400 hover:text-green-300 transition-colors p-1">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- File Requirements -->
                        <div class="bg-blue-900/20 border border-blue-500/20 rounded-lg p-4">
                            <p class="text-blue-300 text-sm font-medium mb-3">📋 Persyaratan File:</p>
                            <ul class="space-y-2 text-blue-200 text-sm">
                                <li class="flex items-center"><span class="text-blue-400 mr-2">✓</span> Format: ZIP atau RAR</li>
                                <li class="flex items-center"><span class="text-blue-400 mr-2">✓</span> Ukuran maksimal: 100MB</li>
                                <li class="flex items-center"><span class="text-blue-400 mr-2">✓</span> File harus berisi template lengkap (HTML, CSS, JS, Assets)</li>
                                <li class="flex items-center"><span class="text-blue-400 mr-2">✓</span> Pastikan struktur folder rapi dan terorganisir</li>
                            </ul>
                        </div>

                        @error('file_path')
                            <div class="bg-red-900/20 border border-red-500/30 rounded-lg p-4">
                                <p class="text-red-400 text-sm flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            </div>
                        @enderror
                    </div>

                    <!-- Browser Support & Framework -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <!-- Browser Support -->
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-200">Browser Support</label>
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5a4 4 0 100-8 4 4 0 000 8z" />
                                </svg>
                                <input type="text" name="browser_support" placeholder="Chrome, Firefox, Safari, Edge"
                                    class="w-full bg-gray-900/50 border border-gray-600/50 focus:border-red-500 rounded-lg pl-12 pr-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-300">
                            </div>
                        </div>

                        <!-- Framework -->
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-200">Framework/Library</label>
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                </svg>
                                <input type="text" name="framework" placeholder="React, Vue, HTML/CSS, Next.js"
                                    class="w-full bg-gray-900/50 border border-gray-600/50 focus:border-red-500 rounded-lg pl-12 pr-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-300">
                            </div>
                        </div>
                    </div>

                    <!-- Dokumentasi -->
                    <div class="space-y-3 mb-8">
                        <label class="text-sm font-semibold text-gray-200 flex items-center">
                            <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-red-600/20 text-red-400 rounded mr-2 font-bold">*</span>
                            Dokumentasi
                        </label>
                        <textarea name="documentation" rows="5" required
                            class="w-full bg-gray-900/50 border border-gray-600/50 focus:border-red-500 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-300 resize-none"
                            placeholder="Jelaskan instruksi instalasi, cara penggunaan, customization, support, dll..."></textarea>
                        <p class="text-xs text-gray-400">Semakin detail dokumentasi Anda, semakin tinggi penjualan template</p>
                    </div>

                    <!-- Tipe Lisensi -->
                    <div class="space-y-3 mb-8">
                        <label class="text-sm font-semibold text-gray-200 flex items-center">
                            <span class="inline-flex items-center justify-center w-5 h-5 text-xs bg-red-600/20 text-red-400 rounded mr-2 font-bold">*</span>
                            Tipe Lisensi
                        </label>
                        <select name="license_type" required
                            class="w-full bg-gray-900/50 border border-gray-600/50 focus:border-red-500 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-300 appearance-none"
                            style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 20 20%22 fill=%22%239CA3AF%22%3E%3Cpath fill-rule=%22evenodd%22 d=%22M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z%22 clip-rule=%22evenodd%22/%3E%3C/svg%3E'); background-position: right 0.75rem center; background-repeat: no-repeat; background-size: 1.5em 1.5em; padding-right: 2.5rem;">
                            <option value="">Pilih tipe lisensi...</option>
                            <option value="single">🔒 Single Use - Untuk 1 proyek</option>
                            <option value="multiple">🔓 Multiple Use - Untuk unlimited proyek</option>
                            <option value="extended">👑 Extended License - Dengan dukungan khusus</option>
                        </select>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="bg-gradient-to-r from-red-600/10 to-red-600/5 border border-red-600/30 rounded-xl p-4 space-y-3">
                        <label class="flex items-start cursor-pointer group">
                            <input type="checkbox" name="agree_terms" required
                                class="w-5 h-5 mt-1 text-red-600 bg-gray-700 border-gray-600 rounded cursor-pointer accent-red-600">
                            <span class="ml-3 text-sm text-gray-200 group-hover:text-white transition-colors">
                                Saya menyatakan bahwa template ini adalah <strong>karya original</strong> saya dan tidak melanggar hak cipta pihak lain. Saya setuju dengan 
                                <a href="#" class="text-red-500 hover:text-red-400 underline">Terms & Conditions</a> 
                                dan 
                                <a href="#" class="text-red-500 hover:text-red-400 underline">Seller Agreement</a> 
                                GoLanding.
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Step 3 Buttons -->
                <div class="flex justify-between gap-3 pt-6 border-t border-gray-700/50">
                    <button type="button" onclick="prevStep(2)" class="group relative px-8 py-3 rounded-lg font-semibold text-white overflow-hidden transition-all duration-300">
                        <div class="absolute inset-0 bg-gray-700 group-hover:bg-gray-600 transition-all duration-300"></div>
                        <div class="relative flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                            </svg>
                            <span>Sebelumnya</span>
                        </div>
                    </button>
                    <button type="submit" class="group relative px-8 py-3 rounded-lg font-semibold text-white overflow-hidden transition-all duration-300">
                        <div class="absolute inset-0 bg-gradient-to-r from-emerald-600 to-emerald-700 transition-all duration-300 group-hover:shadow-lg group-hover:shadow-emerald-600/50"></div>
                        <div class="relative flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <span>Submit Template</span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Tips Upload -->
            <div class="bg-gradient-to-r from-blue-600/20 to-cyan-600/20 border border-blue-600/40 rounded-2xl p-6 md:p-8 backdrop-blur-sm mt-8">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 mt-1">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-blue-600/20 text-blue-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-blue-300 font-bold text-lg mb-3">💡 Tips Upload Template</h3>
                        <ul class="text-sm text-gray-300 space-y-2">
                            <li class="flex items-start">
                                <span class="text-blue-400 mr-2">✓</span>
                                <span>Upload gambar preview berkualitas tinggi untuk menarik lebih banyak pembeli</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-blue-400 mr-2">✓</span>
                                <span>Berikan deskripsi yang jelas dan lengkap tentang semua fitur template</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-blue-400 mr-2">✓</span>
                                <span>Pastikan file ZIP sudah termasuk dokumentasi lengkap dan source code</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-blue-400 mr-2">✓</span>
                                <span>Pastikan template telah diuji di berbagai browser sebelum di-upload</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Step Navigation
function nextStep(step) {
    document.querySelectorAll('[id^="section-"]').forEach(el => el.classList.add('hidden'));
    document.getElementById('section-' + step).classList.remove('hidden');
    updateProgress(step);
    window.scrollTo({top: 0, behavior: 'smooth'});
}

function prevStep(step) {
    nextStep(step);
}

function updateProgress(step) {
    for(let i = 1; i <= 3; i++) {
        const stepEl = document.getElementById('step-' + i);
        const labelEl = document.getElementById('label-' + i);
        const lineEl = document.getElementById('line-' + i);
        
        if(i < step) {
            stepEl.classList.remove('bg-gray-700', 'text-gray-400');
            stepEl.classList.add('bg-gradient-to-br', 'from-red-600', 'to-red-700', 'text-white');
            if(labelEl) {
                labelEl.classList.remove('text-gray-400');
                labelEl.classList.add('text-white');
            }
            if(lineEl) {
                lineEl.classList.remove('from-gray-700', 'to-gray-700');
                lineEl.classList.add('from-red-600', 'to-red-600');
            }
        } else if(i === step) {
            stepEl.classList.remove('bg-gray-700', 'text-gray-400');
            stepEl.classList.add('bg-gradient-to-br', 'from-red-600', 'to-red-700', 'text-white');
            if(labelEl) {
                labelEl.classList.remove('text-gray-400');
                labelEl.classList.add('text-white');
            }
        } else {
            stepEl.classList.remove('bg-gradient-to-br', 'from-red-600', 'to-red-700', 'text-white');
            stepEl.classList.add('bg-gray-700', 'text-gray-400');
            if(labelEl) {
                labelEl.classList.remove('text-white');
                labelEl.classList.add('text-gray-400');
            }
            if(lineEl) {
                lineEl.classList.remove('from-red-600', 'to-red-600');
                lineEl.classList.add('from-gray-700', 'to-gray-700');
            }
        }
    }
}

// Price Type
function setPrice(type) {
    const priceSection = document.getElementById('price-section');
    const btnFree = document.getElementById('btn-free');
    const btnPremium = document.getElementById('btn-premium');
    const priceInput = document.querySelector('input[name="price"]');
    
    if(type === 'free') {
        priceSection.classList.add('hidden');
        priceInput.value = 0;
        btnFree.classList.add('border-red-600/50', 'bg-red-600/10', 'text-red-400');
        btnFree.classList.remove('border-gray-600/50', 'text-gray-300');
        btnPremium.classList.remove('border-red-600/50', 'bg-red-600/10', 'text-red-400');
        btnPremium.classList.add('border-gray-600/50', 'text-gray-300');
    } else {
        priceSection.classList.remove('hidden');
        priceInput.value = '';
        btnPremium.classList.add('border-red-600/50', 'bg-red-600/10', 'text-red-400');
        btnPremium.classList.remove('border-gray-600/50', 'text-gray-300');
        btnFree.classList.remove('border-red-600/50', 'bg-red-600/10', 'text-red-400');
        btnFree.classList.add('border-gray-600/50', 'text-gray-300');
    }
    
    document.getElementById('price-type').value = type;
}

// Tags Management
let tags = [];

function addTag() {
    const input = document.getElementById('tag-input');
    const tag = input.value.trim();
    
    if(tag && !tags.includes(tag) && tags.length < 10) {
        tags.push(tag);
        updateTagsDisplay();
        input.value = '';
    }
}

function removeTag(tag) {
    tags = tags.filter(t => t !== tag);
    updateTagsDisplay();
}

function updateTagsDisplay() {
    const container = document.getElementById('tags-container');
    const hidden = document.getElementById('tags-hidden');
    
    container.innerHTML = tags.map(tag => `
        <span class="inline-flex items-center bg-gradient-to-r from-red-600/20 to-red-500/10 text-red-300 px-3 py-1.5 rounded-full text-sm border border-red-600/30 hover:border-red-500/50 transition-all duration-300">
            ${tag}
            <button type="button" onclick="removeTag('${tag}')" class="ml-2 text-red-400 hover:text-red-200 transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </button>
        </span>
    `).join('');
    
    hidden.value = JSON.stringify(tags);
}

// Add Feature
function addFeature() {
    const container = document.getElementById('features-container');
    const newFeature = document.createElement('div');
    newFeature.className = 'flex items-center gap-2';
    newFeature.innerHTML = `
        <div class="flex-1 relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">✓</span>
            <input type="text" name="features[]" placeholder="Fitur template baru"
                class="w-full bg-gray-900/50 border border-gray-600/50 focus:border-red-500 rounded-lg pl-10 pr-4 py-2 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-300">
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="bg-gradient-to-br from-red-600 to-red-700 hover:from-red-500 hover:to-red-600 text-white px-3 py-2 rounded-lg transition-all duration-300 shadow-lg shadow-red-600/30">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
        </button>
    `;
    container.appendChild(newFeature);
}

// Product Image Upload
const productImageInput = document.getElementById('product-image');
const imageZone = document.getElementById('image-zone');

imageZone?.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.querySelector('.border-dashed').classList.add('border-red-500', 'bg-red-600/10');
});

imageZone?.addEventListener('dragleave', function(e) {
    e.preventDefault();
    this.querySelector('.border-dashed').classList.remove('border-red-500', 'bg-red-600/10');
});

imageZone?.addEventListener('drop', function(e) {
    e.preventDefault();
    this.querySelector('.border-dashed').classList.remove('border-red-500', 'bg-red-600/10');
    const files = Array.from(e.dataTransfer.files);
    handleImageFiles(files);
});

imageZone?.addEventListener('click', function() {
    productImageInput.click();
});

productImageInput?.addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    handleImageFiles(files);
});

function handleImageFiles(files) {
    const imageFiles = files.filter(file => file.type.startsWith('image/'));
    
    if (imageFiles.length === 0) {
        alert('Pilih file gambar saja (PNG, JPG, WebP)');
        return;
    }
    
    const file = imageFiles[0];
    if (file.size > 5 * 1024 * 1024) {
        alert('Gambar terlalu besar! Maksimal 5MB');
        return;
    }
    
    const dt = new DataTransfer();
    dt.items.add(file);
    productImageInput.files = dt.files;
    
    const previewDiv = document.getElementById('image-preview');
    const previewImg = document.getElementById('image-preview-img');
    const imageName = document.getElementById('image-name');
    const imageFileName = document.getElementById('image-file-name');
    
    const reader = new FileReader();
    reader.onload = function(e) {
        previewImg.src = e.target.result;
        previewDiv.classList.remove('hidden');
    };
    reader.readAsDataURL(file);
    
    imageFileName.textContent = file.name;
    imageName.classList.remove('hidden');
}

// File Upload
const screenshotsInput = document.getElementById('screenshots');
const selectedFiles = [];

document.getElementById('screenshots-zone')?.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.querySelector('.border-dashed').classList.add('border-red-500', 'bg-red-600/10');
});

document.getElementById('screenshots-zone')?.addEventListener('dragleave', function(e) {
    e.preventDefault();
    this.querySelector('.border-dashed').classList.remove('border-red-500', 'bg-red-600/10');
});

document.getElementById('screenshots-zone')?.addEventListener('drop', function(e) {
    e.preventDefault();
    this.querySelector('.border-dashed').classList.remove('border-red-500', 'bg-red-600/10');
    const files = Array.from(e.dataTransfer.files);
    handleScreenshotFiles(files);
});

document.getElementById('screenshots-zone')?.addEventListener('click', function() {
    document.getElementById('screenshots').click();
});

screenshotsInput?.addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    handleScreenshotFiles(files);
});

function handleScreenshotFiles(files) {
    const imageFiles = files.filter(file => file.type.startsWith('image/'));
    
    if (imageFiles.length === 0) {
        alert('Pilih file gambar saja (PNG, JPG, WebP)');
        return;
    }
    
    if (selectedFiles.length + imageFiles.length > 10) {
        alert('Maksimal 10 gambar screenshot');
        return;
    }
    
    const oversizedFiles = imageFiles.filter(file => file.size > 5 * 1024 * 1024);
    if (oversizedFiles.length > 0) {
        alert('Setiap gambar maksimal 5MB');
        return;
    }
    
    selectedFiles.length = 0;
    selectedFiles.push(...imageFiles);
    updateScreenshotPreview();
    updateFileInput();
}

function updateScreenshotPreview() {
    const container = document.querySelector('#screenshots-zone');
    const existingPreview = container.querySelector('.screenshot-preview');
    const countEl = document.getElementById('screenshots-count');
    const countNum = document.getElementById('screenshot-num');
    
    if (existingPreview) {
        existingPreview.remove();
    }
    
    if (selectedFiles.length > 0) {
        countNum.textContent = selectedFiles.length;
        countEl.classList.remove('hidden');
        
        const previewDiv = document.createElement('div');
        previewDiv.className = 'screenshot-preview grid grid-cols-2 md:grid-cols-3 gap-4 mt-4';
        
        selectedFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgDiv = document.createElement('div');
                imgDiv.className = 'relative group';
                imgDiv.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-24 object-cover rounded-lg border border-gray-700 group-hover:border-red-500 transition-colors">
                    <button type="button" onclick="removeScreenshot(${index})"
                        class="absolute -top-2 -right-2 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm hover:bg-red-700 transition-colors shadow-lg">
                        ×
                    </button>
                    <p class="text-xs text-gray-400 mt-1 truncate">${file.name}</p>
                `;
                previewDiv.appendChild(imgDiv);
            };
            reader.readAsDataURL(file);
        });
        
        container.appendChild(previewDiv);
    } else {
        countEl.classList.add('hidden');
    }
}

function removeScreenshot(index) {
    selectedFiles.splice(index, 1);
    updateScreenshotPreview();
    updateFileInput();
}

function updateFileInput() {
    const dt = new DataTransfer();
    selectedFiles.forEach(file => dt.items.add(file));
    screenshotsInput.files = dt.files;
}

// Template File Upload
document.getElementById('template-file')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        updateFileInfo(file);
    } else {
        clearFileInfo();
    }
});

function updateFileInfo(file) {
    const fileInfoBox = document.getElementById('file-info-box');
    const fileNameDisplay = document.getElementById('file-name-display');
    const fileSizeDisplay = document.getElementById('file-size-display');
    const fileTypeDisplay = document.getElementById('file-type-display');
    const uploadZone = document.getElementById('file-upload-zone');
    const templateFileInput = document.getElementById('template-file');
    
    const fileName = file.name;
    const fileExtension = fileName.split('.').pop().toLowerCase();
    const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
    
    // Validate file type
    if (fileExtension !== 'zip' && fileExtension !== 'rar') {
        showError('❌ Format file harus ZIP atau RAR');
        templateFileInput.value = '';
        clearFileInfo();
        return;
    }
    
    // Validate file size
    if (sizeMB > 100) {
        showError('❌ File terlalu besar! Maksimal 100MB (File Anda: ' + sizeMB + 'MB)');
        templateFileInput.value = '';
        clearFileInfo();
        return;
    }
    
    // Display file info
    const fileType = fileExtension.toUpperCase() + ' Archive';
    const sizeDisplay = sizeMB > 1 ? sizeMB + ' MB' : (file.size / 1024).toFixed(2) + ' KB';
    
    fileNameDisplay.textContent = fileName;
    fileSizeDisplay.textContent = sizeDisplay;
    fileTypeDisplay.textContent = fileType;
    
    fileInfoBox.classList.remove('hidden');
    
    // Update upload zone styling
    uploadZone.classList.add('border-green-500/50');
    uploadZone.classList.remove('border-gray-600/50', 'hover:border-red-500/50');
}

function clearFileInfo() {
    const fileInfoBox = document.getElementById('file-info-box');
    const uploadZone = document.getElementById('file-upload-zone');
    
    fileInfoBox.classList.add('hidden');
    uploadZone.classList.remove('border-green-500/50');
    uploadZone.classList.add('border-gray-600/50', 'hover:border-red-500/50');
}

function removeFile() {
    document.getElementById('template-file').value = '';
    clearFileInfo();
}

function showError(message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'fixed top-4 right-4 bg-red-900/90 border border-red-500/50 rounded-lg p-4 text-red-200 text-sm z-50';
    errorDiv.textContent = message;
    document.body.appendChild(errorDiv);
    
    setTimeout(() => {
        errorDiv.style.opacity = '0';
        errorDiv.style.transition = 'opacity 0.3s ease-out';
        setTimeout(() => errorDiv.remove(), 300);
    }, 4000);
}

// Drag & drop events for file upload
document.getElementById('file-upload-zone')?.addEventListener('dragover', function(e) {
    e.preventDefault();
    e.stopPropagation();
    this.classList.add('border-red-500/70', 'bg-red-600/15');
    this.style.transform = 'scale(1.01)';
});

document.getElementById('file-upload-zone')?.addEventListener('dragleave', function(e) {
    e.preventDefault();
    this.classList.remove('border-red-500/70', 'bg-red-600/15');
    this.style.transform = 'scale(1)';
});

document.getElementById('file-upload-zone')?.addEventListener('drop', function(e) {
    e.preventDefault();
    e.stopPropagation();
    this.classList.remove('border-red-500/70', 'bg-red-600/15');
    this.style.transform = 'scale(1)';
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        const templateFile = document.getElementById('template-file');
        const dt = new DataTransfer();
        dt.items.add(files[0]);
        templateFile.files = dt.files;
        const event = new Event('change', { bubbles: true });
        templateFile.dispatchEvent(event);
    }
});

// Character Counter
const descriptionTextarea = document.querySelector('textarea[name="description"]');
if (descriptionTextarea) {
    descriptionTextarea.addEventListener('input', function() {
        const charCount = document.getElementById('char-count');
        const length = this.value.length;
        charCount.textContent = length + '/500';
        
        if (length < 200) {
            charCount.classList.remove('text-yellow-500', 'text-green-500');
            charCount.classList.add('text-gray-500');
        } else if (length < 400) {
            charCount.classList.remove('text-gray-500', 'text-green-500');
            charCount.classList.add('text-yellow-500');
        } else {
            charCount.classList.remove('text-gray-500', 'text-yellow-500');
            charCount.classList.add('text-green-500');
        }
    });
}

// Tag Input Enter Key
const tagInput = document.getElementById('tag-input');
if (tagInput) {
    tagInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            addTag();
        }
    });
}

// Animation on load
document.addEventListener('DOMContentLoaded', function() {
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fade-in-delay {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            animation: fade-in 0.6s ease-out;
        }
        
        .animate-fade-in-delay {
            animation: fade-in-delay 0.6s ease-out 0.2s both;
        }
    `;
    document.head.appendChild(style);
});
</script>
@endpush
@endsection