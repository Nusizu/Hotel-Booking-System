<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesHotelData;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use MakesHotelData, RefreshDatabase;

    private array $adminPages = ['/admin/dashboard', '/admin/hotels', '/admin/room-types', '/admin/rooms',
        '/admin/bookings', '/admin/payments', '/admin/users', '/admin/hotels/create'];

    public function test_guest_diarahkan_ke_login(): void
    {
        foreach (array_merge($this->adminPages, ['/bookings', '/profile']) as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_customer_ditolak_403_di_semua_halaman_admin(): void
    {
        $this->actingAs($this->makeCustomer());
        foreach ($this->adminPages as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_admin_dapat_membuka_semua_halaman_admin(): void
    {
        $this->actingAs($this->makeAdmin());
        foreach ($this->adminPages as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_halaman_publik_bisa_dibuka_guest(): void
    {
        $hotel = $this->makeHotel();
        $this->makeRoom($hotel);

        foreach (['/', '/hotels', '/login', '/register', '/hotels/'.$hotel->slug] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/hotels/slug-tidak-ada')->assertNotFound();
    }

    public function test_hotel_yang_diarsipkan_tidak_bisa_dibuka_publik(): void
    {
        $hotel = $this->makeHotel(['archived' => 1]);
        $this->get('/hotels/'.$hotel->slug)->assertNotFound();
    }
}
