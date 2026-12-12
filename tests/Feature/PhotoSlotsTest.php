<?php

namespace Tests\Feature;

use App\Livewire\Admin\Collab\CollabForm;
use App\Livewire\Admin\Collab\CollabList;
use App\Livewire\Admin\Merch\MerchForm;
use App\Livewire\Admin\Merch\MerchList;
use App\Models\Collab;
use App\Models\Merch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class PhotoSlotsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    private function keys(Testable $form): array
    {
        return array_column($form->get('slots'), 'key');
    }

    private function upload(Testable $form, int $index, string $name = 'x.png'): Testable
    {
        return $form->set('uploads.' . $this->keys($form)[$index], UploadedFile::fake()->image($name));
    }

    private function files(): array
    {
        return Storage::disk('public')->allFiles('img');
    }

    public function test_souvenir_form_starts_with_two_slots_and_stops_at_eight(): void
    {
        $form = Livewire::actingAs($this->admin())->test(MerchForm::class);
        $this->assertCount(2, $form->get('slots'));

        for ($i = 0; $i < 10; $i++) {
            $form->call('addSlot');
        }

        $this->assertCount(8, $form->get('slots'));
    }

    public function test_souvenir_needs_at_least_two_photos(): void
    {
        Storage::fake('public');

        $form = Livewire::actingAs($this->admin())->test(MerchForm::class)
            ->set('nama', 'Kaos')->set('rilisan', '2026');
        $this->upload($form, 0);

        $form->call('save')->assertHasErrors('photos');
        $this->assertSame(0, Merch::count());
        $this->assertSame([], $this->files());

        $this->upload($form, 1, 'y.png');
        $form->call('save')->assertHasNoErrors()->assertDispatched('merch-created');
        $this->assertCount(2, Merch::first()->photos());
    }

    public function test_souvenir_edit_reorders_replaces_and_removes_photos(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $form = Livewire::actingAs($admin)->test(MerchForm::class)->set('nama', 'Kaos')->set('rilisan', '2026')->call('addSlot')->call('addSlot');
        foreach ([0, 1, 2, 3] as $i) {
            $this->upload($form, $i, "$i.png");
        }
        $form->call('save')->assertDispatched('merch-created');

        $merch = Merch::first();
        [$a, $b, $c, $d] = $merch->photos();
        $this->assertNull($merch->image5);

        $edit = Livewire::actingAs($admin)->test(MerchForm::class, ['merch' => $merch]);
        $this->assertCount(4, $edit->get('slots'));
        $keys = $this->keys($edit);

        $edit->call('moveSlot', $keys[1], -1)          // b maju ke depan
            ->call('removeSlot', $keys[3])              // d dihapus
            ->set('uploads.' . $keys[2], UploadedFile::fake()->image('baru.png')) // c diganti
            ->call('save')->assertHasNoErrors();

        $fresh = $merch->fresh();
        $photos = $fresh->photos();
        $this->assertCount(3, $photos);
        $this->assertSame([$b, $a], array_slice($photos, 0, 2));
        $this->assertNotContains($c, $photos);
        $this->assertNull($fresh->image4);
        Storage::disk('public')->assertMissing(['img/' . $c, 'img/' . $d]);
        Storage::disk('public')->assertExists(array_map(fn ($p) => "img/$p", $photos));
        $this->assertCount(3, $this->files());

        // turun di bawah 2 foto ditolak, file tidak ikut terhapus
        $edit = Livewire::actingAs($admin)->test(MerchForm::class, ['merch' => $fresh]);
        $keys = $this->keys($edit);
        $edit->call('removeSlot', $keys[1])->call('removeSlot', $keys[2])->call('save')->assertHasErrors('photos');
        $this->assertCount(3, $this->files());
    }

    public function test_slot_list_cannot_be_changed_from_the_browser(): void
    {
        $this->expectException(\Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException::class);

        Livewire::actingAs($this->admin())->test(MerchForm::class)
            ->set('slots', [['key' => 'abc', 'path' => 'merch/milik-orang-lain.webp']]);
    }

    public function test_souvenir_delete_removes_every_photo(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $form = Livewire::actingAs($admin)->test(MerchForm::class)->set('nama', 'Kaos')->set('rilisan', '2026')
            ->set('size_chart', UploadedFile::fake()->image('chart.png'));
        $this->upload($form, 0)->set('uploads.' . $this->keys($form)[1], UploadedFile::fake()->image('b.png'));
        $form->call('save');
        $this->assertCount(3, $this->files());

        Livewire::actingAs($admin)->test(MerchList::class)->call('deleteMerch', Merch::first()->id);
        $this->assertSame([], $this->files());
    }

    public function test_collab_gallery_takes_two_to_eight_photos_and_shows_them_all(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $form = Livewire::actingAs($admin)->test(CollabForm::class)
            ->set('judul', 'Proyek')->set('tahun', '2026')->set('deskripsi', 'Kolaborasi')
            ->set('banner', UploadedFile::fake()->image('banner.png'));
        for ($i = 0; $i < 6; $i++) {
            $form->call('addSlot');
        }
        $this->assertCount(8, $form->get('slots'));

        $this->upload($form, 0);
        $form->call('save')->assertHasErrors('photos');
        $this->assertSame(0, Collab::count());

        foreach (range(1, 6) as $i) {
            $this->upload($form, $i, "$i.png");
        }
        $form->call('save')->assertHasNoErrors()->assertDispatched('collab-created');

        $collab = Collab::first();
        $this->assertCount(7, $collab->photos());
        $this->assertNull($collab->image8);

        $page = $this->get('/collab/' . $collab->id)->assertOk()->getContent();
        $this->assertSame(7, substr_count($page, 'class="gallery-img"'));

        Livewire::actingAs($admin)->test(CollabList::class)->call('deleteCollab', $collab->id);
        $this->assertSame([], $this->files());
    }

    public function test_old_collab_with_three_photos_can_drop_to_two(): void
    {
        Storage::fake('public');
        foreach (['a', 'b', 'c', 'd'] as $n) {
            Storage::disk('public')->put("img/collab/$n.webp", 'x');
        }
        $collab = Collab::create(['banner' => 'collab/a.webp', 'image1' => 'collab/b.webp', 'image2' => 'collab/c.webp', 'image3' => 'collab/d.webp',
            'judul' => 'J', 'tahun' => '2020', 'deskripsi' => 'D']);

        $edit = Livewire::actingAs($this->admin())->test(CollabForm::class, ['collab' => $collab]);
        $edit->call('removeSlot', $this->keys($edit)[2])->call('save')->assertHasNoErrors();

        $this->assertNull($collab->fresh()->image3);
        Storage::disk('public')->assertMissing('img/collab/d.webp');
    }
}
