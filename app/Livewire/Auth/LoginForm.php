<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class LoginForm extends Component
{
    public $email;
    public $password;

    public function getRules()
    {
        return [
            'email' => 'required',
            'password' => 'required'
        ];
    }

    public function doLogin()
    {
        $this->validate();

        $user = User::where('email', $this->email)->first();

        if (!$user) {
            $this->addError('general', 'Email atau password salah.');

            $this->password = '';
            return back();
        }

        if (!Hash::check($this->password, $user->password)) {
            $this->addError('general', 'Email atau password salah.');

            $this->password = '';
            return back();
        };

        Auth::login($user, true);

        return redirect('/');
    }

    public function render()
    {
        return view('livewire.auth.login-form');
    }
}
