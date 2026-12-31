<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Setting;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $setting = Setting::getSolo();
        $newsItems = News::published()
            ->orderByDesc('published_at')
            ->latest()
            ->paginate(9);

        return view('public.news.index', compact('setting', 'newsItems'));
    }

    public function show(string $slug): View
    {
        $setting = Setting::getSolo();
        $news = News::published()
            ->where('slug', $slug)
            ->firstOrFail();
        $relatedNews = News::published()
            ->where('id', '<>', $news->id)
            ->orderByDesc('published_at')
            ->latest()
            ->take(3)
            ->get();

        return view('public.news.show', compact('setting', 'news', 'relatedNews'));
    }
}
