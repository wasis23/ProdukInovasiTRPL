<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Dosen;
use App\Models\News;
use App\Models\Partner;
use App\Models\Product;
use App\Models\SliderImage;
use App\Models\StudentProject;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DevToolsController extends Controller
{
    public function index(): View
    {

        $dbConnected = true;
        $dbName = config('database.connections.' . config('database.default') . '.database');

        try {
            DB::connection()->getPdo();
        } catch (\Throwable) {
            $dbConnected = false;
        }

        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug'),
            'app_url' => config('app.url'),
            'db_driver' => config('database.default'),
            'db_name' => $dbName,
            'db_connected' => $dbConnected,
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
            'queue_driver' => config('queue.default'),
            'storage_linked' => file_exists(public_path('storage')),
        ];

        $tableCounts = [
            'Users' => User::count(),
            'Products (Tefa)' => Product::count(),
            'Categories' => Category::count(),
            'Student Projects' => StudentProject::count(),
            'News' => News::count(),
            'Dosens' => Dosen::count(),
            'Slider Images' => SliderImage::count(),
            'Partners' => Partner::count(),
            'Testimonials' => Testimonial::count(),
        ];

        $logPath = storage_path('logs/laravel.log');
        $logLines = [];
        $logSize = 0;

        if (File::exists($logPath)) {
            $logSize = round(File::size($logPath) / 1024, 2);
            $content = File::get($logPath);
            $allLines = explode("\n", trim($content));
            $logLines = array_slice($allLines, -120);
        }

        $routes = collect(Route::getRoutes())
            ->map(fn ($route) => [
                'methods' => implode('|', array_diff($route->methods(), ['HEAD'])),
                'uri' => $route->uri(),
                'name' => $route->getName() ?? '-',
                'action' => $route->getActionName(),
            ])
            ->filter(fn ($r) => ! str_starts_with($r['uri'], '_'))
            ->values();

        $tefaProducts = Product::with('category')->latest()->get();
        $categories = Category::orderBy('name')->get(['id', 'name']);
        $dosens = Dosen::latest()->get(['id', 'name', 'nidn', 'jabatan', 'email', 'user_id']);
        $newsList = News::latest()->get(['id', 'title', 'category', 'is_published', 'published_at', 'slug']);
        $allUsers = User::orderBy('role')->orderBy('name')->get(['id', 'name', 'email', 'role']);

        return view('dev-tools.index', compact(
            'systemInfo',
            'tableCounts',
            'logLines',
            'logSize',
            'routes',
            'tefaProducts',
            'categories',
            'dosens',
            'newsList',
            'allUsers'
        ));
    }

    public function storeTefa(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'youtube_url' => ['required', 'url', 'max:500'],
            'live_preview_url' => ['nullable', 'url', 'max:500'],
            'description' => ['required', 'string'],
        ]);

        $slug = Str::slug($validated['title']);
        if (Product::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        Product::create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'youtube_url' => $validated['youtube_url'],
            'live_preview_url' => $validated['live_preview_url'] ?? null,
            'description' => nl2br(e($validated['description'])),
        ]);

        return back()->with('status', "Produk Tefa \"{$validated['title']}\" berhasil ditambahkan!");
    }

    public function storeNews(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($validated['title']);
        if (News::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        News::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'content' => nl2br(e($validated['content'])),
            'is_published' => (bool) ($validated['is_published'] ?? true),
            'published_at' => now(),
        ]);

        return back()->with('status', "Berita \"{$validated['title']}\" berhasil ditambahkan!");
    }

    public function impersonate(User $user): RedirectResponse
    {
        if (! session()->has('impersonator_id')) {
            session(['impersonator_id' => Auth::id()]);
        }

        Auth::login($user);

        return back()->with('status', "Berhasil masuk sebagai {$user->name} ({$user->email} · {$user->role}).");
    }

    public function stopImpersonate(): RedirectResponse
    {
        $originalId = session()->pull('impersonator_id');

        if ($originalId && ($originalUser = User::find($originalId))) {
            Auth::login($originalUser);

            return back()->with('status', "Kembali ke akun asli: {$originalUser->name}.");
        }

        return back();
    }

    public function storeDosen(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nidn' => ['nullable', 'string', 'max:100'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $email = filled($validated['email'] ?? null)
            ? strtolower(trim($validated['email']))
            : Str::slug($validated['name']) . '@trpl.ac.id';

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $validated['name'],
                'password' => Hash::make($validated['password'] ?: 'password'),
                'role' => User::ROLE_DOSEN,
            ]
        );

        Dosen::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'nidn' => $validated['nidn'] ?? null,
            'jabatan' => $validated['jabatan'] ?? null,
            'email' => $email,
        ]);

        return back()->with('status', "Dosen \"{$validated['name']}\" berhasil ditambahkan! Akun login: {$email}");
    }

    public function runAction(Request $request): RedirectResponse
    {

        $action = $request->string('action')->toString();

        $allowed = [
            'optimize_clear' => ['cmd' => 'optimize:clear', 'label' => 'Semua cache (config, route, view, app) berhasil dibersihkan.'],
            'view_clear' => ['cmd' => 'view:clear', 'label' => 'Compiled views berhasil dibersihkan.'],
            'route_clear' => ['cmd' => 'route:clear', 'label' => 'Route cache berhasil dibersihkan.'],
            'config_clear' => ['cmd' => 'config:clear', 'label' => 'Config cache berhasil dibersihkan.'],
            'migrate' => ['cmd' => 'migrate', 'params' => ['--force' => true], 'label' => 'Database migration berhasil dijalankan.'],
            'storage_link' => ['cmd' => 'storage:link', 'label' => 'Storage symlink berhasil dibuat/diperiksa.'],
        ];

        if ($action === 'clear_log') {
            $logPath = storage_path('logs/laravel.log');
            if (File::exists($logPath)) {
                File::put($logPath, '');
            }

            return back()->with('status', 'File laravel.log berhasil dikosongkan.');
        }

        if (! array_key_exists($action, $allowed)) {
            return back()->with('error', 'Aksi tidak dikenal.');
        }

        $config = $allowed[$action];
        Artisan::call($config['cmd'], $config['params'] ?? []);

        return back()->with('status', $config['label'] . "\n" . trim(Artisan::output()));
    }
}
