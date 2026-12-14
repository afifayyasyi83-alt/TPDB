<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRateLimitingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_is_limited_after_five_attempts_for_the_same_email_and_ip(): void
    {
        $credentials = [
            'email' => 'admin@example.test',
            'password' => 'wrong-password',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('admin.login.store'), $credentials)->assertRedirect();
        }

        $this->post(route('admin.login.store'), $credentials)
            ->assertTooManyRequests();
    }

    public function test_customer_login_is_limited_after_five_attempts_for_the_same_email_and_ip(): void
    {
        $credentials = [
            'email' => 'customer@example.test',
            'password' => 'wrong-password',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('customer.login.store'), $credentials)->assertRedirect();
        }

        $this->post(route('customer.login.store'), $credentials)
            ->assertTooManyRequests();
    }
}
