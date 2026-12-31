<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Dosen;
use App\Models\News;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Setting;
use App\Models\SliderImage;
use App\Models\StudentProject;
use App\Models\Testimonial;

class ProductController extends Controller
{
    /**
     * Display the public catalog page.
     */
    public function index()
    {
        $setting = Setting::getSolo();
        $sliderImages = SliderImage::latest()->get();
        $testimonials = Testimonial::latest()->get();
        $dosens = Dosen::latest()->get();
        $studentProjects = StudentProject::latest()->get();
        $products = Product::with(['category', 'images'])->latest()->take(6)->get();
        $newsItems = News::published()
            ->orderByDesc('published_at')
            ->latest()
            ->take(3)
            ->get();
        $studentsCount = $studentProjects
            ->flatMap(fn (StudentProject $project) => explode(',', $project->student_name))
            ->map(fn (string $name) => mb_strtolower(trim($name)))
            ->filter()
            ->unique()
            ->count();
        $dosensCount = $dosens->count();
        $projectsCount = $studentProjects->count();
        $productsCount = Product::count();
        $categories = Category::orderBy('name')->get();

        return view('welcome', compact(
            'setting',
            'sliderImages',
            'testimonials',
            'dosens',
            'studentProjects',
            'products',
            'newsItems',
            'categories',
            'dosensCount',
            'projectsCount',
            'productsCount',
            'studentsCount',
        ));
    }

    public function tentang()
    {
        $setting = Setting::getSolo();
        $partners = Partner::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.tentang', compact('setting', 'partners'));
    }

    public function dosen()
    {
        $setting = Setting::getSolo();
        $dosens = Dosen::latest()->get();

        return view('public.dosen', compact('setting', 'dosens'));
    }

    public function dosenDetail(string $slug)
    {
        if (ctype_digit($slug)) {
            $dosen = Dosen::findOrFail($slug);

            return redirect()->route('public.dosen.show', ['slug' => $dosen->slug], 301);
        }

        $matchedDosen = Dosen::query()
            ->get(['id', 'name'])
            ->first(fn (Dosen $candidate): bool => $candidate->slug === $slug);

        abort_if($matchedDosen === null, 404);

        $dosen = Dosen::findOrFail($matchedDosen->id);
        $setting = Setting::getSolo();

        return view('public.dosen.show', compact('setting', 'dosen'));
    }

    public function studentProjects()
    {
        $setting = Setting::getSolo();
        $studentProjects = StudentProject::latest()->get();

        return view('public.projects', compact('setting', 'studentProjects'));
    }

    public function studentProjectDetail(StudentProject $studentProject)
    {
        $setting = Setting::getSolo();

        return view('public.projects.show', compact('setting', 'studentProject'));
    }

    public function tefa()
    {
        $setting = Setting::getSolo();
        $sliderImages = SliderImage::latest()->get();
        $categories = Category::withCount('products')->orderBy('name')->get();
        $products = Product::with(['category', 'images'])->latest()->get();

        return view('public.tefa', compact('setting', 'sliderImages', 'categories', 'products'));
    }

    public function tefaDetail(Product $product)
    {
        $setting = Setting::getSolo();
        $product->load(['category', 'images']);
        $whatsappNumber = preg_replace('/\D+/', '', (string) $setting->tefa_whatsapp_number);
        $relatedProducts = $product->category
            ->products()
            ->with(['category', 'images'])
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('public.tefa.show', compact('setting', 'product', 'relatedProducts', 'whatsappNumber'));
    }
}
