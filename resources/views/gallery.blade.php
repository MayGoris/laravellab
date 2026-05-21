@extends('layouts.main')

@section('content')

<div class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-black text-4xl font-bold text-center mb-8">Un montón de opciones para elegir</h1>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Large item -->
            <div class="md:col-span-2 md:row-span-2 relative overflow-hidden rounded-2xl shadow-lg group">
                <img src="{{ asset('images/blg1.jpg') }}" alt="Cucuruchos" class="w-full h-full object-cover">
                <div
                    class="absolute inset-0 bg-black bg-opacity-60 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <h3 class="text-2xl font-bold text-white">Muchos sabores</h3>
                        <p class="text-white">Descubre tu sabor favorito.</p>
                    </div>
                </div>
            </div>

            <!-- Two small items -->
            <div class="relative overflow-hidden rounded-2xl shadow-lg group">
                <img src="{{ asset('images/blg2.jpg') }}" alt="Paletas"  class="w-full h-48 object-cover">
                <div
                    class="absolute inset-0 bg-black bg-opacity-60 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <h4 class="text-xl font-bold text-white">Delicias heladas</h4>
                    </div>
                </div>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-lg group">
                <img src="{{ asset('images/blg3.jpg') }}" alt="Paleta" class="w-full h-48 object-cover">
                <div
                    class="absolute inset-0 bg-black bg-opacity-60 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <h4 class="text-xl font-bold text-white">Innovación</h4>
                    </div>
                </div>
            </div>

            <!-- Three medium items -->
            <div class="relative overflow-hidden rounded-2xl shadow-lg group">
                <img src="{{ asset('images/ab3.jpg') }}" alt="Paleta" class="w-full h-48 object-cover">
                <div
                    class="absolute inset-0 bg-black bg-opacity-60 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <h4 class="text-xl font-bold text-white">Ingredientes naturales</h4>
                    </div>
                </div>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-lg group">
                <img src="{{ asset('images/ab10.jpg') }}" alt="Copa de helado" class="w-full h-48 object-cover">
                <div
                    class="absolute inset-0 bg-black bg-opacity-60 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <h4 class="text-xl font-bold text-white">Elaboración artesanal</h4>
                    </div>
                </div>
            </div>

            <!-- bottom cards -->
            <div class="relative overflow-hidden rounded-2xl shadow-lg group">
                <img src="{{ asset('images/ab5.jpg') }}" alt="Bolas de helado" class="w-full h-48 object-cover">
                <div
                    class="absolute inset-0 bg-black bg-opacity-60 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <h4 class="text-xl font-bold text-white">¡Refrescante!</h4>
                    </div>
                </div>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-lg group">
                <img src="{{ asset('images/ab8.jpg') }}" alt="Copa de helado" class="w-full h-48 object-cover">
                <div
                    class="absolute inset-0 bg-black bg-opacity-60 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <h4 class="text-xl font-bold text-white">¡Delicioso!</h4>
                    </div>
                </div>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-lg group">
                <img src="{{ asset('images/ab4.jpg') }}" alt="Paleta" class="w-full h-48 object-cover">
                <div
                    class="absolute inset-0 bg-black bg-opacity-60 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <h4 class="text-xl font-bold text-white">¡Elige!</h4>
                    </div>
                </div>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-lg group">
                <img src="{{ asset('images/ab12.jpg') }}" alt="Copa de helado" class="w-full h-48 object-cover">
                <div
                    class="absolute inset-0 bg-black bg-opacity-60 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <h4 class="text-xl font-bold text-white">¡A tu gusto!</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
