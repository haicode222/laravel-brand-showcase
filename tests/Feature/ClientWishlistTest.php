<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientWishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_wishlist_page_renders_local_storage_portal_and_script(): void
    {
        $response = $this->get(route('client.wishlist.index'));

        $response->assertOk()
            ->assertSee('Danh sách yêu thích')
            ->assertSee('LocalStorage')
            ->assertSee('assets/js/wishlist.js')
            ->assertSee('wishlist-grid')
            ->assertSee('[&:not(.hidden)]:grid', false)
            ->assertSee('grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4', false)
            ->assertSee('wishlist-empty');
    }
}
