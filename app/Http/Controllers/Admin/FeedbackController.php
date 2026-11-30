<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Status;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        if (! in_array($status, ['pending', 'processed'])) {
            $status = 'all';
        }

        $query = Feedback::with(['user', 'status'])->latest();

        if ($status !== 'all') {
            $query->whereHas('status', fn ($q) => $q->where('name', $status));
        }

        return view('admin.feedback.index', [
            'messages' => $query->paginate(10)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function process(Feedback $feedback)
    {
        $feedback->update(['status_id' => Status::where('name', 'processed')->value('id')]);

        return back()->with('alert', 'Обращение отмечено как обработанное.');
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();

        return back()->with('alert', 'Обращение удалено.');
    }
}
