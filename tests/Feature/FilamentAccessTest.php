<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilamentAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_whitelisted_admin_emails_can_access_admin_panel(): void
    {
        $otista = User::factory()->create(['email' => 'otista@gmail.com']);
        $rsudOtista = User::factory()->create(['email' => 'RSUDOTISTA@gmail.com']);

        $this->actingAs($otista)->get('/admin')->assertOk();
        $this->actingAs($rsudOtista)->get('/admin')->assertOk();
    }

    public function test_non_whitelisted_user_cannot_access_admin_panel(): void
    {
        $regularUser = User::factory()->create(['email' => 'user@example.com']);

        $this->actingAs($regularUser)->get('/admin')->assertForbidden();
    }
}
