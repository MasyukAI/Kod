<button
    {{ $attributes->merge(['type' => 'submit', 'class' => 'flex w-full items-center px-3 py-1 text-left text-sm text-gray-700 no-underline transition duration-150 ease-in-out hover:bg-gradient-to-br hover:from-teal-400 hover:to-lime-400']) }}
>
    {{ $slot }}
</button> 