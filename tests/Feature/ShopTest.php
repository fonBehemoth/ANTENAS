<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Http::fake();
    }

    private function item(array $opts = [], int $freq = 2400): array
    {
        return ['product' => 1, 'freq' => $freq, 'qty' => 2, 'opts' => $opts + ['connector' => 'SMA', 'cable' => '316D', 'pigtail' => '50', 'mount' => 'T']];
    }

    private function order(array $items): \Illuminate\Testing\TestResponse
    {
        return $this->postJson('/order', ['name' => 'Тест', 'phone' => '+380501234567', 'city' => 'Киев', 'delivery_point' => 'Отд. 1', 'items' => $items]);
    }

    public function test_home_page_shows_catalog_and_security_headers(): void
    {
        $this->get('/')->assertOk()->assertSee('Связь, которая держится')
            ->assertHeader('X-Frame-Options', 'DENY')->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_price_is_recalculated_on_server(): void
    {
        $this->order([$this->item() + ['price' => 1]])->assertOk()->assertJson(['number' => 'IL-00001']);
        // 1950 база + 120 RG316D + 60 пигтейл + 250 наклон = 2380 × 2
        $this->assertSame(4760, Order::first()->total);
    }

    public function test_incompatible_options_and_unknown_frequency_are_rejected(): void
    {
        $this->order([$this->item(['connector' => 'RPS'])])->assertUnprocessable();
        $this->order([$this->item([], 9999)])->assertUnprocessable();
        $this->assertSame(0, Order::count());
    }

    public function test_telegram_is_notified_when_configured(): void
    {
        config(['services.telegram.bot_token' => 'x', 'services.telegram.chat_id' => '1']);
        $this->order([$this->item()])->assertOk();
        Http::assertSent(fn ($r) => str_contains($r->url(), 'api.telegram.org') && str_contains($r['text'], 'IL-00001'));
    }

    public function test_orders_are_rate_limited(): void
    {
        foreach (range(1, 5) as $i) {
            $this->order([$this->item()])->assertOk();
        }
        $this->order([$this->item()])->assertStatus(429);
    }

    public function test_admin_requires_login_and_2fa_setup(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $user = User::create(['name' => 'A', 'email' => 'a@a.test', 'password' => 'long-password-123']);
        $this->actingAs($user)->get('/admin/orders')->assertRedirectContains('multi-factor-authentication');
    }
}
