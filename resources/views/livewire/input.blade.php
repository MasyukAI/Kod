<div class="container">
    <form wire:submit="execute">
        <input name="code" class="p-3 px-8 rounded-full" type="text"
               x-data="{ inputText: @entangle('code') }"
               autocomplete="off"
               placeholder="enter code"
               autofocus
               maxlength="7"
               x-model="inputText"
               @input="inputText = inputText.trim().toUpperCase();"
               wire:model="code"
        />
    </form>
</div>
