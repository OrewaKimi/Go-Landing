<!-- resources/views/product-detail.blade.php -->
@extends('layouts.app')

@section('title', $product->name . ' - GoLanding')

@section('content')
<!-- Breadcrumb -->
<section class="py-6 border-b border-gray-800">
    <div class="container mx-auto px-4">
        <nav class="flex items-center space-x-2 text-sm" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="text-gray-400 hover:text-red-600 transition-colors duration-200">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="{{ route('products') }}" class="text-gray-400 hover:text-red-600 transition-colors duration-200">Products</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-white" aria-current="page">{{ $product->name }}</span>
        </nav>
    </div>
</section>

<section class="py-12 lg:py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <!-- Product Header -->
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 mb-20">
                <!-- Product Image Gallery -->
                <div class="space-y-6">
                    @php
                        $mainImageSrc = \App\Helpers\ImageHelper::getImageSrc($product->image);
                        $screenshotImages = is_array($product->screenshots) ? $product->screenshots : [$product->image];
                    @endphp
                    
                    <!-- Main Image -->
                    <div class="relative aspect-video bg-gray-900 rounded-2xl overflow-hidden border border-gray-800">
                        <img src="{{ $mainImageSrc }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover"
                            id="mainImage"
                            loading="lazy">
                    </div>
                    
                    <!-- Thumbnail Gallery -->
                    <div class="grid grid-cols-4 gap-4">
                        @forelse($screenshotImages as $index => $screenshot)
                        <button
                            type="button"
                            class="aspect-video bg-gray-800 rounded-lg overflow-hidden border-2 transition-all duration-200 {{ $index === 0 ? 'border-red-600' : 'border-transparent hover:border-gray-600' }}"
                            onclick="changeMainImage('{{ \App\Helpers\ImageHelper::getImageSrc($screenshot) }}')"
                            aria-label="View image {{ $index + 1 }}">
                            <img src="{{ \App\Helpers\ImageHelper::getImageSrc($screenshot) }}"
                                alt="Product view {{ $index + 1 }}"
                                class="w-full h-full object-cover"
                                loading="lazy">
                        </button>
                        @empty
                        @for($i = 0; $i < 4; $i++)
                        <button
                            type="button"
                            class="aspect-video bg-gray-800 rounded-lg overflow-hidden border-2 transition-all duration-200 {{ $i === 0 ? 'border-red-600' : 'border-transparent hover:border-gray-600' }}"
                            onclick="changeMainImage('{{ $mainImageSrc }}')"
                            aria-label="View image {{ $i + 1 }}">
                            <img src="{{ $mainImageSrc }}"
                                alt="Product view {{ $i + 1 }}"
                                class="w-full h-full object-cover"
                                loading="lazy">
                        </button>
                        @endfor
                        @endforelse
                    </div>
                    
                    <!-- Demo Button -->
                    @if($product->demo_url)
                    <a href="{{ $product->demo_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-center justify-center gap-3 w-full bg-gray-800 hover:bg-gray-700 text-white py-4 px-6 rounded-xl transition-colors duration-200 border border-gray-700">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="font-medium">Live Preview</span>
                    </a>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="space-y-8">
                    <!-- Badges -->
                    <div class="flex flex-wrap items-center gap-3">
                        @if($product->is_new)
                        <span class="inline-flex items-center gap-1.5 bg-red-600 text-white px-3 py-1 rounded-full text-xs font-medium">
                            New
                        </span>
                        @endif
                        @if($product->is_popular)
                        <span class="inline-flex items-center gap-1.5 bg-yellow-600 text-white px-3 py-1 rounded-full text-xs font-medium">
                            Popular
                        </span>
                        @endif
                        <span class="inline-flex items-center gap-1.5 bg-gray-800 text-gray-300 px-3 py-1 rounded-full text-xs font-medium border border-gray-700">
                            {{ $product->category }}
                        </span>
                    </div>

                    <!-- Title -->
                    <div>
                        <h1 class="text-3xl lg:text-4xl font-bold text-white leading-tight mb-2">{{ $product->name }}</h1>
                        <p class="text-gray-400 text-base">Professional template for modern websites</p>
                    </div>
                    
                    <!-- Price -->
                    <div class="bg-gray-900/50 rounded-xl p-6 border border-gray-800">
                        @if($product->hasDiscount())
                            <div class="flex items-center gap-4 mb-3">
                                <span class="text-gray-400 line-through text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <span class="text-red-600 font-bold text-2xl">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                                <span class="bg-green-600 text-white px-3 py-1 rounded-lg text-sm font-medium">
                                    {{ round((($product->price - $product->discount_price) / $product->price) * 100) }}% OFF
                                </span>
                            </div>
                        @else
                            <div class="text-red-600 font-bold text-3xl">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        @endif
                    </div>

                    <!-- Key Info -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <div>
                                <p class="text-gray-400 text-xs uppercase tracking-wide">Category</p>
                                <p class="text-white font-medium">{{ $product->category }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <p class="text-gray-400 text-xs uppercase tracking-wide">Updated</p>
                                <p class="text-white font-medium">{{ $product->updated_at->format('M j, Y') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-3">
                        @auth
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" id="addToCartForm">
                            @csrf
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-4 px-6 rounded-xl transition-colors duration-200 flex items-center justify-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span>Add to Cart</span>
                            </button>
                        </form>
                        @else
                        <a href="{{ route('login') }}" class="block w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-4 px-6 rounded-xl transition-colors duration-200 text-center">
                            <span class="flex items-center justify-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                                Login to Purchase
                            </span>
                        </a>
                        @endauth

                        <!-- Secondary Actions -->
                        <div class="flex gap-3">
                            <button type="button" class="flex-1 flex items-center justify-center gap-2 bg-gray-800 hover:bg-gray-700 text-white py-3 px-4 rounded-xl transition-colors duration-200 border border-gray-700" onclick="toggleWishlist()">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                                <span class="text-sm font-medium">Save</span>
                            </button>
                            <button type="button" class="flex-1 flex items-center justify-center gap-2 bg-gray-800 hover:bg-gray-700 text-white py-3 px-4 rounded-xl transition-colors duration-200 border border-gray-700" onclick="shareProduct()">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                </svg>
                                <span class="text-sm font-medium">Share</span>
                            </button>
                        </div>
                    </div>

                    <!-- Trust Indicators -->
                    <div class="flex items-center gap-6 pt-4 border-t border-gray-800">
                        <div class="flex items-center gap-2 text-sm text-gray-400">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Instant Download</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-400">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span>Lifetime Support</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs Section -->
            <div class="mb-20">
                <div class="border-b border-gray-800 mb-12">
                    <nav class="flex space-x-12 overflow-x-auto scrollbar-hide" role="tablist" aria-label="Product information">
                        <button type="button" class="tab-button active pb-4 text-white font-medium border-b-2 border-red-600 transition-colors duration-200 whitespace-nowrap focus:outline-none" data-tab="description" role="tab" aria-selected="true" aria-controls="description">
                            Description
                        </button>
                        <button type="button" class="tab-button pb-4 text-gray-400 hover:text-white font-medium border-b-2 border-transparent transition-colors duration-200 whitespace-nowrap focus:outline-none" data-tab="features" role="tab" aria-selected="false" aria-controls="features">
                            Features
                        </button>
                        <button type="button" class="tab-button pb-4 text-gray-400 hover:text-white font-medium border-b-2 border-transparent transition-colors duration-200 whitespace-nowrap focus:outline-none" data-tab="reviews" role="tab" aria-selected="false" aria-controls="reviews">
                            Reviews
                        </button>
                        <button type="button" class="tab-button pb-4 text-gray-400 hover:text-white font-medium border-b-2 border-transparent transition-colors duration-200 whitespace-nowrap focus:outline-none" data-tab="support" role="tab" aria-selected="false" aria-controls="support">
                            Support
                        </button>
                    </nav>
                </div>

                <!-- Tab Content -->
                <div class="tab-content" id="description" role="tabpanel" aria-labelledby="description-tab">
                    <div class="bg-gray-900/30 rounded-xl p-8 border border-gray-800">
                        <h2 class="text-2xl font-bold mb-6 text-white">Description</h2>
                        <div class="prose prose-invert max-w-none">
                            <p class="text-gray-300 leading-relaxed">{{ $product->description }}</p>
                        </div>
                    </div>
                </div>

                @php
                    $features = $product->features ?? [];
                    if (is_string($features)) {
                        $features = array_filter(array_map('trim', explode(',', $features)));
                    }
                @endphp

                <div class="tab-content hidden" id="features" role="tabpanel" aria-labelledby="features-tab">
                    <div class="bg-gray-900/30 rounded-xl p-8 border border-gray-800">
                        <h2 class="text-2xl font-bold mb-6 text-white">Features</h2>
                        @if(!empty($features))
                        <div class="grid md:grid-cols-2 gap-6">
                            @foreach($features as $feature)
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-red-600/10 flex items-center justify-center mt-0.5">
                                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-gray-300 leading-relaxed">{{ $feature }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-gray-400 text-center py-8">No features listed for this product.</p>
                        @endif
                    </div>
                </div>

                <div class="tab-content hidden" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                    <div class="bg-gray-900/30 rounded-xl p-8 border border-gray-800">
                        <h2 class="text-2xl font-bold mb-6 text-white">Reviews</h2>
                        <div class="text-center py-12">
                            <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            <h3 class="text-lg font-medium text-gray-300 mb-2">No Reviews Yet</h3>
                            <p class="text-gray-400">Be the first to review this product!</p>
                        </div>
                    </div>
                </div>

                <div class="tab-content hidden" id="support" role="tabpanel" aria-labelledby="support-tab">
                    <div class="bg-gray-900/30 rounded-xl p-8 border border-gray-800">
                        <h2 class="text-2xl font-bold mb-6 text-white">Support</h2>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="bg-gray-800/30 rounded-lg p-6 border border-gray-700">
                                <div class="w-10 h-10 rounded-lg bg-red-600/10 flex items-center justify-center mb-4">
                                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-white mb-2">Documentation</h3>
                                <p class="text-gray-400 mb-4 text-sm">Comprehensive guides and tutorials to help you get started.</p>
                                <a href="#" class="inline-flex items-center gap-2 text-red-600 hover:text-red-500 font-medium transition-colors duration-200 text-sm">
                                    View Docs
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>

                            <div class="bg-gray-800/30 rounded-lg p-6 border border-gray-700">
                                <div class="w-10 h-10 rounded-lg bg-red-600/10 flex items-center justify-center mb-4">
                                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-white mb-2">Email Support</h3>
                                <p class="text-gray-400 mb-4 text-sm">Contact us via email for detailed inquiries.</p>
                                <a href="mailto:support@golanding.com" class="inline-flex items-center gap-2 text-red-600 hover:text-red-500 font-medium transition-colors duration-200 text-sm">
                                    Send Email
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products Section -->
            <div class="mb-20">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-bold text-white">Related Products</h2>
                    <a href="{{ route('products') }}" class="inline-flex items-center gap-2 text-red-600 hover:text-red-500 font-medium transition-colors duration-200 text-sm">
                        View All
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
                <p class="text-gray-400 text-center py-8">More products coming soon...</p>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Tab switching functionality
    document.addEventListener('DOMContentLoaded', function() {
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const targetTab = button.getAttribute('data-tab');
                
                // Remove active state from all buttons
                tabButtons.forEach(btn => {
                    btn.classList.remove('active', 'text-white', 'border-red-600');
                    btn.classList.add('text-gray-400', 'border-transparent');
                    btn.setAttribute('aria-selected', 'false');
                });
                
                // Add active state to clicked button
                button.classList.add('active', 'text-white', 'border-red-600');
                button.classList.remove('text-gray-400', 'border-transparent');
                button.setAttribute('aria-selected', 'true');
                
                // Hide all tab contents
                tabContents.forEach(content => {
                    content.classList.add('hidden');
                });
                
                // Show target tab content
                const targetContent = document.getElementById(targetTab);
                if (targetContent) {
                    targetContent.classList.remove('hidden');
                }
            });
        });
    });

    // Change main image function
    function changeMainImage(imageSrc) {
        const mainImage = document.getElementById('mainImage');
        const thumbnails = document.querySelectorAll('.grid.grid-cols-4 button');
        
        // Update main image
        mainImage.src = imageSrc;
        
        // Update thumbnail active state
        thumbnails.forEach((thumb) => {
            const thumbImg = thumb.querySelector('img');
            if (thumbImg && thumbImg.src === imageSrc) {
                thumb.classList.add('border-red-600', 'ring-2', 'ring-red-600');
                thumb.classList.remove('border-transparent', 'hover:border-gray-600');
            } else {
                thumb.classList.remove('border-red-600', 'ring-2', 'ring-red-600');
                thumb.classList.add('border-transparent', 'hover:border-gray-600');
            }
        });
    }

    // Wishlist toggle function
    function toggleWishlist() {
        // Add your wishlist logic here
        alert('Wishlist functionality coming soon!');
    }

    // Share product function
    function shareProduct() {
        if (navigator.share) {
            navigator.share({
                title: document.title,
                url: window.location.href
            }).catch((error) => console.log('Error sharing:', error));
        } else {
            // Fallback: copy to clipboard
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('Link copied to clipboard!');
            });
        }
    }

    // Add smooth scroll behavior
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>
@endpush

@endsection