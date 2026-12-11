<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(): Product
    {
        return Product::create(['nama_barang' => 'Gula Pasir', 'harga_barang' => 15000, 'stok' => 25, 'deskripsi' => 'bebas']);
    }

    public function test_sale_reduces_stock_and_appears_in_history(): void
    {
        $this->actingAs(User::factory()->create());
        $product = $this->makeProduct();

        $this->get(route('transactions.create'))->assertOk()->assertSee('Gula Pasir');
        $this->post(route('transactions.store'), ['product_id' => $product->id, 'qty' => 2])
            ->assertRedirect(route('history.index'));

        $this->assertSame(23, (int) $product->fresh()->stok);
        $this->assertDatabaseHas('transaction_details', ['product_id' => $product->id, 'qty' => 2, 'subtotal' => 30000]);

        $product->delete();

        $this->get(route('history.index'))
            ->assertOk()
            ->assertSee(Transaction::firstOrFail()->no_nota)
            ->assertSee('Gula Pasir')
            ->assertSee('Rp. 30.000');
    }

    public function test_sale_larger_than_stock_is_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $product = $this->makeProduct();

        $this->post(route('transactions.store'), ['product_id' => $product->id, 'qty' => 26])
            ->assertSessionHasErrors('qty');

        $this->assertSame(25, (int) $product->fresh()->stok);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_guest_cannot_open_history(): void
    {
        $this->get(route('history.index'))->assertRedirect(route('login'));
    }
}
