@extends('layouts.main')

@section('content')

    <section class="py-8 bg-white">
        <div class="relative pt-12 mx-auto max-w-7xl">
            <div class="text-center">
                <div class="w-32 h-1 mx-auto mb-6 bg-pink-500"></div>
                <h2 class="text-3xl font-bold tracking-tight text-grey-900 sm:text-4xl">Helados deliciosos</h2>
                <p class="max-w-2xl mx-auto mt-3 text-xl text-grey-500 sm:mt-4">Proba os nosos deliciosos sabores</p>
            </div>
        </div>

        <div class="mx-auto my-10 gap-5">
            <div class="p-10 mx-auto bg-white rounded-lg shadow-lg sm:w-3/4">
                @if (Session::has('cart'))
                    @foreach (Session::get('cart') as $product)
                        <div class="flex items-center py-0.5 gap-5">
                            <div class="flex-none w-1/6">
                                <img src="{{ asset('images/' . $product['image']) }}" alt="{{ $product['name'] }}" class="w-50 p-5">
                            </div>
                            <div class="flex-auto w-3/6">
                                <p>{{ $product['name'] }}</p>
                            </div>
                            <div class="flex-auto w-1/6">
                                <p>{{ $product['quantity'] }}</p>
                            </div>
                            <div class="flex-auto w-1/6">
                                <p class="">{{ $product['price'] * $product['quantity'] }}</p>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

    </section>

@endsection
