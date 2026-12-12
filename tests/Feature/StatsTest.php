<?php

namespace Tests\Feature;

use App\Livewire\Admin\Activity;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Merch\MerchForm;
use App\Livewire\Admin\Merch\MerchList;
use App\Livewire\Auth\Login;
use App\Models\ActivityLog;
use App\Models\Click;
use App\Models\Collab;
use App\Models\Merch;
use App\Models\Musik;
use App\Models\Show;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class StatsTest extends TestCase
{
    use RefreshDatabase;

    private const HUMAN = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148';

    private function human(string $ip = '10.1.1.1', array $headers = []): static
    {
        $this->flushHeaders();

        return $this->withServerVariables(['REMOTE_ADDR' => $ip])->withHeaders(['User-Agent' => self::HUMAN] + $headers);
    }

    private function musik(array $override = []): Musik
    {
        return Musik::create($override + ['cover' => 'x', 'judul' => 'Lagu', 'ciptaan' => 'Aku', 'link_direct' => '', 'link_spotify' => '', 'link_itunes' => '']);
    }

    private function admin(string $role = User::SUPERADMIN): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    // ---------- pencatatan kunjungan ----------

    public function test_a_page_view_stores_anonymous_details(): void
    {
        $this->human('203.0.113.9', ['Referer' => 'https://l.instagram.com/'])->get('/musik')->assertOk();

        $visit = Visitor::sole();
        $this->assertSame(['musik', 'instagram', 'mobile'], [$visit->page, $visit->source, $visit->device]);
        $this->assertNull($visit->ip, 'IP asli tidak boleh disimpan');
        $this->assertSame(32, strlen($visit->visitor_hash));
        $this->assertStringNotContainsString('203.0.113.9', json_encode($visit->toArray()));
    }

    public function test_same_person_gets_the_same_hash_and_another_person_does_not(): void
    {
        $this->human('203.0.113.9')->get('/musik');
        $this->human('203.0.113.9')->get('/film');
        $this->human('198.51.100.4')->get('/film');

        $this->assertSame(2, Visitor::distinct()->count('visitor_hash'));
        $this->assertSame(3, Visitor::count());
    }

    public function test_bots_admins_prefetch_ignored_ips_and_non_pages_are_not_counted(): void
    {
        $this->withHeaders(['User-Agent' => 'Googlebot/2.1 (+http://www.google.com/bot.html)'])->get('/musik');
        $this->withHeaders(['User-Agent' => ''])->get('/musik');
        $this->human('10.1.1.1', ['Sec-Purpose' => 'prefetch'])->get('/musik');
        $this->human()->get('/halaman-tidak-ada')->assertNotFound();
        $this->human()->get('/login');

        config(['visitors.ignore_ips' => ['10.9.9.9']]);
        $this->human('10.9.9.9')->get('/musik');

        $this->actingAs($this->admin());
        $this->human()->get('/musik');

        $this->assertSame(0, Visitor::count());
    }

    public function test_source_comes_from_utm_then_referrer_and_internal_navigation_is_flagged(): void
    {
        $this->human('10.0.0.1')->get('/musik?utm_source=Instagram')->assertOk();
        $this->human('10.0.0.2', ['Referer' => 'https://www.google.com/'])->get('/musik');
        $this->human('10.0.0.3', ['Referer' => 'http://localhost/musik'])->get('/musik');
        $this->human('10.0.0.4')->get('/musik');

        $this->assertSame(['instagram', 'google', 'internal', 'direct'], Visitor::orderBy('id')->pluck('source')->all());
    }

    public function test_detail_pages_record_the_item(): void
    {
        $collab = Collab::create(['banner' => 'a', 'image1' => 'b', 'image2' => 'c', 'judul' => 'J', 'tahun' => '2020', 'deskripsi' => 'D']);

        $this->human()->get('/collab/' . $collab->id)->assertOk();

        $this->assertSame(['collab-detail', $collab->id], [Visitor::sole()->page, Visitor::sole()->item_id]);
    }

    // ---------- klik keluar ----------

    public function test_outbound_click_is_counted_and_redirects_to_the_stored_link(): void
    {
        $musik = $this->musik(['link_spotify' => 'https://open.spotify.com/track/1']);

        $this->human()->get(route('go', ['kind' => 'spotify', 'id' => $musik->id]))
            ->assertRedirect('https://open.spotify.com/track/1');

        $click = Click::sole();
        $this->assertSame(['spotify', $musik->id, 'Lagu'], [$click->kind, $click->item_id, $click->label]);
    }

    public function test_public_pages_link_through_the_counter_instead_of_the_raw_url(): void
    {
        $this->musik(['link_spotify' => 'https://open.spotify.com/track/1']);

        $this->human()->get('/musik')->assertSee('/go/spotify/', false)->assertDontSee('open.spotify.com');
    }

    public function test_outbound_redirect_is_safe_and_ignores_bots_and_admins(): void
    {
        $musik = $this->musik(['link_spotify' => 'https://open.spotify.com/track/1', 'link_direct' => 'javascript:alert(1)']);

        $this->human()->get(route('go', ['kind' => 'tidak-ada', 'id' => $musik->id]))->assertNotFound();
        $this->human()->get(route('go', ['kind' => 'spotify', 'id' => 'bukan-id']))->assertNotFound();
        $this->human()->get(route('go', ['kind' => 'itunes', 'id' => $musik->id]))->assertNotFound();   // link kosong
        $this->human()->get(route('go', ['kind' => 'direct', 'id' => $musik->id]))->assertNotFound();    // bukan http(s)
        $this->assertSame(0, Click::count());

        $this->withHeaders(['User-Agent' => 'Googlebot/2.1'])->get(route('go', ['kind' => 'spotify', 'id' => $musik->id]))->assertRedirect();
        $this->actingAs($this->admin())->human()->get(route('go', ['kind' => 'spotify', 'id' => $musik->id]))->assertRedirect();
        $this->assertSame(0, Click::count());
    }

    // ---------- dashboard ----------

    private function seedVisits(): void
    {
        $row = fn (string $hash, string $page, $when, string $source = 'google', string $device = 'mobile', ?string $item = null) => Visitor::forceCreate([
            'url' => '/', 'page' => $page, 'item_id' => $item, 'source' => $source, 'device' => $device, 'visitor_hash' => $hash,
            'created_at' => $when, 'updated_at' => $when,
        ]);

        // hari ini: 2 orang, 3 halaman dibuka
        $row('aaa', 'home', now());
        $row('aaa', 'musik', now());
        $row('bbb', 'musik', now(), 'direct', 'desktop');
        // kemarin: 1 orang
        $row('ccc', 'home', now()->subDay());
        // periode sebelumnya (60 hari lalu): 1 orang
        $row('ddd', 'home', now()->subDays(40));
    }

    public function test_dashboard_counts_unique_visitors_separately_from_page_views_and_shows_trend(): void
    {
        $this->seedVisits();

        Livewire::actingAs($this->admin())->test(Dashboard::class)
            ->assertViewHas('uniqueToday', 2)
            ->assertViewHas('uniqueYesterday', 1)
            ->assertViewHas('uniqueNow', 3)      // aaa, bbb, ccc dalam 30 hari
            ->assertViewHas('viewsNow', 4)
            ->assertViewHas('uniqueTrend', ['pct' => 200, 'dir' => 'up'])   // 3 dibanding 1
            ->call('setRange', 7)->assertSet('range', 7)->assertViewHas('uniqueNow', 3)
            ->call('setRange', 999)->assertSet('range', 30);
    }

    public function test_dashboard_ignores_legacy_rows_without_a_page(): void
    {
        Visitor::forceCreate(['ip' => '1.2.3.4', 'url' => '/', 'created_at' => now()]);

        Livewire::actingAs($this->admin())->test(Dashboard::class)->assertViewHas('uniqueNow', 0)->assertViewHas('viewsNow', 0);
    }

    public function test_dashboard_lists_sources_devices_pages_and_clicks(): void
    {
        $this->seedVisits();
        Click::create(['kind' => 'shopee', 'item_id' => 'x', 'label' => 'Kaos', 'visitor_hash' => 'aaa']);
        Click::create(['kind' => 'shopee', 'item_id' => 'x', 'label' => 'Kaos', 'visitor_hash' => 'bbb']);

        Livewire::actingAs($this->admin())->test(Dashboard::class)
            ->assertViewHas('clicksNow', 2)
            ->assertSee('Google')->assertSee('Laptop / PC')->assertSee('Kaos')->assertSee('Shopee');
    }

    public function test_attention_list_finds_incomplete_content_but_skips_demo_data(): void
    {
        Show::create(['name_acara' => 'Konser A', 'tanggal' => now()->addWeek()->toDateString(), 'tempat' => 'X', 'deskripsi' => 'd', 'tiket' => true, 'link_tiket' => '']);
        Merch::create(['nama' => 'Kaos asli', 'rilisan' => '2026', 'image1' => 'merch/a.webp', 'image2' => 'merch/b.webp', 'link_shopee' => '']);
        Merch::create(['nama' => 'Kaos contoh', 'rilisan' => '2026', 'image1' => 'merch/dummy-1.jpg', 'image2' => 'merch/dummy-2.jpg', 'link_shopee' => '']);

        $attention = Livewire::actingAs($this->admin())->test(Dashboard::class)->viewData('attention');
        $labels = collect($attention)->pluck('count', 'label');

        $this->assertSame(1, $labels->first(fn ($count, $label) => str_contains($label, 'tanpa link tiket')));
        $this->assertSame(1, $labels->first(fn ($count, $label) => str_contains($label, 'Souvenir belum punya harga')));
        $this->assertSame(1, $labels->first(fn ($count, $label) => str_contains($label, 'Data contoh')));
    }

    public function test_only_super_admin_sees_activity_and_system_status(): void
    {
        Livewire::actingAs($this->admin(User::SUPERADMIN))->test(Dashboard::class)->assertSee('Aktivitas admin')->assertSee('Status sistem');
        Livewire::actingAs($this->admin(User::ADMIN))->test(Dashboard::class)->assertDontSee('Aktivitas admin')->assertDontSee('Status sistem');

        $this->actingAs($this->admin(User::ADMIN))->get('/admin/aktivitas')->assertForbidden();
    }

    // ---------- log aktivitas ----------

    public function test_admin_changes_are_logged_with_who_and_what(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $form = Livewire::actingAs($admin)->test(MerchForm::class)->set('nama', 'Kaos Baru')->set('rilisan', '2026');
        foreach (array_column($form->get('slots'), 'key') as $key) {
            $form->set("uploads.$key", UploadedFile::fake()->image('a.png'));
        }
        $form->call('save');

        $merch = Merch::firstWhere('nama', 'Kaos Baru');
        $merch->update(['nama' => 'Kaos Diubah']);
        Livewire::actingAs($admin)->test(MerchList::class)->call('deleteMerch', $merch->id);

        $this->assertSame(
            [['created', 'Souvenir', 'Kaos Baru'], ['updated', 'Souvenir', 'Kaos Diubah'], ['deleted', 'Souvenir', 'Kaos Diubah']],
            ActivityLog::where('subject', 'Souvenir')->orderBy('id')->get(['action', 'subject', 'label'])->map(fn ($log) => [$log->action, $log->subject, $log->label])->all(),
        );
        $this->assertSame($admin->name, ActivityLog::first()->user_name);
    }

    public function test_nothing_is_logged_without_a_logged_in_admin_or_for_technical_changes(): void
    {
        Merch::create(['nama' => 'Dari seeder', 'rilisan' => '1', 'image1' => 'a', 'image2' => 'b', 'link_shopee' => '']);
        $this->assertSame(0, ActivityLog::count());

        $admin = $this->admin();
        $this->actingAs($admin);
        ActivityLog::query()->delete();
        $admin->forceFill(['last_login_at' => now()])->save();
        $admin->forceFill(['remember_token' => 'abc'])->save();

        $this->assertSame(0, ActivityLog::count());
    }

    public function test_login_records_last_login_and_failed_attempts(): void
    {
        $user = User::factory()->create(['password' => 'password-benar']);

        Livewire::test(Login::class)->set('email', $user->email)->set('password', 'password-salah')->call('login');
        $this->assertSame(['login_failed', $user->email], [ActivityLog::sole()->action, ActivityLog::sole()->label]);
        $this->assertNull($user->fresh()->last_login_at);

        Livewire::test(Login::class)->set('email', $user->email)->set('password', 'password-benar')->call('login')->assertRedirect(route('admin.dashboard'));
        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_activity_page_filters_by_type(): void
    {
        ActivityLog::create(['user_name' => 'Rani', 'action' => 'created', 'subject' => 'Musik', 'label' => 'Lagu A']);
        ActivityLog::create(['action' => 'login_failed', 'subject' => 'Akun', 'label' => 'x@y.com']);

        Livewire::actingAs($this->admin())->test(Activity::class)
            ->assertSee('Lagu A')->assertSee('x@y.com')
            ->set('action', 'login_failed')->assertSee('x@y.com')->assertDontSee('Lagu A');
    }

    // ---------- pembersihan ----------

    public function test_prune_command_removes_only_old_rows(): void
    {
        Visitor::forceCreate(['page' => 'home', 'created_at' => now()->subDays(500)]);
        Visitor::forceCreate(['page' => 'home', 'created_at' => now()->subDays(5)]);
        Click::forceCreate(['kind' => 'shopee', 'created_at' => now()->subDays(500)]);
        ActivityLog::forceCreate(['action' => 'created', 'created_at' => now()->subDays(500)]);

        $this->artisan('stats:prune')->assertSuccessful();

        $this->assertSame([1, 0, 0], [Visitor::count(), Click::count(), ActivityLog::count()]);
    }

    public function test_account_page_shows_last_login(): void
    {
        $boss = $this->admin();
        $boss->forceFill(['last_login_at' => now()->subHours(3)])->saveQuietly();
        User::factory()->create();

        $this->actingAs($boss)->get('/admin/auth')->assertOk()->assertSee('3 jam')->assertSee('Belum pernah');
    }
}
