@extends('layouts.app')

@section('title', 'Thanh toán — SILENT ATELIER')

@section('custom_header')
    <header class="fixed top-0 w-full z-50 bg-[#fcf9f8]/80 backdrop-blur-xl">
        <div class="flex justify-between items-center px-4 sm:px-6 md:px-12 py-4 md:py-6 w-full max-w-screen-2xl mx-auto">
            <a class="text-xl md:text-2xl font-headline font-bold tracking-tighter text-primary" href="{{ route('home') }}">SILENT ATELIER</a>
            <div class="flex gap-8 items-center">
                <a class="opacity-70 hover:opacity-100 transition-all font-headline text-[11px] tracking-widest uppercase" href="{{ route('cart.index') }}">Close</a>
            </div>
        </div>
    </header>
@endsection

@section('content')
<main class="pt-24 md:pt-32 pb-20 md:pb-24 px-4 sm:px-6 md:px-12 max-w-screen-xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 md:gap-16">
        <div class="lg:col-span-7 space-y-10 md:space-y-12">
            <section>
                <h2 class="text-2xl md:text-3xl font-headline mb-8 tracking-tight">Shipping Information</h2>
                <form id="checkout-form" action="{{ route('checkout.store') }}" method="post" class="space-y-10">
                    @csrf
                    <div class="space-y-8">
                        <div class="relative">
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-on-surface-variant mb-2">Full Name</label>
                            <input
                                class="w-full border-b border-outline-variant bg-transparent py-3 focus:outline-none focus:border-primary transition-colors placeholder:text-surface-dim font-body uppercase tracking-wider text-sm"
                                placeholder="GIOVANNI ROSSI"
                                type="text"
                                name="name"
                                value="{{ old('name', $defaultName) }}"
                                required
                            />
                        </div>

                        <div class="relative">
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-on-surface-variant mb-2">Phone Number</label>
                            <input
                                class="w-full border-b border-outline-variant bg-transparent py-3 focus:outline-none focus:border-primary transition-colors placeholder:text-surface-dim font-body text-sm"
                                placeholder="+84 000 000 000"
                                type="tel"
                                name="phone"
                                value="{{ old('phone', $defaultPhone) }}"
                                required
                            />
                        </div>

                        <div class="relative">
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-on-surface-variant mb-2">Delivery Address</label>
                            <textarea
                                class="w-full border-b border-outline-variant bg-transparent py-3 focus:outline-none focus:border-primary transition-colors placeholder:text-surface-dim font-body uppercase tracking-wider text-sm resize-none"
                                placeholder="VIA MONTENAPOLEONE, 27, MILAN"
                                rows="1"
                                name="address"
                                required
                            >{{ old('address', $defaultAddress) }}</textarea>
                        </div>
                    </div>

                    <div class="pt-8">
                        <h3 class="text-sm tracking-[0.2em] uppercase text-on-surface-variant mb-6">Payment Method</h3>
                        <div class="flex items-center space-x-6 p-6 bg-surface-container-low border border-transparent">
                            <span class="material-symbols-outlined">payments</span>
                            <span class="text-xs tracking-widest uppercase">Cash on Delivery (COD)</span>
                            <div class="ml-auto w-4 h-4 rounded-full border border-primary flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-primary"></div>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-surface-container-low p-8 md:p-10 space-y-8 sticky top-24 md:top-32 border border-outline-variant/10">
                <h2 class="text-xl font-headline tracking-tight border-b border-outline-variant pb-6">Order Summary</h2>
                <div class="space-y-6">
                    @foreach($lines as $line)
                        @php($v = $line['variant'])
                        <div class="flex gap-4">
                            <div class="w-24 h-32 bg-surface-container-high flex-shrink-0 overflow-hidden">
                                <img class="w-full h-full object-cover" src="{{ $v->product->imageUrl() }}" alt="{{ $v->product->name }}"/>
                            </div>
                            <div class="flex flex-col justify-between py-1 min-w-0">
                                <div>
                                    <p class="text-[10px] tracking-widest uppercase opacity-60">{{ $v->product->category->name }}</p>
                                    <h4 class="text-sm font-headline tracking-wide uppercase truncate">{{ $v->product->name }}</h4>
                                    <p class="text-[10px] tracking-[0.15em] mt-1 uppercase opacity-70">
                                        {{ $v->color }} / {{ $v->size }} × {{ $line['quantity'] }}
                                    </p>
                                </div>
                                <p class="text-sm font-body">{{ number_format($line['subtotal'], 0, ',', '.') }} ₫</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-6 border-t border-outline-variant space-y-4">
                    <div class="flex justify-between text-[10px] tracking-[0.2em] uppercase">
                        <span>Subtotal</span>
                        <span>{{ number_format($total, 0, ',', '.') }} ₫</span>
                    </div>
                    <div class="flex justify-between text-[10px] tracking-[0.2em] uppercase">
                        <span>Shipping</span>
                        <span class="text-secondary">Complimentary</span>
                    </div>
                    <div class="flex justify-between text-lg font-headline pt-4">
                        <span>Total</span>
                        <span>{{ number_format($total, 0, ',', '.') }} ₫</span>
                    </div>
                </div>

                <button form="checkout-form" type="submit" class="w-full py-5 bg-[#C9A96E] text-white text-xs tracking-[0.3em] uppercase transition-all hover:bg-[#b8985d] active:scale-[0.98] duration-200">
                    Place Order
                </button>
                <p class="text-[9px] tracking-widest uppercase text-center text-on-surface-variant leading-relaxed px-4">
                    By placing this order, you agree to our Terms of Service and Privacy Policy.
                </p>
            </div>
        </div>
    </div>
</main>
@endsection
