<div class="container">
    <form wire:submit="execute">
        <input name="code" class="p-3 px-6 rounded-full" type="text"
               autocomplete="off"
               placeholder="enter your code"
               autofocus
               wire:model="code"
        />
    </form>
</div>
