<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone'    => [
                'nullable',
                'string',
                'regex:/^(\+7|8)[\s\-]?\(?\d{3}\)?[\s\-]?\d{3}[\s\-]?\d{2}[\s\-]?\d{2}$/',
            ],
        ], [
            'name.required'     => 'Введите ваше имя.',
            'name.max'          => 'Имя не должно превышать 100 символов.',
            'email.required'    => 'Введите адрес электронной почты.',
            'email.email'       => 'Некорректный формат email.',
            'email.unique'      => 'Этот email уже зарегистрирован.',
            'password.required' => 'Введите пароль.',
            'password.min'      => 'Пароль должен содержать не менее 8 символов.',
            'password.confirmed'=> 'Пароли не совпадают.',
            'phone.regex'       => 'Введите номер в формате +7 (999) 999-99-99 или 8 999 999-99-99.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'role'     => 'user',
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Добро пожаловать, ' . $user->name . '!');
    }
}
