<?php

namespace Tests\Feature;

use App\Models\ContactChannel;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Tests\TestCase;

class ContactChannelAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_channel_model_resolves_safe_links_and_blocks_javascript_xss(): void
    {
        $phone = ContactChannel::create([
            'uuid' => (string) Str::uuid(),
            'name' => 'Hotline',
            'type' => 'phone',
            'value' => '0901 234 567',
            'stt' => 1,
            'status' => true,
        ]);

        $zalo = ContactChannel::create([
            'uuid' => (string) Str::uuid(),
            'name' => 'Zalo',
            'type' => 'zalo',
            'value' => '0901 234 567',
            'stt' => 2,
            'status' => true,
        ]);

        $xss = ContactChannel::create([
            'uuid' => (string) Str::uuid(),
            'name' => 'Bad Link',
            'type' => 'link',
            'value' => 'javascript:alert(1)',
            'stt' => 3,
            'status' => true,
        ]);

        $this->assertSame('tel:0901234567', $phone->resolved_href);
        $this->assertSame('https://zalo.me/0901234567', $zalo->resolved_href);
        $this->assertSame('#', $xss->resolved_href);
        $this->assertFalse($phone->shouldOpenNewTab());
        $this->assertTrue($zalo->shouldOpenNewTab());
    }

    public function test_cart_service_clamps_negative_quantities(): void
    {
        session()->put('cart', [
            ['stt' => 1, 'id_product' => 10, 'qty' => 2, 'price' => 100000],
        ]);

        $request = Request::create('/update-cart', 'POST', ['qty' => [1 => -500]]);
        app(CartService::class)->updateCart($request);

        $cart = session()->get('cart');
        $this->assertSame(1, $cart[0]['qty']);
    }

    public function test_order_success_blocks_unauthenticated_idor(): void
    {
        $response = $this->get('/order-success/99999');
        $response->assertRedirect(route('web.home'));
    }

    public function test_disabled_admin_user_is_blocked_by_check_auth_middleware(): void
    {
        $user = User::create([
            'uuid' => (string) Str::uuid(),
            'fullname' => 'Disabled Staff',
            'username' => 'disabled_staff',
            'email' => 'disabled@example.com',
            'password' => bcrypt('password123'),
            'level' => 2,
            'status' => 0,
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/admin/contact-channel');
        $response->assertRedirect(route('getLogin'));
    }
}
