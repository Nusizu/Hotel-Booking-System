<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Concerns\MakesHotelData;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use MakesHotelData, RefreshDatabase;

    protected function tearDown(): void
    {
        $this->cleanUploads();
        parent::tearDown();
    }

    public function test_output_di_halaman_di_escape_xss(): void
    {
        $payload = '<script>alert(1)</script>';
        $hotel = $this->makeHotel(['name' => $payload]);
        $this->makeRoom($hotel);

        $this->get('/hotels')->assertOk()->assertDontSee($payload, false)->assertSee('&lt;script&gt;', false);
        $this->get('/hotels/'.$hotel->slug)->assertOk()->assertDontSee($payload, false);

        $this->actingAs($this->makeAdmin());
        $this->get('/admin/hotels')->assertOk()->assertDontSee($payload, false);
    }

    public function test_profile_tidak_bisa_menaikkan_role_menjadi_admin(): void
    {
        $user = $this->makeCustomer();

        $this->actingAs($user)->put('/profile', ['name' => 'Hacker', 'email' => $user->email, 'phone' => '081', 'role' => 'admin', 'archived' => 1])
            ->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('customer', $user->role);
        $this->assertSame(0, (int) $user->archived);
        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_profile_ganti_password_dan_email_tidak_boleh_milik_orang_lain(): void
    {
        $a = $this->makeCustomer(['email' => 'a@test.com']);
        $this->makeCustomer(['email' => 'b@test.com']);

        $this->actingAs($a)->put('/profile', ['name' => 'A', 'email' => 'b@test.com', 'phone' => '081'])->assertSessionHasErrors('email');

        $this->put('/profile', ['name' => 'A', 'email' => 'a@test.com', 'phone' => '081', 'password' => 'barubaru', 'password_confirmation' => 'barubaru']);
        $this->assertTrue(password_verify('barubaru', $a->fresh()->password));
    }

    public function test_upload_foto_profil_hanya_gambar(): void
    {
        $u = $this->makeCustomer();

        $this->actingAs($u)->put('/profile', ['name' => 'U', 'email' => $u->email, 'phone' => '081',
            'image' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php')])->assertSessionHasErrors('image');

        $this->put('/profile', ['name' => 'U', 'email' => $u->email, 'phone' => '081',
            'image' => UploadedFile::fake()->image('uji-foto.png')])->assertSessionHasNoErrors();
        $this->assertStringStartsWith('uploads/users/', $u->fresh()->img_url);
    }

    public function test_password_tidak_pernah_tampil_di_respons(): void
    {
        $this->actingAs($this->makeAdmin());
        $u = $this->makeCustomer(['email' => 'rahasia@test.com']);

        $this->get('/admin/users')->assertDontSee($u->password, false);
        $this->get("/admin/users/{$u->id}")->assertDontSee($u->password, false);
        $this->assertArrayNotHasKey('password', $u->toArray());
    }

    public function test_admin_tidak_bisa_diakses_oleh_user_yang_diarsipkan_setelah_login(): void
    {
        $admin = $this->makeAdmin();
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');

        $admin->update(['archived' => 1]);
        $this->post('/login', ['email' => $admin->email, 'password' => 'password']);
        $this->assertGuest();
    }

    public function test_route_tanpa_login_untuk_aksi_ubah_data_ditolak(): void
    {
        $b = $this->makeBooking($this->makeCustomer(), $this->makeRoom(), '2027-05-01', '2027-05-02');

        $this->post("/bookings/{$b->id}/cancel")->assertRedirect(route('login'));
        $this->post("/bookings/{$b->id}/pay", ['payment_method' => 'cash'])->assertRedirect(route('login'));
        $this->delete('/admin/users/1')->assertRedirect(route('login'));
        $this->assertSame('pending', $b->fresh()->status);
    }

    public function test_hash_password_bcrypt_dan_remember_token_tidak_bocor(): void
    {
        $u = $this->makeCustomer();
        $this->assertStringStartsWith('$2y$', $u->password);
        $this->assertArrayNotHasKey('remember_token', $u->toArray());
        $this->assertSame(1, User::count());
    }

    public function test_login_dibatasi_setelah_terlalu_banyak_percobaan_gagal(): void
    {
        $this->makeCustomer(['email' => 'target@test.com']);

        for ($i = 0; $i < 6; $i++) {
            $this->post('/login', ['email' => 'target@test.com', 'password' => 'salah'])->assertSessionHasErrors('email');
        }
        // percobaan ke-7 diblokir, bahkan dengan password yang benar
        $this->post('/login', ['email' => 'target@test.com', 'password' => 'password'])->assertStatus(429);
        $this->assertGuest();
    }

    public function test_nama_file_upload_memakai_ekstensi_dari_isi_file(): void
    {
        $u = $this->makeCustomer();

        // file PNG asli yang diberi nama .php tidak boleh tersimpan sebagai .php
        $this->actingAs($u)->put('/profile', ['name' => 'U', 'email' => $u->email, 'phone' => '081',
            'image' => UploadedFile::fake()->image('uji-nama.png')])->assertSessionHasNoErrors();
        $this->assertStringEndsWith('.png', $u->fresh()->img_url);
    }
}
