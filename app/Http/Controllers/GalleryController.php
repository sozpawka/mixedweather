<?php

namespace App\Http\Controllers;

use App\Models\GalleryRequest;
use App\Models\Status;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validateWithBag('gallery', [
            'name' => [$user ? 'nullable' : 'required', 'string', 'max:100'],
            'email' => [$user ? 'nullable' : 'required', 'email', 'max:255'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Введите, как к вам обращаться.',
            'name.max' => 'Имя не должно быть длиннее 100 символов.',
            'email.required' => 'Введите адрес почты.',
            'email.email' => 'Введите корректный адрес почты.',
            'photo.required' => 'Выберите фотографию.',
            'photo.image' => 'Файл должен быть изображением.',
            'photo.mimes' => 'Допустимые форматы: JPG, PNG, WEBP.',
            'photo.max' => 'Размер фотографии не должен превышать 5 МБ.',
        ]);

        GalleryRequest::create([
            'user_id' => $user?->id,
            'name' => $user ? null : $data['name'],
            'email' => $user ? null : $data['email'],
            'image_path' => 'storage/'.$request->file('photo')->store('gallery', 'public'),
            'status_id' => Status::where('name', 'pending')->value('id'),
        ]);

        return back()->with('alert', 'Фотография отправлена на рассмотрение.');
    }
}
