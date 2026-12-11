<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_download_items_as_pdf(): void
    {
        Product::create(['nama_barang' => 'Gula Pasir', 'harga_barang' => 15000, 'stok' => 25, 'deskripsi' => 'bebas']);

        $response = $this->actingAs(User::factory()->create())->get(route('products.pdf'));

        $response->assertOk()->assertHeader('content-type', 'application/pdf');
        $response->assertDownload('tabel-item-'.now()->format('Y-m-d').'.pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_guest_cannot_download_items_as_pdf(): void
    {
        $this->get(route('products.pdf'))->assertRedirect(route('login'));
    }
}
