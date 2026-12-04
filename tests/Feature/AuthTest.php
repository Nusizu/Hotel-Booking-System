<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesHotelData;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use MakesHotelData, RefreshDatabase;

    public function test_register_membuat_customer_dan_mengabaikan_role_dari_input(): void
    {
        $res = $this->post('/register', [
            'name' => 'Budi', 'email' => 'budi@test.com', 'phone' => '081234567890',
            'password' => 'rahasia1', 'password_confirmation' => 'rahasia1', 'role' => 'admin',
        ]);

        $res->assertRedirect(route('home'));
        $user = User::where('email', 'budi@test.com')->first();
        $this->assertSame('customer', $user->role, 'Role tidak boleh bisa diubah lewat form register');
        $this->assertNotSame('rahasia1', $user->password, 'Password harus ter-hash');
        $this->assertAuthenticatedAs($user);
    }

    public function test_register_validasi_dalam_bahasa_indonesia(): void
    {
        $res = $this->from('/register')->post('/register', ['name' => '', 'email' => 'bukan-email', 'phone' => 'abc', 'password' => '123']);

        $res->assertSessionHasErrors(['name', 'email', 'phone', 'password']);
        $this->assertStringContainsString('wajib diisi', session('errors')->first('name'));
    }

    public function test_email_tidak_boleh_duplikat(): void
    {
        $this->makeCustomer(['email' => 'dobel@test.com']);

        $this->post('/register', ['name' => 'X', 'email' => 'dobel@test.com', 'phone' => '081234567890',
            'password' => 'rahasia1', 'password_confirmation' => 'rahasia1'])->assertSessionHasErrors('email');
    }

    public function test_login_admin_diarahkan_ke_dashboard_dan_customer_ke_home(): void
    {
        $admin = $this->makeAdmin(['email' => 'a@test.com']);
        $cust = $this->makeCustomer(['email' => 'c@test.com']);

        $this->post('/login', ['email' => 'a@test.com', 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');
        $this->post('/login', ['email' => 'c@test.com', 'password' => 'password'])->assertRedirect(route('home'));
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        $this->makeCustomer(['email' => 'c@test.com']);

        $this->from('/login')->post('/login', ['email' => 'c@test.com', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_akun_yang_diarsipkan_tidak_bisa_login(): void
    {
        $this->makeCustomer(['email' => 'arsip@test.com', 'archived' => 1]);

        $this->post('/login', ['email' => 'arsip@test.com', 'password' => 'password']);
        $this->assertGuest();
    }

    public function test_logout(): void
    {
        $this->actingAs($this->makeCustomer());
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_user_login_tidak_bisa_membuka_halaman_login_lagi(): void
    {
        $this->actingAs($this->makeCustomer())->get('/login')->assertRedirect('/');
    }
}
