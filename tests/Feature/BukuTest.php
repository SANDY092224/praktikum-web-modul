<?php

namespace Tests\Feature;

use Tests\TestCase;

class BukuTest extends TestCase
{
    public function test_bk004_appears_in_the_book_list(): void
    {
        $this->get('/buku')
            ->assertOk()
            ->assertSeeText('BK004')
            ->assertSeeText('Basis Data MySQL');
    }

    public function test_bk004_can_be_found_by_title_search(): void
    {
        $this->get('/buku?cari=MySQL')
            ->assertOk()
            ->assertSeeText('BK004')
            ->assertSeeText('Basis Data MySQL')
            ->assertDontSeeText('BK001')
            ->assertDontSeeText('BK002')
            ->assertDontSeeText('BK003');
    }

    public function test_bk004_detail_shows_its_code_and_title(): void
    {
        $this->get('/buku/BK004')
            ->assertOk()
            ->assertSeeText('BK004')
            ->assertSeeText('Basis Data MySQL');
    }

    public function test_unknown_book_returns_404(): void
    {
        $this->get('/buku/BK999')->assertNotFound();
    }

    public function test_search_without_matches_shows_empty_state(): void
    {
        $this->get('/buku?cari=TidakAda')
            ->assertOk()
            ->assertSeeText('Data buku tidak ditemukan.');
    }
}
