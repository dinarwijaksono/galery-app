<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class RegisterForm extends Component
{
    public $name;
    public $email;
    public $password;
    public $confirmPassword;

    public function rules()
    {
        return [
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'password' => 'required|min:4',
            'confirmPassword' => 'required|same:password'
        ];
    }

    public function doRegister()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password)
        ]);

        $this->password = '';
        $this->confirmPassword = '';

        session()->flash('success', 'Email berhasil dibuat.');

        return back();
    }

    public function render()
    {
        return view('livewire.auth.register-form');
    }
}
