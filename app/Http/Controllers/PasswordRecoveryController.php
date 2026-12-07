<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class PasswordRecoveryController extends Controller
{
    public function sendCode(Request $request)
    {
        $data = $request->validateWithBag('forgot', [
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Введите адрес почты.',
            'email.email' => 'Введите корректный адрес почты.',
        ]);

        $email = $data['email'];

        if (User::where('email', $email)->exists()) {
            $code = (string) random_int(100000, 999999);
            \Log::info('Код восстановления: '.$code);

            Cache::put('recovery_code:'.$email, Hash::make($code), now()->addMinutes(10));
            Cache::forget('recovery_attempts:'.$email);

            $text = "Код восстановления пароля MixedWeather:\n\n{$code}\n\nКод действует 10 минут. Если вы не запрашивали восстановление, просто проигнорируйте это письмо.";

            Mail::raw($text, function ($message) use ($email) {
                $message->to($email)->subject('Код восстановления пароля MixedWeather');
            });
        }

        $request->session()->put('recovery_email', $email);

        return back()->with('auth_modal', 'code');
    }

    public function verifyCode(Request $request)
    {
        $email = $request->session()->get('recovery_email');

        if (! $email) {
            return back()->withErrors(['email' => 'Сначала введите адрес почты.'], 'forgot');
        }

        $request->validateWithBag('code', [
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Введите код из письма.',
            'code.digits' => 'Код состоит из 6 цифр.',
        ]);

        $codeKey = 'recovery_code:'.$email;
        $attemptsKey = 'recovery_attempts:'.$email;
        $hash = Cache::get($codeKey);

        if (! $hash || Cache::get($attemptsKey, 0) >= 5) {
            Cache::forget($codeKey);

            return back()->withErrors(['code' => 'Код недействителен или истёк. Запросите новый.'], 'code');
        }

        if (! Hash::check($request->input('code'), $hash)) {
            Cache::add($attemptsKey, 0, now()->addMinutes(10));
            $left = 5 - Cache::increment($attemptsKey);

            if ($left <= 0) {
                Cache::forget($codeKey);

                return back()->withErrors(['code' => 'Неверный код. Попытки закончились, запросите новый код.'], 'code');
            }

            return back()->withErrors(['code' => "Неверный код. Осталось попыток: {$left}."], 'code');
        }

        Cache::forget($codeKey);
        Cache::forget($attemptsKey);
        $request->session()->put('recovery_verified', $email);

        return back()->with('auth_modal', 'reset');
    }

    public function reset(Request $request)
    {
        $email = $request->session()->get('recovery_verified');

        if (! $email) {
            return back()->withErrors(['email' => 'Сначала подтвердите почту кодом.'], 'forgot');
        }

        $data = $request->validateWithBag('reset', [
            'password' => ['required', 'string', 'confirmed', 'regex:/^[!-~]+$/', Password::min(8)->letters()->numbers()],
        ], [
            'password.required' => 'Введите новый пароль.',
            'password.min' => 'Пароль должен быть не короче 8 символов.',
            'password.letters' => 'Пароль должен содержать хотя бы одну букву.',
            'password.numbers' => 'Пароль должен содержать хотя бы одну цифру.',
            'password.regex' => 'Пароль должен состоять из латинских букв, цифр и символов, без русских букв и пробелов.',
            'password.confirmed' => 'Пароли не совпадают.',
        ]);

        $user = User::where('email', $email)->first();

        if (! $user) {
            return back()->withErrors(['email' => 'Пользователь не найден.'], 'forgot');
        }

        $user->update(['password' => $data['password']]);

        $request->session()->forget(['recovery_email', 'recovery_verified']);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->back();
    }
}
