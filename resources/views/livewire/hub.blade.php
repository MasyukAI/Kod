<div>
    <!-- Snowfall Background Animation -->
    <section>
        <div id="stars1"></div>
        <div id="stars2"></div>
        <div id="stars3"></div>
    </section>
    <!-- End of Snowfall Background Animation -->

    <div class="mt-5 flex justify-center">
        <div class="relative z-10 h-10 w-11/12 md:w-2/5">
            <img
                class="m-auto max-w-28 sm:max-w-32 md:max-w-36"
                data-src="{{ asset('storage/images/logo.png') }}"
                src="{{ asset('storage/images/logo.png') }}"
                alt="Kod"
            />
            <h1 class="mb-5 mt-3 text-center text-2xl font-extrabold">
                <a href="{{ config('app.url') . '/' . $inputKod }}" target="_blank">< {{ $inputKod }} ></a>
            </h1>

            @foreach ($hubs as $sub)
                <x-hub-link :sub="$sub" :inputKod="$inputKod" />
            @endforeach
        </div>
    </div>
</div>
