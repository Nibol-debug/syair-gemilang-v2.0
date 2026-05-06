<?php
namespace Tests;
use CodeIgniter\Test\CIUnitTestCase;

class AuthTest extends CIUnitTestCase {
    public function testPasswordHashing() {
        $password = "RGI_Jaya_34";
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $this->assertTrue(password_verify($password, $hash));
    }
}