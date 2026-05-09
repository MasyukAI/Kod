@php use App\Services\ActionTypeParser; @endphp
@props ([
    'sub' => $sub,
    'inputKod' => $inputKod
])

<div class="page-item-wrap bg-linear-to-r from-green-400 via-green-500 to-green-600 rounded-2xl shadow-lg">
    <a
        target="_blank"
        class="text-decoration-none z-10 flex min-h-[60px] items-center justify-center rounded-lg py-2.5 font-inter"
        href="{{ config('app.url') . '/' . $sub->sub }}"
        data-type="page_item"
    >
        @php
            if ($sub->preset) {
                $imagePath = 'ui/presets/' . strtolower($sub->preset->sub) . '.svg';
            } else {
                $classWithNamespace = new ActionTypeParser($sub->action->type->action)();
                $imagePath = 'ui/presets/' . strtolower($classWithNamespace::logo($sub)) . '.svg';
            }
        @endphp

        <img
            class="absolute left-[18px] block h-[43px] w-[43px] rounded-[8px] object-cover align-middle"
            src="{{ Storage::url($imagePath) }}"
            alt="{{ strtolower($sub->name) }}"
        />

        <span class="w-[70%] break-words text-center text-white">
            <div class="font-bold text-lg">{{ $sub->name }}</div>
            <div class="text-gray-200 text-xs font-light sub-kod">< {{ $inputKod . ' / ' . $sub->kod }} ></div>
        </span>
    </a>
</div>
