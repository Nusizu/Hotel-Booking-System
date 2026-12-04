<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesHotelData;
use Tests\TestCase;

class SearchFilterTest extends TestCase
{
    use MakesHotelData, RefreshDatabase;

    private function names(string $url): array
    {
        return $this->get($url)->assertOk()->viewData('hotels')->pluck('name')->all();
    }

    private function seedHotels(): array
    {
        $std = $this->makeType('Standard', 2);
        $fam = $this->makeType('Family', 5);
        $a = $this->makeHotel(['name' => 'Alpha Jakarta', 'city' => 'Jakarta', 'star_rating' => 5]);
        $b = $this->makeHotel(['name' => 'Beta Bali', 'city' => 'Bali', 'star_rating' => 3]);
        $c = $this->makeHotel(['name' => 'Gamma Kosong', 'city' => 'Bali', 'star_rating' => 2]);
        $ra = $this->makeRoom($a, $std, ['room_number' => '1', 'price_per_night' => 900000, 'capacity' => 2]);
        $rb = $this->makeRoom($b, $fam, ['room_number' => '1', 'price_per_night' => 300000, 'capacity' => 5]);

        return compact('a', 'b', 'c', 'ra', 'rb', 'std', 'fam');
    }

    public function test_cari_berdasarkan_nama_dan_kota(): void
    {
        $this->seedHotels();

        $this->assertSame(['Alpha Jakarta'], $this->names('/hotels?q=alpha'));
        $this->assertEqualsCanonicalizing(['Beta Bali', 'Gamma Kosong'], $this->names('/hotels?q=bali'));
        $this->assertSame(['Beta Bali', 'Gamma Kosong'], $this->names('/hotels?city=Bali&sort=star'));
        $this->assertSame([], $this->names('/hotels?q=tidak-ada-hotel'));
    }

    public function test_filter_bintang_harga_tipe_dan_tamu(): void
    {
        $d = $this->seedHotels();

        $this->assertSame(['Alpha Jakarta'], $this->names('/hotels?star=4'));
        $this->assertSame(['Beta Bali'], $this->names('/hotels?max_price=500000'));
        $this->assertSame(['Alpha Jakarta'], $this->names('/hotels?min_price=500000'));
        $this->assertSame(['Beta Bali'], $this->names('/hotels?room_type_id='.$d['fam']->id));
        $this->assertSame(['Beta Bali'], $this->names('/hotels?guests=4'));
        $this->assertEqualsCanonicalizing(['Alpha Jakarta', 'Beta Bali'], $this->names('/hotels?guests=2'));
    }

    public function test_urutan_harga(): void
    {
        $this->seedHotels();

        $asc = $this->names('/hotels?sort=price_asc');
        $this->assertSame('Beta Bali', $asc[0]);       // 300.000
        $this->assertSame('Alpha Jakarta', $asc[1]);   // 900.000
        $this->assertSame('Gamma Kosong', end($asc));  // tanpa kamar di akhir

        $desc = $this->names('/hotels?sort=price_desc');
        $this->assertSame('Alpha Jakarta', $desc[0]);
    }

    public function test_filter_tanggal_menyembunyikan_hotel_yang_penuh(): void
    {
        $d = $this->seedHotels();
        $this->makeBooking($this->makeCustomer(), $d['rb'], '2027-03-10', '2027-03-15', 'confirmed');

        $this->assertNotContains('Beta Bali', $this->names('/hotels?check_in=2027-03-11&check_out=2027-03-12'));
        $this->assertContains('Beta Bali', $this->names('/hotels?check_in=2027-03-15&check_out=2027-03-16'));
        // tanggal tidak valid diabaikan (tidak error)
        $this->assertContains('Beta Bali', $this->names('/hotels?check_in=bukan-tanggal&check_out=2027-03-12'));
        $this->assertContains('Beta Bali', $this->names('/hotels?check_in=2027-03-12&check_out=2027-03-10'));
    }

    public function test_detail_hotel_menandai_kamar_tidak_tersedia_pada_tanggal_terpilih(): void
    {
        $d = $this->seedHotels();
        $this->makeBooking($this->makeCustomer(), $d['rb'], '2027-03-10', '2027-03-15', 'confirmed');

        $this->get("/hotels/{$d['b']->slug}?check_in=2027-03-11&check_out=2027-03-12")
            ->assertOk()->assertSee('Tidak tersedia di tanggal ini');
        $this->get("/hotels/{$d['b']->slug}?check_in=2027-03-20&check_out=2027-03-21")
            ->assertOk()->assertSee('Pesan Sekarang');
    }

    public function test_pencarian_tahan_input_berbahaya(): void
    {
        $this->seedHotels();

        $this->assertSame([], $this->names("/hotels?q=" . urlencode("' OR 1=1 --")));
        $this->get('/hotels?q=' . urlencode('%'))->assertOk(); // karakter wildcard tidak menyebabkan error
        $this->get('/hotels?q[]=a&city[]=b&star[]=1&min_price[]=1&sort=drop table')->assertStatus(200);
        $this->get('/hotels/'.$this->makeHotel()->slug.'?check_in[]=x&check_out[]=y')->assertStatus(200);
    }
}
