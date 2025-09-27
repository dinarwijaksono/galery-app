<?php

namespace Tests\Feature\Livewire\Auth;

use App\Livewire\Auth\LoginForm;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class LoginFormTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(LoginForm::class)
            ->assertStatus(200);
    }

    public function test_do_login_validate_error()
    {
        Livewire::test(LoginForm::class)
            ->call('doLogin')
            ->assertHasErrors(['email', 'password']);
    }

    public function test_do_login_but_email_empty()
    {
        Livewire::test(LoginForm::class)
            ->set('email', 'test@gmail.com')
            ->set('password', 'test1234')
            ->call('doLogin')
            ->assertHasErrors(['general' => 'Email atau password salah.']);
    }

    public function test_do_login_but_pasword_is_wrong()
    {
        $this->seed(UserSeeder::class);

        Livewire::test(LoginForm::class)
            ->set('email', 'test@gmail.com')
            ->set('password', 'rahasia')
            ->call('doLogin')
            ->assertHasErrors(['general' => 'Email atau password salah.']);
    }

    public function test_do_login_success()
    {
        $this->seed(UserSeeder::class);

        Livewire::test(LoginForm::class)
            ->set('email', 'test@gmail.com')
            ->set('password', 'test1234')
            ->call('doLogin')
            ->assertRedirect('/');
    }
}
