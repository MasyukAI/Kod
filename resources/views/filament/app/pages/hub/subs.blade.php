@php
    use App\Services\ActionTypeParser;

    if ($getRecord()->preset_id) {
        $image = $getRecord()->preset->sub;
    } else {
        $classWithNamespace = (new ActionTypeParser($getRecord()->action->type->action))();
        $image = $classWithNamespace::logo($getRecord());
    }

    $imagePath = 'images/presets/' . strtolower($image) . '.svg';
@endphp

<div class="mx-auto my-3 w-full max-w-3xl">
    <a
        target="_blank"
        class="z-10 flex min-h-[60px] items-center justify-start gap-4 rounded-lg bg-gray-100 px-4 py-2.5 font-inter text-base font-medium text-[#1F365C] transition"
        href="{{ config('app.url') . '/' . $getRecord()->fullKod }}"
    >
        <img
            class="h-10 w-10 flex-shrink-0 rounded-[8px] object-cover"
            src="{{ Storage::url($imagePath) }}"
            alt="{{ strtolower($getRecord()->sub) }} Logo"
            loading="lazy"
        />

        <span class="break-words min-w-0 flex-1 flex-shrink-0 whitespace-normal text-center">
            <div>{{ $getRecord()->name }}</div>
            <div><span class="text-gray-400 text-xs">< {{ $getRecord()->fullKod }} ></span></div>
        </span>
    </a>
</div>
