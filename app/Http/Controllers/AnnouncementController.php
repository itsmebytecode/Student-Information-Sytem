<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->get('category');

        $query = Announcement::active()
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at');

        if ($category && in_array($category, ['academic', 'financial', 'general', 'emergency'])) {
            $query->where('category', $category);
        }

        $announcements = $query->paginate(12)->withQueryString();
        $categories    = ['academic', 'financial', 'general', 'emergency'];

        return view('announcements.index', compact('announcements', 'category', 'categories'));
    }

    public function show(Announcement $announcement): View
    {
        abort_if(
            ! $announcement->published_at
            || $announcement->published_at->isFuture()
            || ($announcement->expires_at && $announcement->expires_at->isPast()),
            404
        );

        return view('announcements.show', compact('announcement'));
    }
}
