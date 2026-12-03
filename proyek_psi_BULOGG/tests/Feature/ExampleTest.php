<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Test root URL redirects to login for unauthenticated visitors.
     */
    public function test_root_redirects_to_login()
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    /**
     * Test login page loads successfully.
     */
    public function test_login_page_renders_successfully()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Login ke Akun Anda');
        $response->assertSee('Sistem Informasi Traceability Distribusi Beras');
        $response->assertSee('Perum BULOG Parepare');
    }
}
