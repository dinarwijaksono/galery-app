<?php

namespace Tests\Feature\Livewire\Auth;

use App\Livewire\Auth\RegisterForm;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class RegisterFormTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(RegisterForm::class)
            ->assertStatus(200);
    }

    public function test_register_error_validate()
    {
        Livewire::test(RegisterForm::class)
            ->call('doRegister')
            ->assertHasErrors([
                'name',
                'email',
                'password',
                'confirmPassword'
            ]);

        Livewire::test(RegisterForm::class)
            ->set('name', 'test')
            ->set('email', 'test@gmail.com')
            ->set('password', 'tes')
            ->set('confirmPassword', 'tes')
            ->call('doRegister')
            ->assertHasErrors([
                'password'
            ]);

        Livewire::test(RegisterForm::class)
            ->set('name', 'test')
            ->set('email', 'test@gmail.com')
            ->set('password', 'example1234')
            ->set('confirmPassword', 'test1234')
            ->call('doRegister')
            ->assertHasErrors([
                'confirmPassword'
            ]);

        $this->seed(UserSeeder::class);

        Livewire::test(RegisterForm::class)
            ->set('name', 'test')
            ->set('email', 'test@gmail.com')
            ->set('password', 'test1234')
            ->set('confirmPassword', 'test1234')
            ->call('doRegister')
            ->assertHasErrors([
                'email'
            ]);
    }

    public function test_register_success()
    {
        Livewire::test(RegisterForm::class)
            ->set('name', 'test')
            ->set('email', 'test@gmail.com')
            ->set('password', 'test1234')
            ->set('confirmPassword', 'test1234')
            ->call('doRegister');

        $this->assertDatabaseHas('users', [
            'name' => 'test',
            'email' => 'test@gmail.com'
        ]);

        $this->assertTrue(Hash::check('test1234', User::where('email', 'test@gmail.com')->first()->password));
    }
}
