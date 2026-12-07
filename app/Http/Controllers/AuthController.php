<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validateWithBag('register', [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', 'regex:/^[!-~]+$/', Password::min(8)->letters()->numbers()],
        ], [
            'name.required' => 'Введите имя.',
            'name.max' => 'Имя не должно быть длиннее 100 символов.',
            'email.required' => 'Введите адрес почты.',
            'email.email' => 'Введите корректный адрес почты.',
            'email.max' => 'Адрес почты слишком длинный.',
            'email.unique' => 'Пользователь с такой почтой уже зарегистрирован.',
            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен быть не короче 8 символов.',
            'password.letters' => 'Пароль должен содержать хотя бы одну букву.',
            'password.numbers' => 'Пароль должен содержать хотя бы одну цифру.',
            'password.regex' => 'Пароль должен состоять из латинских букв, цифр и символов, без русских букв и пробелов.',
            'password.confirmed' => 'Пароли не совпадают.',
        ]);

        $user = User::create([
            'role_id' => Role::where('name', 'user')->value('id'),
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->back();
    }

    public function login(Request $request)
    {
        $credentials = $request->validateWithBag('login', [
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Введите адрес почты.',
            'email.email' => 'Введите корректный адрес почты.',
            'password.required' => 'Введите пароль.',
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Неверная почта или пароль.'], 'login')
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($request->user()->role?->name === 'admin') {
            return redirect()->route('admin.news.index');
        }

        return redirect()->back();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
