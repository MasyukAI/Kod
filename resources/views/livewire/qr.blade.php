<div class="grid grid-cols-[auto,1fr] gap-5">
    <div id="qr" class="justify-center">
        <img src="data:image/png;base64, {!! base64_encode($this->qr()) !!}" alt="qr" />
    </div>

    <div class="col-start-2">
        <form wire:submit="save">
            {{ $this->form }}
        </form>

        <div class="mt-10 flex">
            <button wire:click="save" class="rounded-md bg-blue-500 px-4 py-2 text-white">Save</button>
            <button wire:click="clear" class="ml-5 rounded-md bg-red-500 px-4 py-2 text-white">Clear</button>
        </div>
    </div>
</div>
