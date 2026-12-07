<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\GalleryRequest;
use App\Models\News;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role');

        if (! in_array($role, ['admin', 'user'])) {
            $role = 'all';
        }

        $query = User::with('role')->latest();

        if ($role !== 'all') {
            $query->whereHas('role', fn ($q) => $q->where('name', $role));
        }

        return view('admin.users.index', [
            'users' => $query->paginate(10)->withQueryString(),
            'role' => $role,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('user_create', [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'regex:/^[!-~]+$/', Password::min(8)->letters()->numbers()],
            'role' => ['required', 'in:user,admin'],
        ], [
            'name.required' => 'Введите имя.',
            'name.max' => 'Имя не должно быть длиннее 100 символов.',
            'email.required' => 'Введите адрес почты.',
            'email.email' => 'Введите корректный адрес почты.',
            'email.unique' => 'Пользователь с такой почтой уже зарегистрирован.',
            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен быть не короче 8 символов.',
            'password.letters' => 'Пароль должен содержать хотя бы одну букву.',
            'password.numbers' => 'Пароль должен содержать хотя бы одну цифру.',
            'password.regex' => 'Пароль должен состоять из латинских букв, цифр и символов, без русских букв и пробелов.',
            'role.in' => 'Выберите роль из списка.',
        ]);

        User::create([
            'role_id' => Role::where('name', $data['role'])->value('id'),
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        return back()->with('alert', 'Пользователь создан.');
    }

    public function destroy(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403);
        abort_if($user->role?->name === 'admin', 403);

        DB::transaction(function () use ($user) {
            $user->favoriteCities()->detach();

            foreach ([News::class, Feedback::class, GalleryRequest::class] as $model) {
                $model::where('user_id', $user->id)->update([
                    'user_id' => null,
                    'name' => $user->name,
                    'email' => $user->email,
                ]);
            }

            $user->delete();
        });

        return back()->with('alert', 'Пользователь удалён.');
    }
}
