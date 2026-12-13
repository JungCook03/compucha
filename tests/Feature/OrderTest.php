<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_all_flavors(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Citrus Sunshine')
            ->assertSee('Passion Breeze')
            ->assertSee('Berry Dream');
    }

    public function test_valid_order_is_saved(): void
    {
        $this->post('/dat-hang', [
            'name' => 'Lan',
            'phone' => '0901 234 567',
            'flavor' => 'berry',
            'quantity' => 6,
            'note' => 'Giao buổi sáng',
        ])->assertRedirect(route('home').'#order')
          ->assertSessionHas('order_success');

        $this->assertDatabaseHas('orders', ['name' => 'Lan', 'flavor' => 'berry', 'quantity' => 6]);
    }

    public function test_invalid_order_is_rejected(): void
    {
        $this->post('/dat-hang', [
            'name' => '',
            'phone' => 'abc',
            'flavor' => 'mango',
            'quantity' => 0,
        ])->assertSessionHasErrors(['name', 'phone', 'flavor', 'quantity']);

        $this->assertSame(0, Order::count());
    }
}
