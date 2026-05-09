<?php

declare(strict_types=1);

use App\Livewire\Cart\CartButton;
use Joelwmale\Cart\CartCollection;
use Joelwmale\Cart\Facades\CartFacade as Cart;
use Livewire\Livewire;

it('refreshes cart totals when the cartUpdated event is dispatched', function (): void {
    Cart::shouldReceive('getContent')
        ->twice()
        ->andReturn(new CartCollection([1]), new CartCollection([1, 2, 3, 4]));

    Cart::shouldReceive('getTotal')
        ->twice()
        ->andReturn('9.99', '39.96');

    Livewire::test(CartButton::class)
        ->assertSet('itemCount', 1)
        ->assertSet('totalPrice', '9.99')
        ->dispatch('cartUpdated')
        ->assertSet('itemCount', 4)
        ->assertSet('totalPrice', '39.96');
});
