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
        return ['product' => \App\Models\Product::where('slug', 'yagi-10-latun')->value('id'), 'freq' => $freq, 'qty' => 2, 'opts' => $opts + ['connector' => 'SMA', 'cable' => '316', 'pigtail' => '50', 'mount' => 'T']];
    }

    private function order(array $items): \Illuminate\Testing\TestResponse
    {
        return $this->postJson('/order', ['name' => 'Тест', 'phone' => '+380501234567', 'city' => 'Киев', 'delivery_point' => 'Отд. 1', 'items' => $items]);
    }

    public function test_home_page_shows_catalog_and_security_headers(): void
    {
        $this->get('/')->assertOk()->assertSee('Зв’язок, що тримається')
            ->assertHeader('X-Frame-Options', 'DENY')->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_any_frequency_within_bounds_for_made_to_order_antenna(): void
    {
        $id = \App\Models\Product::where('slug', 'shtyrova')->value('id');
        $this->order([['product' => $id, 'freq' => 1240] + array_slice($this->item(), 2)])->assertOk();
        $this->order([['product' => $id, 'freq' => 2400] + array_slice($this->item(), 2)])->assertStatus(422);
        $this->get('/antenny?freq=1240')->assertOk()->assertSee('Штирьова всеспрямована');
    }

    public function test_price_is_recalculated_on_server(): void
    {
        $this->order([$this->item() + ['price' => 1]])->assertOk()->assertJson(['number' => 'IL-00001']);
        // 2150 база + 60 пигтейл + 250 наклон = 2460 × 2
        $this->assertSame(4920, Order::first()->total);
    }

    public function test_incompatible_options_and_unknown_frequency_are_rejected(): void
    {
        $this->order([$this->item(['cable' => '316D'])])->assertUnprocessable();
        $dipole = \App\Models\Product::where('slug', 'shtyrova')->value('id');
        $this->order([['product' => $dipole, 'freq' => 1240, 'qty' => 1, 'opts' => ['connector' => 'SMA', 'cable' => '316']]])->assertOk();
        Order::query()->delete();
        $this->order([$this->item([], 9999)])->assertUnprocessable();
        $this->assertSame(0, Order::count());
    }

    public function test_custom_antenna_request_is_saved_and_sent_to_telegram(): void
    {
        config(['services.telegram.bot_token' => 'x', 'services.telegram.chat_id' => '1']);
        $this->get('/kastomni-anteny')->assertOk()->assertSee('Надіслати заявку');
        $this->postJson('/kastomni-anteny', ['name' => 'Ігор', 'phone' => '+380501112233', 'frequency' => '1240', 'task' => '<b>Потрібна</b> антена на 1240 МГц, 2 шт.'])->assertOk();
        $this->assertSame('Потрібна антена на 1240 МГц, 2 шт.', \App\Models\CustomRequest::first()->task);
        Http::assertSent(fn ($r) => str_contains($r['text'], 'кастомну антену') && str_contains($r['text'], '1240'));
        $this->postJson('/kastomni-anteny', ['name' => 'x', 'phone' => '1', 'task' => 'коротко'])->assertUnprocessable();
    }

    public function test_foreign_regions_are_prepared_but_closed(): void
    {
        // Зараз: лише Україна.
        $this->postJson('/order', ['name' => 'J', 'phone' => '+48501112233', 'city' => 'Warszawa', 'delivery_point' => 'x', 'country' => 'PL', 'items' => [$this->item()]])->assertUnprocessable();
        $this->assertSame('UAH', Order::query()->firstOrNew()->currency ?? 'UAH');

        // Після відкриття ЄС: ціна в EUR із полів товару, товар без EUR-ціни не продається.
        config(['shop.enabled_regions' => ['UA', 'EU']]);
        \App\Models\Product::where('slug', 'yagi-10-latun')->update(['prices' => ['EUR' => 70]]);
        $this->postJson('/order', ['name' => 'J', 'phone' => '+48501112233', 'city' => 'Warszawa', 'delivery_point' => 'x', 'country' => 'PL', 'items' => [$this->item()]])->assertOk();
        $o = Order::latest('id')->first();
        $this->assertSame(['EUR', 'PL', 140, 'manual'], [$o->currency, $o->country, $o->total, $o->payment_provider]);
        $id = \App\Models\Product::where('slug', 'shtyrova')->value('id');
        $this->postJson('/order', ['name' => 'J', 'phone' => '+48501112233', 'city' => 'W', 'delivery_point' => 'x', 'country' => 'PL', 'items' => [['product' => $id, 'freq' => 1000, 'qty' => 1, 'opts' => ['connector' => 'SMA', 'cable' => '316']]]])->assertUnprocessable();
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

    public function test_all_storefront_pages_render(): void
    {
        foreach (['/antenny', '/antenny?type[]=yagi&sort=cheap&view=list&freq=2400', '/antenny/yagi-10-latun', '/koshyk', '/obrane', '/blog', '/blog/sma-chy-rp-sma', '/pro-nas', '/poshuk?q=Яґі'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/neisnuyucha')->assertNotFound();
    }

    public function test_review_is_hidden_until_approved(): void
    {
        $this->post('/antenny/yagi-10-latun/vidguk', ['name' => 'Олег', 'rating' => 5, 'text' => 'Чудова антена, тримає зв’язок.'])->assertRedirect();
        $this->get('/antenny/yagi-10-latun')->assertDontSee('Чудова антена');
        \App\Models\Review::first()->update(['is_approved' => true]);
        $this->get('/antenny/yagi-10-latun')->assertSee('Чудова антена');
    }

    public function test_markdown_in_pages_strips_html(): void
    {
        \App\Models\Page::where('slug', 'pro-nas')->update(['body' => "Текст <script>alert(1)</script> [x](javascript:alert(1))"]);
        $this->get('/pro-nas')->assertOk()->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('javascript:alert', false);
    }

    public function test_admin_requires_login_and_2fa_setup(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $user = User::create(['name' => 'A', 'email' => 'a@a.test', 'password' => 'long-password-123']);
        $this->actingAs($user)->get('/admin/orders')->assertRedirectContains('multi-factor-authentication');
    }
}
