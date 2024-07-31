<div>
    <div id="qr-code">
        {{ $this->qr() }}
    </div>

    <form wire:submit="create">
        {{ $this->form }}

        <button type="submit">Submit</button>
    </form>
</div>
