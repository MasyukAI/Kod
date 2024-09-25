<div>
    <!-- Snowfall Background Animation -->
    <section class="animated-background">
        <div id="stars1"></div>
        <div id="stars2"></div>
        <div id="stars3"></div>
    </section>
    <!-- End of Snowfall Background Animation -->

    <div class="flex-h-center min-h-full" id="background_div">
        <canvas id="bg-canvas" class="background-overlay"></canvas>

        <div class="page-full-wrap relative mt-5">
            <input type="hidden" value="creator-page" id="page-type" />
            <img
                class="m-auto max-w-28 sm:max-w-32 md:max-w-36"
                data-src="{{ asset('storage/images/logo.png') }}"
                src="{{ asset('storage/images/logo.png') }}"
                alt="Kod"
            />
            <h1 class="page-text-color page-text-font mb-10 mt-16 text-center text-2xl font-extrabold">
                <a href="{{ $kod->url }}" target="_blank">< {{ $kod->fullKod }} ></a>
            </h1>

            @foreach ($subs as $sub)
                <x-hub-link :sub="$sub" />
            @endforeach
        </div>
    </div>
</div>
