<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Status;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        return view('news.index', [
            'news' => News::approved()->latest()->paginate(6),
        ]);
    }

    public function show(News $news)
    {
        abort_unless($news->status?->name === 'approved', 404);

        return view('news.show', ['news' => $news]);
    }

    public function create()
    {
        return view('news.suggest');
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validateWithBag('news', [
            'name' => [$user ? 'nullable' : 'required', 'string', 'max:100'],
            'email' => [$user ? 'nullable' : 'required', 'email', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:20', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'name.required' => 'Введите ваше имя.',
            'name.max' => 'Имя не должно быть длиннее 100 символов.',
            'email.required' => 'Введите адрес почты.',
            'email.email' => 'Введите корректный адрес почты.',
            'title.required' => 'Введите заголовок новости.',
            'title.max' => 'Заголовок не должен быть длиннее 255 символов.',
            'content.required' => 'Введите описание новости.',
            'content.min' => 'Описание слишком короткое (минимум 20 символов).',
            'content.max' => 'Описание не должно быть длиннее 10000 символов.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы изображения: JPG, PNG, WEBP.',
            'image.max' => 'Размер изображения не должен превышать 4 МБ.',
        ]);

        $imagePath = 'img/jpg/news.jpg';

        if ($request->hasFile('image')) {
            $imagePath = 'storage/'.$request->file('image')->store('news', 'public');
        }

        News::create([
            'user_id' => $user?->id,
            'name' => $user ? null : $data['name'],
            'email' => $user ? null : $data['email'],
            'title' => $data['title'],
            'content' => $data['content'],
            'image_path' => $imagePath,
            'status_id' => Status::where('name', 'pending')->value('id'),
        ]);

        return redirect()->route('news.suggest')
            ->with('alert', 'Новость отправлена на рассмотрение администратору.');
    }
}
