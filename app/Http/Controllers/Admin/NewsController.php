<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        if (! in_array($status, ['pending', 'approved', 'rejected'])) {
            $status = 'all';
        }

        $query = News::with(['user', 'status'])->latest();

        if ($status !== 'all') {
            $query->whereHas('status', fn ($q) => $q->where('name', $status));
        }

        return view('admin.news.index', [
            'news' => $query->paginate(10)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('news_create', $this->rules(), $this->messages());

        News::create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'content' => $data['content'],
            'image_path' => $request->hasFile('image')
                ? 'storage/'.$request->file('image')->store('news', 'public')
                : 'img/jpg/news.jpg',
            'status_id' => Status::where('name', 'approved')->value('id'),
        ]);

        return back()->with('alert', 'Новость добавлена.');
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validateWithBag('news_edit_'.$news->id, $this->rules(), $this->messages());

        $values = [
            'title' => $data['title'],
            'content' => $data['content'],
        ];

        if ($request->hasFile('image')) {
            $this->deleteImage($news->image_path);
            $values['image_path'] = 'storage/'.$request->file('image')->store('news', 'public');
        }

        $news->update($values);

        return back()->with('alert', 'Новость обновлена.');
    }

    public function destroy(News $news)
    {
        $this->deleteImage($news->image_path);
        $news->delete();

        return back()->with('alert', 'Новость удалена.');
    }

    public function approve(News $news)
    {
        $news->update(['status_id' => Status::where('name', 'approved')->value('id')]);

        return back()->with('alert', 'Новость опубликована.');
    }

    public function reject(News $news)
    {
        abort_if($news->status?->name === 'approved', 403);

        $news->update(['status_id' => Status::where('name', 'rejected')->value('id')]);

        return back()->with('alert', 'Новость отклонена.');
    }

    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, 8));
        }
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:20', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    private function messages(): array
    {
        return [
            'title.required' => 'Введите заголовок новости.',
            'title.max' => 'Заголовок не должен быть длиннее 255 символов.',
            'content.required' => 'Введите текст новости.',
            'content.min' => 'Текст слишком короткий (минимум 20 символов).',
            'content.max' => 'Текст не должен быть длиннее 10000 символов.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы изображения: JPG, PNG, WEBP.',
            'image.max' => 'Размер изображения не должен превышать 4 МБ.',
        ];
    }
}
