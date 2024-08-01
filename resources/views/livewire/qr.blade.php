<div class="grid grid-cols-[auto,1fr] gap-5">
    <div id="qr" class="justify-center">
        <img src="data:image/png;base64, {!! base64_encode($this->qr()) !!}" alt="qr" />
    </div>

    <div class="col-start-2">
        <form wire:submit="create">
            {{ $this->form }}
        </form>
    </div>
</div>
