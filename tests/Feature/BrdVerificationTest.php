<?php

namespace Tests\Feature;

use App\Models\Catalog;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\SystemSetting;
use App\Models\Template;
use App\Models\User;
use App\Models\Wish;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BrdVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TemplateSeeder::class);
    }

    public function test_seeder_registers_minang_jawa_palembang_templates_and_catalogs(): void
    {
        $this->assertDatabaseHas('templates', ['slug' => 'ranah-minang-royal', 'is_active' => true]);
        $this->assertDatabaseHas('templates', ['slug' => 'keraton-mataram-heritage', 'is_active' => true]);
        $this->assertDatabaseHas('templates', ['slug' => 'songket-sriwijaya', 'is_active' => true]);

        $this->assertSame(3, Catalog::where('is_active', true)->count());
    }

    public function test_public_catalog_and_all_three_cultural_demo_pages_render_without_error(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200)
            ->assertSee('Ranah Minang Royal')
            ->assertSee('Keraton Mataram Heritage')
            ->assertSee('Songket Sriwijaya')
            ->assertSee('wa.me/');

        $this->get('/demo/ranah-minang-royal')
            ->assertStatus(200)
            ->assertSee('Baralek Gadang')
            ->assertSee('Raka')
            ->assertSee('Sari');

        $this->get('/demo/keraton-mataram-heritage')
            ->assertStatus(200)
            ->assertSee('Pawiwahan Ageng')
            ->assertSee('Raka')
            ->assertSee('Sari');

        $this->get('/demo/songket-sriwijaya')
            ->assertStatus(200)
            ->assertSee('Bumi Sriwijaya Wedding')
            ->assertSee('Raka')
            ->assertSee('Sari');
    }

    public function test_self_registration_starts_with_zero_quota_and_blocks_creation_until_admin_adds_quota(): void
    {
        $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234560001',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('customer.dashboard'));

        $customer = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertSame(0, $customer->quota);

        $template = Template::where('slug', 'ranah-minang-royal')->firstOrFail();

        // Attempting to open create page with quota 0 redirects with quota_empty warning
        $this->actingAs($customer)
            ->get(route('customer.invitations.create', $template->id))
            ->assertRedirect(route('customer.invitations.index'))
            ->assertSessionHas('quota_empty');

        // Admin adds quota
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)
            ->put(route('admin.quotas.update', $customer->id), [
                'action' => 'add',
                'amount' => 1,
                'description' => 'Pembelian 1 kuota',
            ])->assertSessionHas('success');

        $customer->refresh();
        $this->assertSame(1, $customer->quota);

        // Customer creates invitation -> quota becomes 0, slug permanent, 4-month expiry set
        Storage::fake('public');
        $this->actingAs($customer)
            ->post(route('customer.invitations.store', $template->id), [
                'title' => 'Pernikahan Budi & Ani',
                'groom_full_name' => 'Budi Santoso',
                'groom_nickname' => 'Budi',
                'groom_father_name' => 'H. Ahmad',
                'groom_mother_name' => 'Hj. Siti',
                'bride_full_name' => 'Ani Lestari',
                'bride_nickname' => 'Ani',
                'bride_father_name' => 'H. Slamet',
                'bride_mother_name' => 'Hj. Aminah',
                'thumbnail' => UploadedFile::fake()->image('cover.jpg'),
                'akad_datetime' => now()->addDays(30)->format('Y-m-d\TH:i'),
                'akad_address' => 'Masjid Agung Jakarta',
                'akad_maps_url' => 'https://maps.google.com/?q=Jakarta',
                'reception_datetime' => now()->addDays(30)->format('Y-m-d\TH:i'),
                'reception_address' => 'Gedung Serbaguna Jakarta',
                'reception_maps_url' => 'https://maps.google.com/?q=Jakarta',
                'youtube_music_url' => 'https://youtu.be/jfKfPfyJRdk',
            ])->assertRedirect();

        $customer->refresh();
        $this->assertSame(0, $customer->quota);

        $inv = Invitation::where('user_id', $customer->id)->firstOrFail();
        $originalSlug = $inv->slug;
        $this->assertNotNull($inv->expires_at);

        // Customer updates invitation with attempted slug change -> slug MUST remain unchanged
        $this->actingAs($customer)
            ->put(route('customer.invitations.update', $inv->id), [
                'template_id' => $template->id,
                'slug' => 'hacked-slug',
                'title' => 'Pernikahan Budi & Ani Updated',
                'groom_full_name' => 'Budi Santoso',
                'groom_nickname' => 'Budi',
                'groom_father_name' => 'H. Ahmad',
                'groom_mother_name' => 'Hj. Siti',
                'bride_full_name' => 'Ani Lestari',
                'bride_nickname' => 'Ani',
                'bride_father_name' => 'H. Slamet',
                'bride_mother_name' => 'Hj. Aminah',
                'akad_datetime' => now()->addDays(30)->format('Y-m-d\TH:i'),
                'akad_address' => 'Masjid Agung Jakarta',
                'akad_maps_url' => 'https://maps.google.com/?q=Jakarta',
                'reception_datetime' => now()->addDays(30)->format('Y-m-d\TH:i'),
                'reception_address' => 'Gedung Serbaguna Jakarta',
                'reception_maps_url' => 'https://maps.google.com/?q=Jakarta',
            ])->assertRedirect();

        $inv->refresh();
        $this->assertSame($originalSlug, $inv->slug);
        $this->assertSame('Pernikahan Budi & Ani Updated', $inv->title);
    }

    public function test_personal_guest_limited_to_one_wish_and_public_link_allows_multiple_wishes(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $template = Template::where('slug', 'keraton-mataram-heritage')->firstOrFail();

        $invitation = Invitation::create([
            'user_id' => $customer->id,
            'template_id' => $template->id,
            'title' => 'Rama & Shinta',
            'slug' => 'rama-shinta-test',
            'groom_full_name' => 'Rama Wijaya',
            'groom_nickname' => 'Rama',
            'groom_father_name' => 'Bapak Rama',
            'groom_mother_name' => 'Ibu Rama',
            'bride_full_name' => 'Shinta Dewi',
            'bride_nickname' => 'Shinta',
            'bride_father_name' => 'Bapak Shinta',
            'bride_mother_name' => 'Ibu Shinta',
            'thumbnail_path' => 'images/jawa-cover.svg',
            'akad_datetime' => now()->addDays(20),
            'akad_address' => 'Yogyakarta',
            'akad_maps_url' => 'https://maps.google.com',
            'reception_datetime' => now()->addDays(20),
            'reception_address' => 'Yogyakarta',
            'reception_maps_url' => 'https://maps.google.com',
            'published_at' => now(),
            'expires_at' => now()->addMonths(4),
            'status' => 'published',
        ]);

        $guest = Guest::create([
            'invitation_id' => $invitation->id,
            'name' => 'Pak Joko',
            'invitation_code' => 'pak-joko-123',
        ]);

        // Personal link: 1st wish succeeds, 2nd wish blocked
        $this->post(route('invitations.wish.store', $invitation->slug), [
            'guest_name' => 'Pak Joko',
            'message' => 'Selamat menempuh hidup baru!',
            'guest_code' => $guest->invitation_code,
        ])->assertSessionHas('success');

        $this->post(route('invitations.wish.store', $invitation->slug), [
            'guest_name' => 'Pak Joko',
            'message' => 'Ucapan kedua',
            'guest_code' => $guest->invitation_code,
        ])->assertSessionHas('error');

        $this->assertSame(1, Wish::where('guest_id', $guest->id)->count());

        // Public link: multiple wishes allowed
        $this->post(route('invitations.wish.store', $invitation->slug), [
            'guest_name' => 'Tamu Umum 1',
            'message' => 'Bahagia selalu!',
        ])->assertSessionHas('success');

        $this->post(route('invitations.wish.store', $invitation->slug), [
            'guest_name' => 'Tamu Umum 2',
            'message' => 'Langgeng selamanya!',
        ])->assertSessionHas('success');

        $this->assertSame(2, Wish::whereNull('guest_id')->count());
    }

    public function test_expired_invitation_blocks_guest_view_and_admin_can_renew_without_quota_and_token_portal_exports_work(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'quota' => 0, 'is_active' => true]);
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $template = Template::where('slug', 'songket-sriwijaya')->firstOrFail();

        $invitation = Invitation::create([
            'user_id' => $customer->id,
            'template_id' => $template->id,
            'title' => 'Tari & Putra',
            'slug' => 'tari-putra-exp',
            'groom_full_name' => 'Putra Sriwijaya',
            'groom_nickname' => 'Putra',
            'groom_father_name' => 'Bapak Putra',
            'groom_mother_name' => 'Ibu Putra',
            'bride_full_name' => 'Tari Palembang',
            'bride_nickname' => 'Tari',
            'bride_father_name' => 'Bapak Tari',
            'bride_mother_name' => 'Ibu Tari',
            'thumbnail_path' => 'images/palembang-cover.svg',
            'akad_datetime' => now()->addDays(15),
            'akad_address' => 'Palembang',
            'akad_maps_url' => 'https://maps.google.com',
            'reception_datetime' => now()->addDays(15),
            'reception_address' => 'Palembang',
            'reception_maps_url' => 'https://maps.google.com',
            'guest_token' => 'secret-token-for-palembang-123456',
            'guest_token_active' => true,
            'created_by' => 'admin',
            'published_at' => now()->subMonths(5),
            'expires_at' => now()->subDay(),
            'status' => 'published',
        ]);

        // Expired page shown to guests
        $this->get(route('invitations.show', $invitation->slug))
            ->assertStatus(200)
            ->assertSee('Masa Tayang Undangan Telah Berakhir');

        // Admin renews without using quota
        $this->actingAs($admin)
            ->patch(route('admin.invitations.renew', $invitation->id), ['days' => 120])
            ->assertSessionHas('success');

        $customer->refresh();
        $this->assertSame(0, $customer->quota);

        // Invitation is accessible again
        $this->get(route('invitations.show', $invitation->slug))
            ->assertStatus(200)
            ->assertSee('Bumi Sriwijaya Wedding');

        // Guest portal without login works & exports valid xlsx/pdf
        $this->get(route('guest-portal.show', $invitation->guest_token))
            ->assertStatus(200)
            ->assertSee('Portal Generate Tamu Khusus');

        $this->post(route('guest-portal.guests.store', $invitation->guest_token), [
            'name' => 'Ibu Dewi',
            'phone' => '08123456789',
        ])->assertSessionHas('success');

        $xlsxRes = $this->get(route('guest-portal.export.xlsx', $invitation->guest_token));
        $xlsxRes->assertStatus(200);
        $this->assertStringStartsWith('PK', $xlsxRes->getContent());

        $pdfRes = $this->get(route('guest-portal.export.pdf', $invitation->guest_token));
        $pdfRes->assertStatus(200);
        $this->assertStringStartsWith('%PDF-1.4', $pdfRes->getContent());

        // Admin setting whatsapp number updates system setting
        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'website_name' => 'OurWedding',
                'contact_whatsapp' => '089911223344',
            ])->assertSessionHas('success');

        $this->assertSame('089911223344', SystemSetting::where('key', 'contact_whatsapp')->value('value'));
        $this->get('/')->assertSee('6289911223344');
    }
}
