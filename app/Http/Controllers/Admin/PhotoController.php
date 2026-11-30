<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryRequest;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        if (! in_array($status, ['pending', 'approved', 'rejected'])) {
            $status = 'all';
        }

        $query = GalleryRequest::with(['user', 'status'])->latest();

        if ($status !== 'all') {
            $query->whereHas('status', fn ($q) => $q->where('name', $status));
        }

        return view('admin.photos.index', [
            'photos' => $query->paginate(10)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function store(Request $request)
    {
        $request->validateWithBag('photo_create', [
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'photo.required' => 'Выберите фотографию.',
            'photo.image' => 'Файл должен быть изображением.',
            'photo.mimes' => 'Допустимые форматы: JPG, PNG, WEBP.',
            'photo.max' => 'Размер фотографии не должен превышать 5 МБ.',
        ]);

        GalleryRequest::create([
            'user_id' => $request->user()->id,
            'image_path' => 'storage/'.$request->file('photo')->store('gallery', 'public'),
            'status_id' => Status::where('name', 'approved')->value('id'),
        ]);

        return back()->with('alert', 'Фотография добавлена в галерею.');
    }

    public function approve(GalleryRequest $photo)
    {
        $photo->update(['status_id' => Status::where('name', 'approved')->value('id')]);

        return back()->with('alert', 'Фотография опубликована.');
    }

    public function reject(GalleryRequest $photo)
    {
        abort_if($photo->status?->name === 'approved', 403);

        $photo->update(['status_id' => Status::where('name', 'rejected')->value('id')]);

        return back()->with('alert', 'Фотография отклонена.');
    }

    public function destroy(GalleryRequest $photo)
    {
        abort_if($photo->status?->name === 'pending', 403);

        if (str_starts_with($photo->image_path, 'storage/')) {
            Storage::disk('public')->delete(substr($photo->image_path, 8));
        }

        $photo->delete();

        return back()->with('alert', 'Фотография удалена.');
    }
}
