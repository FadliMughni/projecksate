<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class WarungTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function pesan(array $ubah = [])
    {
        return $this->post('/pesanan', $ubah + ['nama' => 'Budi', 'catatan' => 'Pedas & banyak', 'items' => [1 => 2, 2 => 3]]);
    }

    public function test_menu_dan_kontak_tampil(): void
    {
        $this->get('/')->assertOk()->assertSee('Sate Maranggi')->assertSee('Rp23.000')->assertSee('Rp5.000');
        $this->get('/kontak')->assertOk()->assertSee('Wanasari')->assertSee(config('warung.maps_url'));
    }

    public function test_pesanan_tersimpan_dan_total_masuk_whatsapp(): void
    {
        $res = $this->pesan();
        $order = Order::sole();
        $res->assertRedirect("/pesanan/{$order->token}");
        $this->assertSame(61000, $order->total);

        $url = $order->whatsappUrl();
        $this->assertStringStartsWith('https://wa.me/6289676911449?text=', $url);
        $teks = rawurldecode(explode('?text=', $url)[1]);
        $this->assertStringContainsString('Sate Maranggi x 2 = Rp46.000', $teks);
        $this->assertStringContainsString('*Total: Rp61.000*', $teks);
        $this->assertStringContainsString('Catatan: Pedas & banyak', $teks);

        $this->get("/pesanan/{$order->token}")->assertOk()->assertSee('Membuka WhatsApp');
        $this->get("/pesanan/{$order->token}")->assertDontSee('Membuka WhatsApp');
        $this->get("/pesanan/{$order->id}")->assertNotFound();
    }

    public function test_pesanan_tidak_wajar_ditolak(): void
    {
        $this->pesan(['items' => []])->assertSessionHasErrors('items');
        $this->pesan(['items' => [1 => 0]])->assertSessionHasErrors('items');
        $this->pesan(['items' => [1 => -5]])->assertSessionHasErrors(['items.1' => 'Jumlah pesanan harus antara 1 sampai 99.']);
        $this->pesan(['items' => [99 => 1]])->assertSessionHasErrors('items');
        $this->pesan(['nama' => ''])->assertSessionHasErrors('nama');
        Product::find(1)->update(['is_active' => false]);
        $this->pesan()->assertSessionHasErrors('items');
        $this->assertSame(0, Order::count());
    }

    public function test_admin_wajib_login(): void
    {
        foreach (['/admin', '/admin/menu', '/admin/pengaturan', '/admin/unduh'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
        User::factory()->create(['email' => 'a@contoh.test', 'password' => 'rahasia-uji']);
        $this->post('/admin/login', ['email' => 'a@contoh.test', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/admin/login', ['email' => 'A@contoh.test', 'password' => 'rahasia-uji'])->assertRedirect('/admin/unduh'); // halaman yang tadi dituju
        $this->assertAuthenticated();
    }

    public function test_laporan_hanya_menghitung_pesanan_lunas_dalam_periode(): void
    {
        $this->actingAs(User::factory()->create());
        $this->pesan();
        $this->pesan(['items' => [1 => 1]]);
        $this->pesan(['items' => [2 => 1]]);
        [$a, $b, $c] = Order::orderBy('id')->get();
        $this->patch("/admin/pesanan/{$a->id}", ['status' => 'lunas'])->assertRedirect();
        $this->patch("/admin/pesanan/{$c->id}", ['status' => 'lunas']);
        $c->forceFill(['created_at' => now()->subDays(20)])->save();

        $this->get('/admin')->assertOk()->assertViewHas('omzet', 61000)->assertViewHas('jumlahLunas', 1)->assertViewHas('jumlahBaru', 1);
        $this->get('/admin?dari='.now()->subDays(29)->toDateString())->assertViewHas('omzet', 66000);
        $this->get('/admin?dari=ngawur')->assertSessionHasErrors('dari');
        $this->patch("/admin/pesanan/{$b->id}", ['status' => 'xx'])->assertSessionHasErrors('status');
    }

    public function test_harga_baru_tidak_mengubah_pesanan_lama(): void
    {
        $this->actingAs(User::factory()->create());
        $this->pesan();
        $this->put('/admin/menu/1', ['name' => 'Sate Maranggi', 'price' => 25000, 'is_active' => 1])->assertSessionHasNoErrors();
        $this->assertSame(25000, Product::find(1)->price);
        $this->assertSame(61000, Order::sole()->total);
        $this->put('/admin/menu/1', ['name' => 'Sate', 'price' => '25.000,5'])->assertSessionHasErrors(['price' => 'Harga harus berupa angka tanpa titik, misalnya 23000.']);
        $this->post('/admin/menu', ['name' => 'X', 'price' => 1, 'foto' => UploadedFile::fake()->create('a.php', 5, 'text/x-php')])->assertSessionHasErrors('foto');
    }

    public function test_foto_menu_bisa_diunggah(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/admin/menu', ['name' => 'Es Teh', 'price' => 4000, 'is_active' => 1, 'foto' => UploadedFile::fake()->image('teh.png')])->assertSessionHasNoErrors();
        $res = $this->get('/'.Product::where('name', 'Es Teh')->sole()->image)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertNotFalse(imagecreatefromstring($res->getContent()));
        $this->get('/foto/tidak-ada.png')->assertNotFound();
    }

    public function test_unduhan_aman_dibuka_di_excel(): void
    {
        $this->actingAs(User::factory()->create());
        $this->pesan(['nama' => '=1+1']);
        $csv = $this->get('/admin/unduh')->assertOk()->streamedContent();
        $this->assertStringContainsString("'=1+1", $csv);
        $this->assertStringContainsString('61000', $csv);
    }

    public function test_nomor_whatsapp_dan_kata_sandi_bisa_diganti(): void
    {
        $this->actingAs(User::factory()->create(['password' => 'sandi-lama-1']));
        $this->put('/admin/pengaturan/whatsapp', ['whatsapp' => '0812-3456-7890'])->assertSessionHasNoErrors();
        $this->assertSame('6281234567890', Setting::whatsapp());
        $this->put('/admin/pengaturan/whatsapp', ['whatsapp' => '123'])->assertSessionHasErrors('whatsapp');
        $this->put('/admin/pengaturan/sandi', ['sandi_lama' => 'keliru', 'sandi_baru' => 'sandi-baru-1', 'sandi_baru_confirmation' => 'sandi-baru-1'])->assertSessionHasErrors('sandi_lama');
        $this->put('/admin/pengaturan/sandi', ['sandi_lama' => 'sandi-lama-1', 'sandi_baru' => 'sandi-baru-1', 'sandi_baru_confirmation' => 'sandi-baru-1'])->assertSessionHasNoErrors();
        $this->get('/admin/pengaturan')->assertOk()->assertSee('0812-3456-7890');
        $this->get('/admin/menu')->assertOk();
    }

    public function test_alamat_dan_menu_ngawur_tidak_membuat_error(): void
    {
        $this->get('/pesanan/ngawur')->assertNotFound();
        $this->pesan(['items' => ['abc' => 1]])->assertSessionHasErrors('items');
        $this->pesan(['items' => ['99999999999999999999' => 1]])->assertSessionHasErrors('items');
    }

    public function test_siapkan_hosting_aman_diulang(): void
    {
        config(['warung.admin' => ['email' => 'Pak@Contoh.test', 'sandi' => 'sandi-uji-1']]);
        $this->artisan('warung:siapkan')->assertSuccessful();
        $admin = User::sole();
        $this->assertSame('pak@contoh.test', $admin->email);
        $admin->update(['password' => 'sudah-diganti']);
        $this->artisan('warung:siapkan')->assertSuccessful();
        $this->assertTrue(\Hash::check('sudah-diganti', User::sole()->password));
        $this->assertSame(2, Product::count());
    }

    public function test_perintah_buat_admin(): void
    {
        $this->artisan('admin:buat')
            ->expectsQuestion('Email admin', 'pak@contoh.test')
            ->expectsQuestion('Kata sandi baru (minimal 8 karakter, tidak terlihat saat diketik)', 'sandi-uji-1')
            ->assertSuccessful();
        $this->assertTrue(\Hash::check('sandi-uji-1', User::sole()->password));
    }
}
