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
                <div class="flex flex-wrap mx-auto">
            <!-- Productos -->
            <div class="relative px-6 pt-1 pb-20 lg:px-8 lg:pt-24 lg_pb28 mx-auto">
                <div class="grid max-w-lg gap-5 mx-auto lg:mx-w-none lg:grid-cols-4 md:grid-cols-3">
                    @foreach ($product_array as $product)
                        <div class="w-full p-0 hover:bg-pink-100 shadow-lg rounded-lg">
                            <a href="#"
                                class="flex flex-col overflow-hidden rounded-lg shadow-lg hover:text-pink-700">
                                <img class="hover:grow hover:shadow-lg" src="{{ asset('images/' . $product->image) }}">
                                <div class="flex items-center justify-between px-3 py-2">
                                    <p class="w-3/4 pl-2 text-xl font-bold">
                                        <a class="text-pink-800 hover:text-pink-600 tracking-tighter uppercase"
                                            href="{{ route('single_product', ['id' => $product->id]) }}">
                                            {{ $product->name }}
                                        </a>
                                    <p class="flex justify-end w-1/4"><svg
                                            class="w-6 h-6 text-gray-500 fill-current hover:text-pink-500"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <path
                                                d="M12,4.595c-1.104-1.006-2.512-1.558-3.996-1.558c-1.578,0-3.072,0.623-4.213,1.758c-2.353,2.363-2.352,6.059,0.002,8.412 l7.332,7.332c0.17,0.299,0.498,0.492,0.875,0.492c0.322,0,0.609-0.163,0.792-0.409l7.415-7.415 c2.354-2.354,2.354-6.049-0.002-8.416c-1.137-1.131-2.631-1.754-4.209-1.754C14.513,3.037,13.104,3.589,12,4.595z M18.791,6.205 c1.563,1.571,1.564,4.025,0.002,5.588L12,18.586l-6.793-6.793C3.645,10.23,3.646,7.776,5.205,6.209 c0.76-0.756,1.754-1.172,2.799-1.172s2.035,0.416,2.789,1.17l0.5,0.5c0.391,0.391,1.023,0.391,1.414,0l0.5-0.5 C14.719,4.698,17.281,4.702,18.791,6.205z" />
                                        </svg></p>
                                </div>
                                @if ($product->sale_price != null)
                                    <h4 class="pl-5 text-2xl font-bold leading-4 text-pink-400 hover:text-pink-600">
                                        {{ $product->sale_price }}&euro;<em class="pl-2 text-2xl font-medium text-pink-800"
                                            style="text-decoration:line-through; color: gray;">
                                            {{ $product->price }}&euro;</em></h4>
                                @else
                                    <h4 class="pl-5 text-2xl font-bold leading-4 text-pink-400 hover:text-pink-600">
                                        {{ $product->price }}&euro;<em class="pl-2 text-2xl font-medium text-pink-800"
                                            style="text-decoration:line-through; color: gray;"></em></h4>
                                @endif
                            </a>

                            <div>
                                <form method="POST" action="{{ route('add_to_cart') }}">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $product->id }}">
                                    <input type="hidden" name="name" value="{{ $product->name }}">
                                    <input type="hidden" name="price" value="{{ $product->price }}">
                                    <input type="hidden" name="sale_price" value="{{ $product->sale_price }}">

                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="image" value="{{ $product->image }}">
                                    <input type="submit" value="add to cart"
                                        class="relative text-base font-medium leading-3 text-white pt-2 pb-3 px-4 ml-4 mt-4 mb-2 bg-pink-500 rounded-full hover:bg-pink-800 hover:text-pink-200 shadow-lg">
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

@endsection
