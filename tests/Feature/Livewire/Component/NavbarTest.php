<?php

namespace Tests\Feature\Livewire\Component;

use App\Livewire\Component\Navbar;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;
use Tests\TestCase;

class NavbarTest extends TestCase
{
    public function test_renders_successfully()
    {
        $this->seed(UserSeeder::class);
        $user = User::first();

        $this->actingAs($user);

        Livewire::test(Navbar::class)
            ->assertStatus(200);
    }

    public function test_logout_success()
    {
        $this->seed(UserSeeder::class);
        $user = User::first();

        Auth::login($user);

        Livewire::test(Navbar::class)
            ->call('doLogout')
            ->assertRedirect('/login');
    }
}
