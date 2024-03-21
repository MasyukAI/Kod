<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    <div>
        {!! eval($code()) !!}
    </div>
</x-dynamic-component>
