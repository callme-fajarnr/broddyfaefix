<?php

namespace Tests\Feature;

use App\Livewire\Admin\Auth\Index as AdminAuth;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Info\InfoForm;
use App\Livewire\Admin\Logo\LogoList;
use App\Livewire\Admin\Merch\MerchForm;
use App\Livewire\Admin\Merch\MerchList;
use App\Livewire\Admin\Musik\MusikForm;
use App\Livewire\Admin\Show\ShowForm;
use App\Livewire\Auth\Login;
use App\Models\Collab;
use App\Models\Film;
use App\Models\Info;
use App\Models\Logo;
use App\Models\Merch;
use App\Models\Musik;
use App\Models\Show;
use App\Models\User;
use App\Models\Utama;
use App\Models\Visitor;
use App\Support\Media;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AppTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    private function superadmin(): User
    {
        return User::factory()->superadmin()->create();
    }

    public function test_public_pages_open_with_empty_and_seeded_database(): void
    {
        $pages = ['/', '/info', '/musik', '/film', '/souvenir', '/collab', '/show', '/login'];

        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }

        $this->seed(DatabaseSeeder::class);

        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }

        $this->get('/collab/' . Collab::first()->id)->assertOk();
    }

    public function test_every_admin_page_opens(): void
    {
        $this->seed(DatabaseSeeder::class);
        Info::create(['deskripsi' => 'bio']);
        Logo::create(['logo' => 'a.png']);
        Utama::create(['foto1' => 'a.png']);

        $this->actingAs(User::first()); // user seeder = super admin

        foreach (['dashboard', 'auth'] as $page) {
            $this->get("/admin/$page")->assertOk();
        }

        $models = [
            'info' => Info::class, 'film' => Film::class, 'musik' => Musik::class,
            'merch' => Merch::class, 'collab' => Collab::class, 'show' => Show::class,
            'logo' => Logo::class, 'utama' => Utama::class,
        ];

        foreach ($models as $name => $model) {
            $path = $name === 'merch' ? 'souvenir' : $name;
            $this->get("/admin/$path")->assertOk();
            $this->get("/admin/$path/create")->assertOk();
            $this->get("/admin/$path/" . $model::first()->id . '/edit')->assertOk();
        }
    }

    public function test_public_registration_is_closed_and_admin_needs_login(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_login_is_rate_limited(): void
    {
        $user = $this->admin();
        $form = Livewire::test(Login::class)->set('email', $user->email)->set('password', 'salah123');

        for ($i = 0; $i < 5; $i++) {
            $form->call('login');
        }

        $form->set('password', 'password')->call('login')->assertHasErrors('email');
        $this->assertGuest();
    }

    public function test_superadmin_cannot_delete_or_demote_own_account(): void
    {
        $me = $this->superadmin();
        $other = $this->admin();

        Livewire::actingAs($me)->test(AdminAuth::class)
            ->call('changeRole', $me->id, 'admin')
            ->call('delete', $me->id)
            ->call('delete', $other->id);

        $this->assertTrue($me->fresh()->isSuperadmin());
        $this->assertModelMissing($other);
    }

    public function test_only_superadmin_manages_accounts(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/auth')->assertForbidden();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->assertDontSee('Tambah akun');
        $this->actingAs($admin)->get('/admin/film')->assertOk();
        Livewire::actingAs($admin)->test(AdminAuth::class)->assertForbidden();

        $this->actingAs($this->superadmin())->get('/admin/auth')->assertOk()->assertSee('Tambah akun');
    }

    public function test_superadmin_creates_accounts_and_changes_roles(): void
    {
        $page = Livewire::actingAs($this->superadmin())->test(AdminAuth::class)
            ->set('name', 'Staf')->set('email', 'staf@example.com')->set('password', 'rahasia123')
            ->call('store')->assertHasNoErrors();

        $staf = User::where('email', 'staf@example.com')->first();
        $this->assertSame('admin', $staf->role);

        $page->call('changeRole', $staf->id, 'superadmin');
        $this->assertSame('superadmin', $staf->fresh()->role);

        $page->call('changeRole', $staf->id, 'dewa');
        $this->assertSame('superadmin', $staf->fresh()->role);
    }

    public function test_public_lists_are_paginated(): void
    {
        $this->seed(DatabaseSeeder::class);

        // [halaman, jumlah per halaman, total, penanda satu item]
        $pages = [
            ['musik', 12, 30, 'product-item-merch'],
            ['souvenir', 12, 30, 'mg-card'],
            ['film', 6, 30, 'video-wrapper-film'],
            ['collab', 8, 20, 'colab-wrapper-colab'],
            ['show', 10, 20, 'show-card'],
        ];

        foreach ($pages as [$page, $per, $total, $marker]) {
            $count = fn (string $url) => preg_match_all('/class="' . $marker . '[ "]/', $this->get($url)->assertOk()->getContent());
            $last = (int) ceil($total / $per);

            $this->assertSame($per, $count("/$page"), $page);
            $this->assertSame($total - $per * ($last - 1), $count("/$page?page=$last"), $page);
            $this->get("/$page")->assertSee('public-pagination');
            $this->get("/$page?page=" . ($last + 1))->assertNotFound();
        }
    }

    public function test_footer_is_shown_on_public_pages(): void
    {
        Info::create(['instagram' => 'https://instagram.com/broddyfae']);

        $this->get('/musik')->assertSee('class="footer"', false)->assertSee('INSTAGRAM');
    }

    public function test_uploads_are_resized_to_webp_in_their_folder(): void
    {
        Storage::fake('public');

        $path = Media::store(UploadedFile::fake()->image('besar.jpg', 4000, 3000), 'merch');

        $this->assertMatchesRegularExpression('#^merch/\w+\.webp$#', $path);
        [$width, $height] = getimagesizefromstring(Storage::disk('public')->get('img/' . $path));
        $this->assertSame([1400, 1050], [$width, $height]);
    }

    public function test_replacing_an_image_removes_the_old_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('img/musik/lama.webp', 'x');
        $musik = Musik::create([
            'judul' => 'Lagu', 'ciptaan' => 'Band', 'cover' => 'musik/lama.webp',
            'link_direct' => '', 'link_spotify' => '', 'link_itunes' => '',
        ]);

        Livewire::actingAs($this->admin())->test(MusikForm::class, ['musik' => $musik])
            ->set('cover', UploadedFile::fake()->image('baru.png'))
            ->call('save')
            ->assertDispatched('musik-updated');

        Storage::disk('public')->assertMissing('img/musik/lama.webp');
        Storage::disk('public')->assertExists('img/' . $musik->fresh()->cover);
    }

    public function test_optimize_command_moves_old_images_into_folders(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        Storage::disk('public')->put('img/Logo_1.png', UploadedFile::fake()->image('l.png', 2000, 2000)->getContent());
        $logo = Logo::create(['logo' => 'Logo_1.png']);

        $this->artisan('images:optimize')->assertSuccessful();

        $this->assertStringStartsWith('logo/', $logo->fresh()->logo);
        Storage::disk('public')->assertExists('img/' . $logo->fresh()->logo);
        Storage::disk('public')->assertMissing('img/Logo_1.png');
    }

    public function test_music_cover_is_stored_where_views_read_it(): void
    {
        Storage::fake('public');

        Livewire::actingAs($this->admin())->test(MusikForm::class)
            ->set('cover', UploadedFile::fake()->image('c.png'))
            ->set('judul', 'Lagu')
            ->set('ciptaan', 'Band')
            ->call('save')
            ->assertDispatched('musik-created');

        Storage::disk('public')->assertExists('img/' . Musik::first()->cover);
    }

    public function test_unknown_merch_detail_is_not_found(): void
    {
        $this->get('/souvenir/tidak-ada')->assertNotFound();
    }

    public function test_deleting_logo_removes_its_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('img/Logo_a.png', 'x');
        $logo = Logo::create(['logo' => 'Logo_a.png']);

        Livewire::actingAs($this->admin())->test(LogoList::class)->call('deleteLogo', $logo->id);

        Storage::disk('public')->assertMissing('img/Logo_a.png');
    }

    public function test_failed_save_does_not_report_success(): void
    {
        Storage::fake('public');
        Info::creating(fn () => throw new \RuntimeException('database mati'));

        Livewire::actingAs($this->admin())->test(InfoForm::class)
            ->set('image', UploadedFile::fake()->image('i.png'))
            ->set('deskripsi', 'bio')
            ->call('save')
            ->assertDispatched('failed-create-info')
            ->assertNotDispatched('info-created');
    }

    public function test_ticket_link_is_saved_validated_and_shown(): void
    {
        $this->actingAs($this->admin());

        $form = Livewire::test(ShowForm::class)
            ->set('name_acara', 'Konser')->set('tempat', 'Yogyakarta')
            ->set('deskripsi', 'Acara')->set('tiket', true);

        $form->set('link_tiket', 'javascript://alert(1)')->call('save')->assertHasErrors('link_tiket');
        $form->set('link_tiket', 'https://example.com/tiket')->call('save')->assertHasNoErrors();

        $this->get('/show')->assertSee('BUY TICKET')->assertSee('https://example.com/tiket');
    }

    public function test_toggle_keeps_the_current_page(): void
    {
        $this->seed(DatabaseSeeder::class);

        Livewire::actingAs(User::first())->withQueryParams(['page' => 2])->test(MerchList::class)
            ->call('toggleSold', Merch::first()->id)
            ->assertSet('paginators.page', 2);
    }

    public function test_visitors_only_count_successful_public_pages(): void
    {
        $this->get('/musik');
        $this->get('/tidak-ada');
        $this->get('/login');
        $this->get('/up');

        $this->assertSame(['musik'], Visitor::pluck('url')->all());
    }

    public function test_monthly_visits_ignore_previous_years(): void
    {
        Visitor::create(['ip' => '1', 'url' => '/']);
        Visitor::forceCreate(['ip' => '2', 'url' => '/', 'created_at' => now()->subYear()]);

        Livewire::actingAs($this->admin())->test(Dashboard::class)->assertSet('visitMonth', 1);
    }
}
