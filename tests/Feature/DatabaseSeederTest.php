<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_seeder_creates_catalog_without_a_static_demo_account(): void
    {
        config(['services.admin.password' => null]);

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('games', ['slug' => 'mobile-legends']);
        $this->assertDatabaseHas('topup_packages', [
            'name' => '86 Diamonds',
            'stock' => 100,
        ]);
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }

    public function test_default_seeder_creates_admin_only_when_a_password_is_configured(): void
    {
        config([
            'services.admin.email' => 'admin@example.test',
            'services.admin.password' => 'test-admin-password',
        ]);

        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@example.test')->firstOrFail();

        $this->assertTrue($admin->is_admin);
        $this->assertTrue(password_verify('test-admin-password', $admin->password));
    }
}
