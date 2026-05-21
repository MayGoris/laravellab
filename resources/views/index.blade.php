@extends('layouts.main')

@section('content')
    <section class="container relative mx-auto -mt-14 carousel" style="max-width:1920px;">
        <div class="relative w-full overflow-hidden carousel-inner">
            <!--Slide 1-->
            <input class="carousel-open" type="radio" id="carousel-1" name="carousel" aria-hidden="true" hidden=""
                checked="checked">

            <div class="absolute opacity-0 carousel-item" style="height:70vh;">
                <div class="flex items-center w-full h-full pt-6 mx-auto bg-right bg-cover"
                    style="background-image: url('{{ asset('images/p1.jpg') }}');">
                    <div class="w-full">
                        <div class="px-6 mx-auto tracking-wide text-center text-white sm:w-1/2">
                            <h4 class="mb-2 text-lg font-semibold text-white uppercase">{{ __('messages.traditional_delicious') }}</h4>
                            <p class="mb-8 text-5xl font-extrabold text-white">{{ __('messages.stripy_zigzag') }}
                            </p>
                            <a href="#"
                                class="px-4 py-2 font-bold bg-pink-400 rounded-full shadow-lg text-gray-50 hover:text-pink-200 hover:bg-pink-600">{{ __('messages.read_more') }}</a>
                        </div>
                    </div>
                </div>
            </div>

            <label for="carousel-3"
                class="absolute inset-y-0 left-0 z-10 hidden w-8 h-8 my-auto ml-2 leading-tight text-center rounded-full cursor-pointer prev control-1 md:ml-8 hover:text-white bg-gray-50 hover:bg-pink-900">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6 m-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </label>
            <label for="carousel-2"
                class="absolute inset-y-0 right-0 z-10 hidden w-8 h-8 my-auto mr-2 leading-tight text-center rounded-full cursor-pointer next control-1 md:mr-8 hover:text-white bg-gray-50 hover:bg-pink-900">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6 m-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </label>

            <!--Slide 2-->
            <input class="carousel-open" type="radio" id="carousel-2" name="carousel" aria-hidden="true" hidden="">
            <div class="absolute bg-right bg-cover opacity-0 carousel-item" style="height:70vh;">
                <div class="flex w-full h-full pt-6 mx-auto bg-right bg-cover md:pt-0 md:items-center"
                    style="background-image: url('{{ asset('images/s1.jpg') }}');">
                    <div class="w-full">
                        <div class="px-6 mx-auto tracking-wide text-center text-white md:w-1/2">
                            <h4 class="mb-2 text-lg font-semibold text-white uppercase">{{ __('messages.traditional_delicious') }}</h4>
                            <p class="mb-8 text-5xl font-extrabold text-white">{{ __('messages.bamboo_clock') }}</p>
                            <a href="#"
                                class="px-4 py-2 font-bold bg-pink-400 rounded-full text-gray-50 hover:text-pink-200 hover:bg-pink-600">{{ __('messages.read_more') }}</a>
                        </div>
                    </div>
                </div>
            </div>

            <label for="carousel-1"
                class="absolute inset-y-0 left-0 z-10 hidden w-8 h-8 my-auto ml-2 leading-tight text-center rounded-full cursor-pointer prev control-2 md:ml-8 hover:text-white bg-gray-50 hover:bg-pink-900">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6 m-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </label>
            <label for="carousel-3"
                class="absolute inset-y-0 right-0 z-10 hidden w-8 h-8 my-auto mr-2 leading-tight text-center rounded-full cursor-pointer next control-2 md:mr-8 hover:text-white bg-gray-50 hover:bg-pink-900">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6 m-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </label>

            <!--Slide 3-->
            <input class="carousel-open" type="radio" id="carousel-3" name="carousel" aria-hidden="true" hidden="">
            <div class="absolute opacity-0 carousel-item" style="height:70vh;">
                <div class="flex w-full h-full pt-6 mx-auto bg-bottom bg-cover md:pt-0 md:items-center"
                    style="background-image: url('{{ asset('images/b1.jpg') }}'); background-position: top;">
                    <div class="w-full">
                        <div class="px-6 mx-auto tracking-wide text-center text-white md:w-1/2">
                            <h4 class="mb-2 text-lg font-semibold text-white uppercase">Traditional & Delicious</h4>
                            <p class="mb-8 text-5xl font-extrabold text-white">Brown and blue hardbound book</p>
                            <a href="#"
                                class="px-4 py-2 font-bold bg-pink-400 rounded-full text-gray-50 hover:text-sky-200 hover:bg-pink-600">Read
                                more</a>
                        </div>
                    </div>
                </div>
            </div>

            <label for="carousel-2"
                class="absolute inset-y-0 left-0 z-10 hidden w-8 h-8 my-auto ml-2 leading-tight text-center rounded-full cursor-pointer prev control-3 md:ml-8 hover:text-white bg-gray-50 hover:bg-pink-900">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6 m-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>

            </label>
            <label for="carousel-1"
                class="absolute inset-y-0 right-0 z-10 hidden w-8 h-8 my-auto mr-2 leading-tight text-center rounded-full cursor-pointer next control-3 md:mr-8 hover:text-white bg-gray-50 hover:bg-pink-900">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6 m-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </label>

            <!-- Add additional indicators for each slide-->
            <ol class="carousel-indicators">
                <li class="inline-block mr-3">
                    <label for="carousel-1"
                        class="block text-4xl text-gray-200 cursor-pointer carousel-bullet hover:text-pink-900">•</label>
                </li>
                <li class="inline-block mr-3">
                    <label for="carousel-2"
                        class="block text-4xl text-gray-200 cursor-pointer carousel-bullet hover:text-pink-900">•</label>
                </li>
                <li class="inline-block mr-3">
                    <label for="carousel-3"
                        class="block text-4xl text-gray-200 cursor-pointer carousel-bullet hover:text-pink-900">•</label>
                </li>
            </ol>

        </div>
    </section>



    <section class="bg-white my-28">
        <div class="max-w-screen-xl px-2 mx-auto lg:px-6">
            <div class="text-center">
                <div class="w-32 h-1 mx-auto mb-6 bg-pink-500"></div>
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Taditional Ice Cream</h2>
                <p class="max-w-2xl mx-auto text-xl text-gray-500 sm:my-6">
                    This is your life and it's ending one minute @ a time...</p>
            </div>
            <div class="grid grid-cols-1 gap-4 mt-12 sm:grid-cols-2 md:grid-cols-6">
                <div class="col-span-2 px-4 my-auto sm:col-span-1 md:col-span-2">

                    <h2 class="text-3xl font-bold text-gray-900">About Us</h2>
                    <h3 class="py-2 text-lg font-semibold text-gray-400">Lorem ipsum, dolor sit amet consectetur
                        adipisicing elit. Odit voluptates laborum nisi beatae. Illum fugiat accusamus...</h3>
                    <p class="mb-6">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Odit voluptates laborum
                        nisi beatae. Illum fugiat accusamus ipsum placeat autem veniam, ducimus error, dignissimos maxime
                        nulla eos sequi quibusdam inventore quis!</p>

                    <a href="#"
                        class="px-4 py-2 font-bold rounded-full shadow-lg bg-sky-400 text-gray-50 hover:text-sky-200 hover:bg-pink-400">Read
                        more</a>

                </div>
                <div class="col-span-2 sm:col-span-1 md:col-span-2">

                    <img src="{{ asset('images/ab3.jpg') }}" alt="imaxe" class="object-cover w-full h-full">

                </div>
                <div class="col-span-2 px-4 my-auto sm:col-span-1 md:col-span-2">
                    <h2 class="text-3xl font-bold text-gray-900">Our Products</h2>
                    <p class="py-2">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Odit voluptates laborum
                        nisi beatae. Illum fugiat accusamus ipsum placeat autem veniam, ducimus error, dignissimos maxime
                        nulla eos sequi quibusdam inventore quis!</p>
                    <ul class="flex flex-col mb-6 text-lg font-semibold text-gray-400">
                        <li class="inline-flex"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="green" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg> Odit voluptates laborum</li>
                        <li class="inline-flex"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="green" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg> Lorem ipsum, dolor</li>
                        <li class="inline-flex"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="green" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg> Illum fugiat accusamus</li>
                    </ul>
                    <a href="#"
                        class="px-4 py-2 font-bold bg-pink-400 rounded-full shadow-lg text-gray-50 hover:text-pink-200 hover:bg-sky-400">Read
                        more</a>
                </div>
            </div>
        </div>
    </section>


    <section class="sm:flex">
        <div class="w-full sm:w-1/2">
            <video autoplay muted loop playsinline poster="{{ asset('images/blg2.jpg') }}"
                class="object-cover w-full h-full">
                <source src="{{ asset('video/eff0a8d5.webm') }}" type="video/webm">
                <source src="{{ asset('video/eff0a8d5.mp4') }}" type="video/mp4">
            </video>
            {{-- <img src="{{ asset('images/blg2.jpg') }}" alt="imaxe" class="object-cover w-full h-full"> --}}
        </div>

        <div class="flex flex-col w-full bg-pink-400 sm:w-1/2 px-14">
            <div class="py-12">
                <div class="my-auto text-center">
                    <div
                        class="w-24 px-3 mx-auto text-4xl font-extrabold tracking-tighter rounded-full shadow-lg py-7 bg-yellow-50 text-sky-600">
                        9.5&euro;</div>
                    <h3 class="py-3 text-2xl font-bold tracking-tighter text-gray-50">Chocolate Ice Cream</h3>
                    <p class="mb-8 text-lg text-white">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Deserunt,
                        enim
                        fuga earum error, assumenda
                        dignissimos!</p>
                    <a
                        class="px-6 py-3 mx-auto mt-4 text-lg font-semibold text-white rounded-full shadow-lg bg-sky-400 hover:text-pink-200 hover:bg-pink-600">Buy
                        Now!</a>
                </div>
            </div>
        </div>
    </section>

    <main class="mt-0">
        <!-- cards -->
        <div class="relative px-6 pt-10 pb-20 bg-gray-50 lg:px-8 lg:pt-24 lg:pb-28">

            <div class="relative mx-auto max-w-7xl">
                <div class="text-left">
                    <div class="w-32 h-1 mb-3 bg-pink-500"></div>
                    <h2 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-4xl">Best Services We Provide<br>For
                        Our Clients
                    </h2>
                    <p class="max-w-2xl mt-3 text-xl text-gray-500 sm:mt-4">
                        This is your life and it's ending one minute @ a time...</p>
                </div>
                <div class="grid max-w-lg gap-5 mx-auto mt-12 lg:max-w-none lg:grid-cols-3">

                    <div class="flex flex-col overflow-hidden rounded-lg shadow-lg">
                        <div class="flex-shrink-0">
                            <img class="object-cover w-full h-48"
                                src="https://images.unsplash.com/photo-1496128858413-b36217c2ce36?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=1679&amp;q=80"
                                alt="">
                        </div>
                        <div class="flex flex-col justify-between flex-1 p-6 bg-white">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-indigo-600">
                                    <a href="#" class="hover:underline">Article</a>
                                </p>
                                <a href="#" class="block mt-2">
                                    <p class="text-xl font-semibold text-gray-900">Boost your conversion rate</p>
                                    <p class="mt-3 text-base text-gray-500">Lorem ipsum dolor sit amet consectetur
                                        adipisicing elit.
                                        Architecto accusantium praesentium eius, ut atque fuga culpa, similique sequi cum
                                        eos quis dolorum.</p>
                                </a>
                            </div>
                            <div class="flex items-center mt-6">
                                <div class="flex-shrink-0">
                                    <a href="#">
                                        <span class="sr-only">Roel Aufderehar</span>
                                        <img class="w-10 h-10 rounded-full"
                                            src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=facearea&amp;facepad=2&amp;w=256&amp;h=256&amp;q=80"
                                            alt="">
                                    </a>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">
                                        <a href="#" class="hover:underline">Roel Aufderehar</a>
                                    </p>
                                    <div class="flex space-x-1 text-sm text-gray-500">
                                        <time datetime="2020-03-16">Mar 16, 2020</time>
                                        <span aria-hidden="true">·</span>
                                        <span>6 min read</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col overflow-hidden rounded-lg shadow-lg">
                        <div class="flex-shrink-0">
                            <img class="object-cover w-full h-48"
                                src="https://images.unsplash.com/photo-1547586696-ea22b4d4235d?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=1679&amp;q=80"
                                alt="">
                        </div>
                        <div class="flex flex-col justify-between flex-1 p-6 bg-white">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-indigo-600">
                                    <a href="#" class="hover:underline">Video</a>
                                </p>
                                <a href="#" class="block mt-2">
                                    <p class="text-xl font-semibold text-gray-900">How to use search engine optimization to
                                        drive sales</p>
                                    <p class="mt-3 text-base text-gray-500">Lorem ipsum dolor sit amet consectetur
                                        adipisicing elit. Velit
                                        facilis asperiores porro quaerat doloribus, eveniet dolore. Adipisci tempora aut
                                        inventore optio animi.,
                                        tempore temporibus quo laudantium.</p>
                                </a>
                            </div>
                            <div class="flex items-center mt-6">
                                <div class="flex-shrink-0">
                                    <a href="#">
                                        <span class="sr-only">Brenna Goyette</span>
                                        <img class="w-10 h-10 rounded-full"
                                            src="https://images.unsplash.com/photo-1550525811-e5869dd03032?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=facearea&amp;facepad=2&amp;w=256&amp;h=256&amp;q=80"
                                            alt="">
                                    </a>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">
                                        <a href="#" class="hover:underline">Brenna Goyette</a>
                                    </p>
                                    <div class="flex space-x-1 text-sm text-gray-500">
                                        <time datetime="2020-03-10">Mar 10, 2020</time>
                                        <span aria-hidden="true">·</span>
                                        <span>4 min read</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col overflow-hidden rounded-lg shadow-lg">
                        <div class="flex-shrink-0">
                            <img class="object-cover w-full h-48"
                                src="https://images.unsplash.com/photo-1492724441997-5dc865305da7?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=1679&amp;q=80"
                                alt="">
                        </div>
                        <div class="flex flex-col justify-between flex-1 p-6 bg-white">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-indigo-600">
                                    <a href="#" class="hover:underline">Case Study</a>
                                </p>
                                <a href="#" class="block mt-2">
                                    <p class="text-xl font-semibold text-gray-900">Improve your customer experience</p>
                                    <p class="mt-3 text-base text-gray-500">Lorem ipsum dolor sit amet consectetur
                                        adipisicing elit. Sint
                                        harum rerum voluptatem quo recusandae magni placeat saepe molestiae, sed excepturi
                                        cumque corporis
                                        perferendis hic.</p>
                                </a>
                            </div>
                            <div class="flex items-center mt-6">
                                <div class="flex-shrink-0">
                                    <a href="#">
                                        <span class="sr-only">Daniela Metz</span>
                                        <img class="w-10 h-10 rounded-full"
                                            src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=facearea&amp;facepad=2&amp;w=256&amp;h=256&amp;q=80"
                                            alt="">
                                    </a>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">
                                        <a href="#" class="hover:underline">Daniela Metz</a>
                                    </p>
                                    <div class="flex space-x-1 text-sm text-gray-500">
                                        <time datetime="2020-02-12">Feb 12, 2020</time>
                                        <span aria-hidden="true">·</span>
                                        <span>11 min read</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- div class="grid gap-6 lg:grid-cols-2 lg:gap-8">
                                                                                                                            <a
                                                                                                                                href="https://laravel.com/docs"
                                                                                                                                id="docs-card"
                                                                                                                                class="flex flex-col items-start gap-6 overflow-hidden rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#FF2D20] md:row-span-3 lg:p-10 lg:pb-10 dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:text-white/70 dark:hover:ring-zinc-700 dark:focus-visible:ring-[#FF2D20]"
                                                                                                                            >
                                                                                                                                <div id="screenshot-container" class="relative flex items-stretch flex-1 w-full">
                                                                                                                                    <img
                                                                                                                                        src="https://laravel.com/assets/img/welcome/docs-light.svg"
                                                                                                                                        alt="Laravel documentation screenshot"
                                                                                                                                        class="aspect-video h-full w-full flex-1 rounded-[10px] object-top object-cover drop-shadow-[0px_4px_34px_rgba(0,0,0,0.06)] dark:hidden"
                                                                                                                                        onerror="
                        document.getElementById('screenshot-container').classList.add('!hidden');
                        document.getElementById('docs-card').classList.add('!row-span-1');
                        document.getElementById('docs-card-content').classList.add('!flex-row');
                        document.getElementById('background').classList.add('!hidden');
                    "
                                                                                                                                    />
                                                                                                                                    <img
                                                                                                                                        src="https://laravel.com/assets/img/welcome/docs-dark.svg"
                                                                                                                                        alt="Laravel documentation screenshot"
                                                                                                                                        class="hidden aspect-video h-full w-full flex-1 rounded-[10px] object-top object-cover drop-shadow-[0px_4px_34px_rgba(0,0,0,0.25)] dark:block"
                                                                                                                                    />
                                                                                                                                    <div
                                                                                                                                        class="absolute -bottom-16 -left-16 h-40 w-[calc(100%+8rem)] bg-gradient-to-b from-transparent via-white to-white dark:via-zinc-900 dark:to-zinc-900"
                                                                                                                                    ></div>
                                                                                                                                </div>

                                                                                                                                <div class="relative flex items-center gap-6 lg:items-end">
                                                                                                                                    <div id="docs-card-content" class="flex items-start gap-6 lg:flex-col">
                                                                                                                                        <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#FF2D20]/10 sm:size-16">
                                                                                                                                            <svg class="size-5 sm:size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path fill="#FF2D20" d="M23 4a1 1 0 0 0-1.447-.894L12.224 7.77a.5.5 0 0 1-.448 0L2.447 3.106A1 1 0 0 0 1 4v13.382a1.99 1.99 0 0 0 1.105 1.79l9.448 4.728c.14.065.293.1.447.1.154-.005.306-.04.447-.105l9.453-4.724a1.99 1.99 0 0 0 1.1-1.789V4ZM3 6.023a.25.25 0 0 1 .362-.223l7.5 3.75a.251.251 0 0 1 .138.223v11.2a.25.25 0 0 1-.362.224l-7.5-3.75a.25.25 0 0 1-.138-.22V6.023Zm18 11.2a.25.25 0 0 1-.138.224l-7.5 3.75a.249.249 0 0 1-.329-.099.249.249 0 0 1-.033-.12V9.772a.251.251 0 0 1 .138-.224l7.5-3.75a.25.25 0 0 1 .362.224v11.2Z"/><path fill="#FF2D20" d="m3.55 1.893 8 4.048a1.008 1.008 0 0 0 .9 0l8-4.048a1 1 0 0 0-.9-1.785l-7.322 3.706a.506.506 0 0 1-.452 0L4.454.108a1 1 0 0 0-.9 1.785H3.55Z"/></svg>
                                                                                                                                        </div>

                                                                                                                                        <div class="pt-3 sm:pt-5 lg:pt-0">
                                                                                                                                            <h2 class="text-xl font-semibold text-black dark:text-white">Documentation</h2>

                                                                                                                                            <p class="mt-4 text-sm/relaxed">
                                                                                                                                                Laravel has wonderful documentation covering every aspect of the framework. Whether you are a newcomer or have prior experience with Laravel, we recommend reading our documentation from beginning to end.
                                                                                                                                            </p>
                                                                                                                                        </div>
                                                                                                                                    </div>

                                                                                                                                    <svg class="size-6 shrink-0 stroke-[#FF2D20]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"/></svg>
                                                                                                                                </div>
                                                                                                                            </a>

                                                                                                                            <a
                                                                                                                                href="https://laracasts.com"
                                                                                                                                class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#FF2D20] lg:pb-10 dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:text-white/70 dark:hover:ring-zinc-700 dark:focus-visible:ring-[#FF2D20]"
                                                                                                                            >
                                                                                                                                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#FF2D20]/10 sm:size-16">
                                                                                                                                    <svg class="size-5 sm:size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><g fill="#FF2D20"><path d="M24 8.25a.5.5 0 0 0-.5-.5H.5a.5.5 0 0 0-.5.5v12a2.5 2.5 0 0 0 2.5 2.5h19a2.5 2.5 0 0 0 2.5-2.5v-12Zm-7.765 5.868a1.221 1.221 0 0 1 0 2.264l-6.626 2.776A1.153 1.153 0 0 1 8 18.123v-5.746a1.151 1.151 0 0 1 1.609-1.035l6.626 2.776ZM19.564 1.677a.25.25 0 0 0-.177-.427H15.6a.106.106 0 0 0-.072.03l-4.54 4.543a.25.25 0 0 0 .177.427h3.783c.027 0 .054-.01.073-.03l4.543-4.543ZM22.071 1.318a.047.047 0 0 0-.045.013l-4.492 4.492a.249.249 0 0 0 .038.385.25.25 0 0 0 .14.042h5.784a.5.5 0 0 0 .5-.5v-2a2.5 2.5 0 0 0-1.925-2.432ZM13.014 1.677a.25.25 0 0 0-.178-.427H9.101a.106.106 0 0 0-.073.03l-4.54 4.543a.25.25 0 0 0 .177.427H8.4a.106.106 0 0 0 .073-.03l4.54-4.543ZM6.513 1.677a.25.25 0 0 0-.177-.427H2.5A2.5 2.5 0 0 0 0 3.75v2a.5.5 0 0 0 .5.5h1.4a.106.106 0 0 0 .073-.03l4.54-4.543Z"/></g></svg>
                                                                                                                                </div>

                                                                                                                                <div class="pt-3 sm:pt-5">
                                                                                                                                    <h2 class="text-xl font-semibold text-black dark:text-white">Laracasts</h2>

                                                                                                                                    <p class="mt-4 text-sm/relaxed">
                                                                                                                                        Laracasts offers thousands of video tutorials on Laravel, PHP, and JavaScript development. Check them out, see for yourself, and massively level up your development skills in the process.
                                                                                                                                    </p>
                                                                                                                                </div>

                                                                                                                                <svg class="size-6 shrink-0 self-center stroke-[#FF2D20]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"/></svg>
                                                                                                                            </a>

                                                                                                                            <a
                                                                                                                                href="https://laravel-news.com"
                                                                                                                                class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#FF2D20] lg:pb-10 dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:text-white/70 dark:hover:ring-zinc-700 dark:focus-visible:ring-[#FF2D20]"
                                                                                                                            >
                                                                                                                                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#FF2D20]/10 sm:size-16">
                                                                                                                                    <svg class="size-5 sm:size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><g fill="#FF2D20"><path d="M8.75 4.5H5.5c-.69 0-1.25.56-1.25 1.25v4.75c0 .69.56 1.25 1.25 1.25h3.25c.69 0 1.25-.56 1.25-1.25V5.75c0-.69-.56-1.25-1.25-1.25Z"/><path d="M24 10a3 3 0 0 0-3-3h-2V2.5a2 2 0 0 0-2-2H2a2 2 0 0 0-2 2V20a3.5 3.5 0 0 0 3.5 3.5h17A3.5 3.5 0 0 0 24 20V10ZM3.5 21.5A1.5 1.5 0 0 1 2 20V3a.5.5 0 0 1 .5-.5h14a.5.5 0 0 1 .5.5v17c0 .295.037.588.11.874a.5.5 0 0 1-.484.625L3.5 21.5ZM22 20a1.5 1.5 0 1 1-3 0V9.5a.5.5 0 0 1 .5-.5H21a1 1 0 0 1 1 1v10Z"/><path d="M12.751 6.047h2a.75.75 0 0 1 .75.75v.5a.75.75 0 0 1-.75.75h-2A.75.75 0 0 1 12 7.3v-.5a.75.75 0 0 1 .751-.753ZM12.751 10.047h2a.75.75 0 0 1 .75.75v.5a.75.75 0 0 1-.75.75h-2A.75.75 0 0 1 12 11.3v-.5a.75.75 0 0 1 .751-.753ZM4.751 14.047h10a.75.75 0 0 1 .75.75v.5a.75.75 0 0 1-.75.75h-10A.75.75 0 0 1 4 15.3v-.5a.75.75 0 0 1 .751-.753ZM4.75 18.047h7.5a.75.75 0 0 1 .75.75v.5a.75.75 0 0 1-.75.75h-7.5A.75.75 0 0 1 4 19.3v-.5a.75.75 0 0 1 .75-.753Z"/></g></svg>
                                                                                                                                </div>

                                                                                                                                <div class="pt-3 sm:pt-5">
                                                                                                                                    <h2 class="text-xl font-semibold text-black dark:text-white">Laravel News</h2>

                                                                                                                                    <p class="mt-4 text-sm/relaxed">
                                                                                                                                        Laravel News is a community driven portal and newsletter aggregating all of the latest and most important news in the Laravel ecosystem, including new package releases and tutorials.
                                                                                                                                    </p>
                                                                                                                                </div>

                                                                                                                                <svg class="size-6 shrink-0 self-center stroke-[#FF2D20]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"/></svg>
                                                                                                                            </a>

                                                                                                                            <div class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#FF2D20] lg:pb-10 dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:text-white/70 dark:hover:ring-zinc-700 dark:focus-visible:ring-[#FF2D20]">
                                                                                                                                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#FF2D20]/10 sm:size-16">
                                                                                                                                    <svg class="size-5 sm:size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                                                                                        <g fill="#FF2D20">
                                                                                                                                            <path
                                                                                                                                                d="M16.597 12.635a.247.247 0 0 0-.08-.237 2.234 2.234 0 0 1-.769-1.68c.001-.195.03-.39.084-.578a.25.25 0 0 0-.09-.267 8.8 8.8 0 0 0-4.826-1.66.25.25 0 0 0-.268.181 2.5 2.5 0 0 1-2.4 1.824.045.045 0 0 0-.045.037 12.255 12.255 0 0 0-.093 3.86.251.251 0 0 0 .208.214c2.22.366 4.367 1.08 6.362 2.118a.252.252 0 0 0 .32-.079 10.09 10.09 0 0 0 1.597-3.733ZM13.616 17.968a.25.25 0 0 0-.063-.407A19.697 19.697 0 0 0 8.91 15.98a.25.25 0 0 0-.287.325c.151.455.334.898.548 1.328.437.827.981 1.594 1.619 2.28a.249.249 0 0 0 .32.044 29.13 29.13 0 0 0 2.506-1.99ZM6.303 14.105a.25.25 0 0 0 .265-.274 13.048 13.048 0 0 1 .205-4.045.062.062 0 0 0-.022-.07 2.5 2.5 0 0 1-.777-.982.25.25 0 0 0-.271-.149 11 11 0 0 0-5.6 2.815.255.255 0 0 0-.075.163c-.008.135-.02.27-.02.406.002.8.084 1.598.246 2.381a.25.25 0 0 0 .303.193 19.924 19.924 0 0 1 5.746-.438ZM9.228 20.914a.25.25 0 0 0 .1-.393 11.53 11.53 0 0 1-1.5-2.22 12.238 12.238 0 0 1-.91-2.465.248.248 0 0 0-.22-.187 18.876 18.876 0 0 0-5.69.33.249.249 0 0 0-.179.336c.838 2.142 2.272 4 4.132 5.353a.254.254 0 0 0 .15.048c1.41-.01 2.807-.282 4.117-.802ZM18.93 12.957l-.005-.008a.25.25 0 0 0-.268-.082 2.21 2.21 0 0 1-.41.081.25.25 0 0 0-.217.2c-.582 2.66-2.127 5.35-5.75 7.843a.248.248 0 0 0-.09.299.25.25 0 0 0 .065.091 28.703 28.703 0 0 0 2.662 2.12.246.246 0 0 0 .209.037c2.579-.701 4.85-2.242 6.456-4.378a.25.25 0 0 0 .048-.189 13.51 13.51 0 0 0-2.7-6.014ZM5.702 7.058a.254.254 0 0 0 .2-.165A2.488 2.488 0 0 1 7.98 5.245a.093.093 0 0 0 .078-.062 19.734 19.734 0 0 1 3.055-4.74.25.25 0 0 0-.21-.41 12.009 12.009 0 0 0-10.4 8.558.25.25 0 0 0 .373.281 12.912 12.912 0 0 1 4.826-1.814ZM10.773 22.052a.25.25 0 0 0-.28-.046c-.758.356-1.55.635-2.365.833a.25.25 0 0 0-.022.48c1.252.43 2.568.65 3.893.65.1 0 .2 0 .3-.008a.25.25 0 0 0 .147-.444c-.526-.424-1.1-.917-1.673-1.465ZM18.744 8.436a.249.249 0 0 0 .15.228 2.246 2.246 0 0 1 1.352 2.054c0 .337-.08.67-.23.972a.25.25 0 0 0 .042.28l.007.009a15.016 15.016 0 0 1 2.52 4.6.25.25 0 0 0 .37.132.25.25 0 0 0 .096-.114c.623-1.464.944-3.039.945-4.63a12.005 12.005 0 0 0-5.78-10.258.25.25 0 0 0-.373.274c.547 2.109.85 4.274.901 6.453ZM9.61 5.38a.25.25 0 0 0 .08.31c.34.24.616.561.8.935a.25.25 0 0 0 .3.127.631.631 0 0 1 .206-.034c2.054.078 4.036.772 5.69 1.991a.251.251 0 0 0 .267.024c.046-.024.093-.047.141-.067a.25.25 0 0 0 .151-.23A29.98 29.98 0 0 0 15.957.764a.25.25 0 0 0-.16-.164 11.924 11.924 0 0 0-2.21-.518.252.252 0 0 0-.215.076A22.456 22.456 0 0 0 9.61 5.38Z"
                                                                                                                                            />
                                                                                                                                        </g>
                                                                                                                                    </svg>
                                                                                                                                </div>

                                                                                                                                <div class="pt-3 sm:pt-5">
                                                                                                                                    <h2 class="text-xl font-semibold text-black dark:text-white">Vibrant Ecosystem</h2>

                                                                                                                                    <p class="mt-4 text-sm/relaxed">
                                                                                                                                        Laravel's robust library of first-party tools and libraries, such as <a href="https://forge.laravel.com" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white dark:focus-visible:ring-[#FF2D20]">Forge</a>, <a href="https://vapor.laravel.com" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Vapor</a>, <a href="https://nova.laravel.com" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Nova</a>, <a href="https://envoyer.io" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Envoyer</a>, and <a href="https://herd.laravel.com" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Herd</a> help you take your projects to the next level. Pair them with powerful open source libraries like <a href="https://laravel.com/docs/billing" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Cashier</a>, <a href="https://laravel.com/docs/dusk" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Dusk</a>, <a href="https://laravel.com/docs/broadcasting" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Echo</a>, <a href="https://laravel.com/docs/horizon" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Horizon</a>, <a href="https://laravel.com/docs/sanctum" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Sanctum</a>, <a href="https://laravel.com/docs/telescope" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Telescope</a>, and more.
                                                                                                                                    </p>
                                                                                                                                </div>
                                                                                                                            </div>
                                                                                                                        </div -->







    </main>

    <section class="my-12 bg-white">
        <div class="max-w-screen-xl mx-auto">
            <div class="text-left">
                <div class="w-32 h-1 mb-3 bg-pink-500"></div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-4xl">For Our
                    Clients
                </h2>
                <p class="max-w-2xl mt-3 text-xl text-gray-500 sm:mt-4">
                    This is your life and it's ending one minute @ a time...</p>
            </div>

            <div class="flex items-center justify-end w-full h-full px-0 py-1">
                <button aria-label="slide backward"
                    class="px-3 py-2 text-pink-500 rounded-full focus:outline-none hover:bg-pink-50" id="prev">
                    <svg class="dark:text-gray-900" width="8" height="14" viewBox="0 0 8 14" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 1L1 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </button>
                <button aria-label="slide forward"
                    class="px-3 py-2 text-pink-500 rounded-full focus:outline-none hover:bg-pink-50" id="next">
                    <svg class="dark:text-gray-900" width="8" height="14" viewBox="0 0 8 14" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 1L7 7L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
            <div class="flex items-center justify-center w-full h-full px-0 py-2 mt-3">
                <div class="relative flex items-center justify-center w-full">
                    <div class="w-full h-full mx-auto overflow-x-hidden overflow-y-hidden">
                        <div id="slider"
                            class="flex items-center justify-start h-full transition duration-700 ease-out lg:gap-8 md:gap-6 gap-14">

                            @foreach ($products as $product)
                                <div class="relative flex flex-shrink-0 w-full sm:w-auto">
                                    <img src="{{ asset('images/' . $product->image) }}" alt="ice cream"
                                        class="object-cover object-center w-full" />
                                    <div class="absolute w-full h-full p-6 bg-black/25">
                                        <h2 class="py-4 text-xl font-semibold leading-4 text-white">
                                            <a class="text-2xl tracking-tighter text-pink-100 uppercase hover:text-pink-600"
                                                href="{{ route('single_product', ['id' => $product->id]) }}">
                                                {{ $product->name }}
                                            </a>
                                        </h2>
                                        @if ($product->sale_price != null)
                                            <h4
                                                class="inline text-2xl font-bold leading-4 text-pink-400 hover:text-pink-600">
                                                {{ $product->sale_price }}&euro;</h4>
                                            <h4 class="inline text-2xl leading-4 text-slate-500"
                                                style="text-decoration:line-through;">{{ $product->price }}&euro;</h4>
                                        @else
                                            <h4
                                                class="inline text-2xl font-bold leading-4 text-pink-400 hover:text-pink-600">
                                                {{ $product->price }}&euro;
                                            </h4>
                                        @endif
                                        <div class="flex items-end h-5/6">
                                            {{--  <form method="POST" action="{{ route('add_to_cart') }}">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $product->id }}">
                                                <input type="hidden" name="name" value="{{ $product->name }}">
                                                <input type="hidden" name="price" value="{{ $product->price }}">
                                                <input type="hidden" name="sale_price"
                                                    value="{{ $product->sale_price }}">

                                                <input type="hidden" name="quantity" value="1">
                                                <input type="hidden" name="image" value="{{ $product->image }}">
                                                <input type="submit" value="add to cart"
                                                    class="px-4 pt-2 pb-3 text-xl font-medium leading-5 text-white bg-pink-500 rounded-full shadow-lg hover:bg-pink-800 hover:text-pink-200">
                                            </form>
                                            <h3
                                                class="px-3 py-2 text-xl font-medium leading-5 text-white bg-pink-500 rounded-full shadow-lg hover:bg-pink-800 hover:text-pink-200">
                                                Order Now</h3> --}}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            {{--
                    <div class="relative flex flex-shrink-0 w-full sm:w-auto">
                                <img src="{{ asset('images/ab2.jpg') }}" alt="ice cream"
                                    class="object-cover object-center w-full" />
                        <div class="absolute w-full h-full p-6 bg-gray-800 bg-opacity-30">
                                    <h2 class="text-base leading-4 text-white lg:text-xl lg:leading-5 dark:text-gray-900">
                                        Catalog 2</h2>
                            <div class="flex items-end h-full pb-6">
                                        <h3
                                            class="text-xl font-semibold leading-5 text-white lg:text-2xl lg:leading-6 dark:text-gray-900">
                                            Minimal Interior</h3>
                            </div>
                        </div>
                    </div>
                    <div class="relative flex flex-shrink-0 w-full sm:w-auto">
                                <img src="{{ asset('images/ab3.jpg') }}" alt="ice cream"
                                    class="object-cover object-center w-full" />
                        <div class="absolute w-full h-full p-6 bg-gray-800 bg-opacity-30">
                                    <h2 class="text-base leading-4 text-white lg:text-xl lg:leading-5 dark:text-gray-900">
                                        Catalog 3</h2>
                            <div class="flex items-end h-full pb-6">
                                        <h3
                                            class="text-xl font-semibold leading-5 text-white lg:text-2xl lg:leading-6 dark:text-gray-900">
                                            Minimal Interior</h3>
                            </div>
                        </div>
                    </div>
                    <div class="relative flex flex-shrink-0 w-full sm:w-auto">
                                <img src="{{ asset('images/ab4.jpg') }}" alt="ice cream"
                                    class="object-cover object-center w-full" />
                        <div class="absolute w-full h-full p-6 bg-gray-800 bg-opacity-30">
                                    <h2 class="text-base leading-4 text-white lg:text-xl lg:leading-5 dark:text-gray-900">
                                        Catalog 4</h2>
                            <div class="flex items-end h-full pb-6">
                                        <h3
                                            class="text-xl font-semibold leading-5 text-white lg:text-2xl lg:leading-6 dark:text-gray-900">
                                            Minimal Interior</h3>
                            </div>
                        </div>
                    </div>
                    <div class="relative flex flex-shrink-0 w-full sm:w-auto">
                                <img src="{{ asset('images/ab5.jpg') }}" alt="ice cream"
                                    class="object-cover object-center w-full" />
                        <div class="absolute w-full h-full p-6 bg-gray-800 bg-opacity-30">
                                    <h2 class="text-base leading-4 text-white lg:text-xl lg:leading-5 dark:text-gray-900">
                                        Catalog 5</h2>
                            <div class="flex items-end h-full pb-6">
                                        <h3
                                            class="text-xl font-semibold leading-5 text-white lg:text-2xl lg:leading-6 dark:text-gray-900">
                                            Minimal Interior</h3>
                            </div>
                        </div>
                    </div>
                    <div class="relative flex flex-shrink-0 w-full sm:w-auto">
                                <img src="{{ asset('images/ab6.jpg') }}" alt="ice cream"
                                    class="object-cover object-center w-full" />
                        <div class="absolute w-full h-full p-6 bg-gray-800 bg-opacity-30">
                                    <h2 class="text-base leading-4 text-white lg:text-xl lg:leading-5 dark:text-gray-900">
                                        Catalog 6</h2>
                            <div class="flex items-end h-full pb-6">
                                        <h3
                                            class="text-xl font-semibold leading-5 text-white lg:text-2xl lg:leading-6 dark:text-gray-900">
                                            Minimal Interior</h3>
                            </div>
                        </div>
                    </div>
                    <div class="relative flex flex-shrink-0 w-full sm:w-auto">
                                <img src="{{ asset('images/ab7.jpg') }}" alt="ice cream"
                                    class="object-cover object-center w-full" />
                        <div class="absolute w-full h-full p-6 bg-gray-800 bg-opacity-30">
                                    <h2 class="text-base leading-4 text-white lg:text-xl lg:leading-5 dark:text-gray-900">
                                        Catalog 7</h2>
                            <div class="flex items-end h-full pb-6">
                                        <h3
                                            class="text-xl font-semibold leading-5 text-white lg:text-2xl lg:leading-6 dark:text-gray-900">
                                            Minimal Interior</h3>
                            </div>
                        </div>
                    </div>
                    <div class="relative flex flex-shrink-0 w-full sm:w-auto">
                                <img src="{{ asset('images/ab8.jpg') }}" alt="ice cream"
                                    class="object-cover object-center w-full" />
                        <div class="absolute w-full h-full p-6 bg-gray-800 bg-opacity-30">
                                    <h2 class="text-base leading-4 text-white lg:text-xl lg:leading-5 dark:text-gray-900">
                                        Catalog 8</h2>
                            <div class="flex items-end h-full pb-6">
                                        <h3
                                            class="text-xl font-semibold leading-5 text-white lg:text-2xl lg:leading-6 dark:text-gray-900">
                                            Minimal Interior</h3>
                            </div>
                        </div>
                    </div>
                    <div class="relative flex flex-shrink-0 w-full sm:w-auto">
                                <img src="{{ asset('images/ab9.jpg') }}" alt="ice cream"
                                    class="object-cover object-center w-full" />
                        <div class="absolute w-full h-full p-6 bg-gray-800 bg-opacity-30">
                                    <h2 class="text-base leading-4 text-white lg:text-xl lg:leading-5 dark:text-gray-900">
                                        Catalog 9</h2>
                            <div class="flex items-end h-full pb-6">
                                        <h3
                                            class="text-xl font-semibold leading-5 text-white lg:text-2xl lg:leading-6 dark:text-gray-900">
                                            Minimal Interior</h3>
                            </div>
                        </div>
                    </div>
                            <div class="relative flex flex-shrink-0 w-full sm:w-auto">
                                <img src="{{ asset('images/ab10.jpg') }}" alt="ice cream"
                                    class="object-cover object-center w-full" />
                        <div class="absolute w-full h-full p-6 bg-gray-800 bg-opacity-30">
                                    <h2 class="text-base leading-4 text-white lg:text-xl lg:leading-5 dark:text-gray-900">
                                        Catalog 10</h2>
                            <div class="flex items-end h-full pb-6">
                                        <h3
                                            class="text-xl font-semibold leading-5 text-white lg:text-2xl lg:leading-6 dark:text-gray-900">
                                            Minimal Interior</h3>
                            </div>
                        </div>
                    </div>
                    <div class="relative flex flex-shrink-0 w-full sm:w-auto">
                                <img src="{{ asset('images/ab11.jpg') }}" alt="ice cream"
                                    class="object-cover object-center w-full" />
                        <div class="absolute w-full h-full p-6 bg-gray-800 bg-opacity-30">
                                    <h2 class="text-base leading-4 text-white lg:text-xl lg:leading-5 dark:text-gray-900">
                                        Catalog 11</h2>
                            <div class="flex items-end h-full pb-6">
                                        <h3
                                            class="text-xl font-semibold leading-5 text-white lg:text-2xl lg:leading-6 dark:text-gray-900">
                                            Minimal Interior</h3>
                            </div>
                        </div>
                    </div>
                    <div class="relative flex flex-shrink-0 w-full sm:w-auto">
                                <img src="{{ asset('images/ab12.jpg') }}" alt="ice cream"
                                    class="object-cover object-center w-full" />
                        <div class="absolute w-full h-full p-6 bg-gray-800 bg-opacity-30">
                                    <h2 class="text-base leading-4 text-white lg:text-xl lg:leading-5 dark:text-gray-900">
                                        Catalog 12</h2>
                            <div class="flex items-end h-full pb-6">
                                        <h3
                                            class="text-xl font-semibold leading-5 text-white lg:text-2xl lg:leading-6 dark:text-gray-900">
                                            Minimal Interior</h3>
                    </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>
    </section>
    <script>
        /** Slider configuration */
        const slideWidth = 309;
        const transitionDuration = 0.7; // in seconds
        const slider = document.getElementById("slider");
        const slides = document.querySelectorAll("#slider > div");
        const totalSlides = slides.length;
        const clonedSlides = [];

        // Clone slides and append them to the slider
        slides.forEach(slide => {
            const clone = slide.cloneNode(true);
            clonedSlides.push(clone);
            slider.appendChild(clone);
        });

        // Set the initial position of the slider to the middle to avoid initial jump
        const initialTransform = -(slideWidth * totalSlides / 2);
        slider.style.transform = `translateX(${initialTransform}px)`;

        /** Function to move the slider */
        function moveSlider(direction) {
            let defaultTransform = parseInt(slider.style.transform.replace("translateX(", "").replace("px)", "")) ||
                initialTransform;
            if (direction === "next") {
                defaultTransform -= slideWidth;
            } else if (direction === "prev") {
                defaultTransform += slideWidth;
            }
            // Check if reaching the end or beginning
            if (defaultTransform <= -(slideWidth * (totalSlides * 2 - 1))) {
                defaultTransform += slideWidth * totalSlides;
            } else if (defaultTransform >= 0) {
                defaultTransform -= slideWidth * totalSlides;
            }
            slider.style.transition = `transform ${transitionDuration}s ease-in-out`;
            slider.style.transform = `translateX(${defaultTransform}px)`;
        }

        /** Event listeners for buttons */
        next.addEventListener("click", () => moveSlider("next"));
        prev.addEventListener("click", () => moveSlider("prev"));
    </script>
@endsection
