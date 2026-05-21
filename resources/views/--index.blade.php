@extends('layouts.main')

@section('content')
    <section class="hero text-center py-5 bg-light" style="margin-left: 10px;">
        <div class="container">
            <h1 class="display-3 fw-bold text-pink">🍦 Dolce Gelato</h1>
            <p class="lead mt-3">
                Helados artesanales hechos con ingredientes naturales.
            </p>

            <video class="d-block mx-auto rounded shadow mt-4" width="700" autoplay muted loop playsinline>
                <source src="{{ asset('video/eff0a8d5.mp4') }}" type="video/mp4">
            </video>
        </div>
    </section>

    @if (Route::has('login'))
        <div class="h-14.5 hidden lg:block"></div>
    @endif
@endsection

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
