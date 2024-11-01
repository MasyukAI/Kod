@props([
    'sub' => $sub,
    'inputKod' => $inputKod,
    'theme' => $theme,
])

{{-- @php --}}
{{-- use App\Services\ActionTypeParser; --}}

{{-- dd($sub->action()); --}}

{{-- if ($getRecord()->preset_id) { --}}
{{-- $image = $getRecord()->preset->name; --}}
{{-- } else { --}}
{{-- $classWithNamespace = (new ActionTypeParser($getRecord()->action->type->action))(); --}}
{{-- $image = $classWithNamespace::logo($getRecord()); --}}
{{-- } --}}

{{-- $imagePath = 'storage/images/presets/' . strtolower($image) . '.svg'; --}}
{{-- @endphp --}}

<div class="page-item-wrap {{ $theme ? 'bg-white text-black' : 'bg-black text-white' }} relative rounded-lg">
    {{-- <div class="page-item absolute flex items-center justify-center"></div> --}}
    <a
        target="_blank"
        class="text-decoration-none z-10 flex min-h-[60px] items-center justify-center overflow-hidden rounded-lg py-2.5 font-inter text-base font-medium"
        href="{{ config('app.url') . '/' . $inputKod . '/' . $sub->sub }}"
        data-type="page_item"
    >
        @php
            $imagePath = 'storage/images/presets/' . strtolower($sub->logo) . '.svg';
        @endphp

        @if (file_exists(public_path($imagePath)))
            <img
                class="absolute left-[9px] block h-[43px] w-[43px] rounded-[8px] object-cover align-middle"
                data-src="{{ asset($imagePath) }}"
                src="{{ asset($imagePath) }}"
                alt="{{ strtolower($sub->name) }}"
            />
        @endif

        <span class="w-[70%] break-words text-center">
            <div>{{ $sub->name }}</div>
            <div>< {{ $inputKod . '/' . $sub->sub }} ></div>
        </span>
    </a>
</div>
