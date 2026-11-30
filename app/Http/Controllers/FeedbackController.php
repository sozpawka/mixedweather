<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Status;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validateWithBag('feedback', [
            'name' => [$user ? 'nullable' : 'required', 'string', 'max:100'],
            'email' => [$user ? 'nullable' : 'required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:5', 'max:5000'],
        ], [
            'name.required' => 'Введите ваше имя.',
            'name.max' => 'Имя не должно быть длиннее 100 символов.',
            'email.required' => 'Введите адрес почты.',
            'email.email' => 'Введите корректный адрес почты.',
            'subject.required' => 'Укажите тему обращения.',
            'subject.max' => 'Тема не должна быть длиннее 255 символов.',
            'message.required' => 'Введите текст сообщения.',
            'message.min' => 'Сообщение слишком короткое.',
            'message.max' => 'Сообщение не должно быть длиннее 5000 символов.',
        ]);

        Feedback::create([
            'user_id' => $user?->id,
            'name' => $user ? null : $data['name'],
            'email' => $user ? null : $data['email'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status_id' => Status::where('name', 'pending')->value('id'),
        ]);

        return back()
            ->with('alert', 'Ваше сообщение отправлено.')
            ->withFragment('feedback');
    }
}
