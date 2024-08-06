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

        <div class="page-full-wrap relative mt-48">
            <input type="hidden" value="creator-page" id="page-type" />
            <img
                class="m-auto max-w-28 sm:max-w-32 md:max-w-36"
                data-src="{{ asset('images/main-green-logo.png') }}"
                src="{{ asset('images/main-green-logo.png') }}"
                alt="KOD"
            />
            <h1 class="page-title page-text-color page-text-font text-4xl mt-16 text-center">< {{ $kod->name }} ></h1>

                <div class="page-item-wrap relative">
                    <div class="page-item flex-both-center absolute"></div>
                    <a
                        target="_blank"
                        class="page-item-each flex-both-center py-10"
                        href="[Link]"
                        data-id="261685"
                        data-type="page_item"
                    >
                        <img
                            class="link-each-image"
                            data-src="assets/images/instagram.png"
                            src="assets/images/instagram.png"
                            alt="Instagram @ [User]"
                        />
                        <span class="item-title text-center">Instagram < {{ $this->kod->kod . '/ig' }} ></span>
                    </a>
                </div>
                <div class="page-item-wrap relative">
                    <div class="page-item flex-both-center absolute"></div>
                    <a
                        target="_blank"
                        class="page-item-each flex-both-center py-10"
                        href="{{ config('app.url') . '/' . $this->kod->kod . '/fb' }}"
                        data-id="261685"
                        data-type="page_item"
                    >
                        <img
                            class="link-each-image"
                            data-src="assets/images/facebook.png"
                            src="assets/images/facebook.png"
                            alt="Facebook @ [User]"
                        />
                        <span class="item-title text-center">Facebook < {{ $this->kod->kod . '/fb' }} ></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
