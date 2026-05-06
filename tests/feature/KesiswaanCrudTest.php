<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

class KesiswaanCrudTest extends CIUnitTestCase
{
    use FeatureTestTrait;
    use DatabaseTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function testIndexShowsSiswaList()
    {
        $result = $this->get('/kesiswaan');
        $result->assertStatus(200);
        $result->assertSee('Direktori Siswa');
    }

    public function testStoreCreatesSiswaAndRedirects()
    {
        $data = [
            'nis'          => '2026' . rand(1000, 9999),
            'nama_lengkap' => 'Unit Test User'
        ];

        // Melewati filter CSRF untuk testing
        $result = $this->withSession()->post('/kesiswaan/store', $data);
        
        $result->assertRedirectTo('/kesiswaan');
        $this->seeInDatabase('siswa', ['nama_lengkap' => 'Unit Test User']);
    }
}