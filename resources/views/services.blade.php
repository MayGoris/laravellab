@extends('layouts.main')

@section('content')
<!-- component -->
<div class="py-16 bg-purple-200">
    <div class="container m-auto px-6 text-gray-500 md:px-12 xl:px-0">
        <div class="mx-auto grid gap-6 md:w-3/4 lg:w-full lg:grid-cols-3">
            <div class="bg-pink-100 rounded-2xl shadow-xl px-8 py-12 sm:px-12 lg:px-8">
                <div class="mb-12 space-y-4">
                    <h3 class="text-2xl font-semibold text-purple-900">Eventos</h3>
                    <p class="mb-6">Servicio de helados para bodas, cumpleaños y fiestas.</p>
                    <a href="#" class="block font-medium text-purple-600">Saber más</a>
                </div>
                <img src="{{ asset('images/ab12.jpg') }}"  class="w-2/3 ml-auto -mb-12" alt="Eventos" loading="lazy" width="900" height="600">
            </div>
            <div class="bg-white rounded-2xl shadow-xl px-8 py-12 sm:px-12 lg:px-8">
                <div class="mb-12 space-y-4">
                    <h3 class="text-2xl font-semibold text-purple-900">Entrega a domicilio</h3>
                    <p class="mb-6">Entrega rápida de tus sabores favoritos a domicilio.</p>
                    <a href="#" class="block font-medium text-purple-600">Saber más</a>
                </div>
                <img src="{{ asset('images/ab9.jpg') }}" class="w-2/3 ml-auto" alt="Entrega" loading="lazy" width="900" height="600">
            </div>
            <div class="bg-white rounded-2xl shadow-xl px-8 py-12 sm:px-12 lg:px-8">
                <div class="mb-12 space-y-4">
                    <h3 class="text-2xl font-semibold text-purple-900">Helados personalizados</h3>
                    <p class="mb-6">Creamos sabores especiales para tu negocio o evento.</p>
                    <a href="#" class="block font-medium text-purple-600">Saber más</a>
                </div>
                <img src="{{ asset('images/ab3.jpg') }}" class="w-2/3 ml-auto " alt="Personalizados" loading="lazy" width="900" height="600">
            </div>
        </div>
    </div>
</div>

@endsection
