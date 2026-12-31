<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TRPL Dev Tools · Developer Console</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        code, pre { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; }
    </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased" x-data="{ tab: 'overview', routeSearch: '', tefaSearch: '', userSearch: '' }">
    {{-- TOP NAVBAR --}}
    <header class="sticky top-0 z-40 border-b border-slate-800/80 bg-slate-950/90 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <div class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 font-mono text-sm font-black text-white shadow-lg shadow-cyan-500/20">
                    &lt;/&gt;
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold tracking-tight text-white">TRPL Dev Tools</span>
                        <span class="rounded-full bg-cyan-500/15 px-2 py-0.5 font-mono text-[10px] font-bold text-cyan-400 ring-1 ring-cyan-500/30">
                            {{ strtoupper($systemInfo['app_env']) }}
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-400">Developer Console · Terpisah dari Panel Admin</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <span class="hidden rounded-lg border border-slate-800 bg-slate-900 px-3 py-1.5 text-xs text-slate-300 sm:inline-flex">
                    Login: <strong class="ml-1 text-cyan-400">{{ auth()->user()->name }}</strong>
                    <span class="ml-1.5 text-slate-500">({{ auth()->user()->role }})</span>
                </span>
                @if(session()->has('impersonator_id'))
                    <form method="POST" action="{{ route('dev-tools.stop-impersonate') }}">
                        @csrf
                        <button type="submit" class="rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-bold text-slate-950 transition hover:bg-amber-400">
                            Kembali ke Akun Asli
                        </button>
                    </form>
                @endif
                <a href="{{ url('/admin') }}" class="rounded-lg border border-slate-800 bg-slate-900 px-3 py-1.5 text-xs font-semibold text-slate-300 transition hover:border-slate-700 hover:text-white">
                    ← Panel Admin
                </a>
                <a href="{{ url('/') }}" target="_blank" class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-slate-200 transition hover:bg-slate-700">
                    Website Publik ↗
                </a>
            </div>
        </div>

        {{-- TABS --}}
        <div class="mx-auto flex max-w-7xl gap-1 overflow-x-auto px-4 sm:px-6 lg:px-8">
            <button @click="tab = 'overview'" :class="tab === 'overview' ? 'border-cyan-400 text-cyan-400' : 'border-transparent text-slate-400 hover:text-slate-200'" class="border-b-2 px-4 py-2.5 text-xs font-bold uppercase tracking-wider transition">
                System &amp; Artisan
            </button>
            <button @click="tab = 'tefa'" :class="tab === 'tefa' ? 'border-cyan-400 text-cyan-400' : 'border-transparent text-slate-400 hover:text-slate-200'" class="border-b-2 px-4 py-2.5 text-xs font-bold uppercase tracking-wider transition">
                Produk Tefa ({{ $tefaProducts->count() }})
            </button>
            <button @click="tab = 'dosen'" :class="tab === 'dosen' ? 'border-cyan-400 text-cyan-400' : 'border-transparent text-slate-400 hover:text-slate-200'" class="border-b-2 px-4 py-2.5 text-xs font-bold uppercase tracking-wider transition">
                Tambah Dosen ({{ $dosens->count() }})
            </button>
            <button @click="tab = 'news'" :class="tab === 'news' ? 'border-cyan-400 text-cyan-400' : 'border-transparent text-slate-400 hover:text-slate-200'" class="border-b-2 px-4 py-2.5 text-xs font-bold uppercase tracking-wider transition">
                Berita ({{ $newsList->count() }})
            </button>
            <button @click="tab = 'users'" :class="tab === 'users' ? 'border-cyan-400 text-cyan-400' : 'border-transparent text-slate-400 hover:text-slate-200'" class="border-b-2 px-4 py-2.5 text-xs font-bold uppercase tracking-wider transition">
                Switch Akun ({{ $allUsers->count() }})
            </button>
            <button @click="tab = 'logs'" :class="tab === 'logs' ? 'border-cyan-400 text-cyan-400' : 'border-transparent text-slate-400 hover:text-slate-200'" class="border-b-2 px-4 py-2.5 text-xs font-bold uppercase tracking-wider transition">
                Laravel Logs ({{ $logSize }} KB)
            </button>
            <button @click="tab = 'routes'" :class="tab === 'routes' ? 'border-cyan-400 text-cyan-400' : 'border-transparent text-slate-400 hover:text-slate-200'" class="border-b-2 px-4 py-2.5 text-xs font-bold uppercase tracking-wider transition">
                Routes ({{ $routes->count() }})
            </button>
        </div>
    </header>

    <main class="mx-auto max-w-7xl space-y-6 px-4 py-7 sm:px-6 lg:px-8">
        @if(session('status'))
            <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-xs text-emerald-300">
                <pre class="whitespace-pre-wrap font-mono">{{ session('status') }}</pre>
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-xs text-rose-300">
                {{ session('error') }}
            </div>
        @endif

        {{-- TAB 1: OVERVIEW & ARTISAN --}}
        <div x-show="tab === 'overview'" class="space-y-6">
            {{-- ARTISAN QUICK ACTIONS --}}
            <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Artisan Quick Actions</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach([
                        ['action' => 'optimize_clear', 'title' => 'Clear All Cache', 'desc' => 'Jalankan optimize:clear (config, route, view, cache)', 'color' => 'cyan'],
                        ['action' => 'view_clear', 'title' => 'Clear Compiled Views', 'desc' => 'Bersihkan cache Blade views (view:clear)', 'color' => 'blue'],
                        ['action' => 'route_clear', 'title' => 'Clear Route Cache', 'desc' => 'Bersihkan cache route (route:clear)', 'color' => 'indigo'],
                        ['action' => 'config_clear', 'title' => 'Clear Config Cache', 'desc' => 'Bersihkan cache konfigurasi (config:clear)', 'color' => 'violet'],
                        ['action' => 'migrate', 'title' => 'Run Migrations', 'desc' => 'Jalankan php artisan migrate --force', 'color' => 'emerald'],
                        ['action' => 'storage_link', 'title' => 'Storage Symlink', 'desc' => 'Buat/periksa public/storage symlink', 'color' => 'amber'],
                    ] as $btn)
                        <form method="POST" action="{{ route('dev-tools.action') }}">
                            @csrf
                            <input type="hidden" name="action" value="{{ $btn['action'] }}">
                            <button type="submit" class="flex w-full flex-col items-start rounded-xl border border-slate-800 bg-slate-950/70 p-4 text-left transition hover:border-cyan-500/50 hover:bg-slate-900">
                                <span class="font-mono text-xs font-bold text-cyan-400">{{ $btn['title'] }}</span>
                                <span class="mt-1 text-[11px] text-slate-400">{{ $btn['desc'] }}</span>
                            </button>
                        </form>
                    @endforeach
                </div>
            </section>

            <div class="grid gap-6 lg:grid-cols-2">
                {{-- SYSTEM ENVIRONMENT --}}
                <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">System &amp; Environment</h2>
                    <dl class="mt-4 divide-y divide-slate-800/80 text-xs">
                        @foreach([
                            'PHP Version' => $systemInfo['php_version'],
                            'Laravel Version' => $systemInfo['laravel_version'],
                            'App Environment' => $systemInfo['app_env'],
                            'Debug Mode' => $systemInfo['app_debug'] ? 'ON (true)' : 'OFF (false)',
                            'Database' => $systemInfo['db_driver'] . ' (' . $systemInfo['db_name'] . ') · ' . ($systemInfo['db_connected'] ? 'Connected' : 'Disconnected'),
                            'Storage Symlink' => $systemInfo['storage_linked'] ? 'Linked (public/storage)' : 'Not Linked',
                            'Cache / Session / Queue' => $systemInfo['cache_driver'] . ' / ' . $systemInfo['session_driver'] . ' / ' . $systemInfo['queue_driver'],
                        ] as $label => $val)
                            <div class="flex items-center justify-between py-2.5">
                                <dt class="text-slate-400">{{ $label }}</dt>
                                <dd class="font-mono font-semibold text-slate-200">{{ $val }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>

                {{-- DATABASE TABLE COUNTS --}}
                <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Database Records</h2>
                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach($tableCounts as $name => $count)
                            <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-3.5">
                                <div class="text-[11px] text-slate-400">{{ $name }}</div>
                                <div class="mt-1 font-mono text-xl font-extrabold text-white">{{ $count }}</div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>

        {{-- TAB 2: PRODUK TEFA --}}
        <div x-show="tab === 'tefa'" x-cloak class="grid gap-6 lg:grid-cols-[1fr_1.4fr]">
            <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Tambah Produk Tefa Baru</h2>
                <form method="POST" action="{{ route('dev-tools.tefa.store') }}" class="mt-4 space-y-3.5">
                    @csrf
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-300">Kategori *</label>
                        <select name="category_id" required class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-300">Nama Produk Tefa *</label>
                        <input type="text" name="title" required placeholder="Contoh: Smart Greenhouse IoT" class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-300">Video URL (YouTube / TikTok / IG) *</label>
                        <input type="url" name="youtube_url" required placeholder="https://www.youtube.com/watch?v=..." class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-300">Live Preview URL (Opsional)</label>
                        <input type="url" name="live_preview_url" placeholder="https://..." class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-300">Deskripsi *</label>
                        <textarea name="description" rows="3" required placeholder="Jelaskan fitur produk..." class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none"></textarea>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-cyan-500 py-2.5 text-xs font-bold text-slate-950 transition hover:bg-cyan-400">
                        + Tambah Produk Tefa
                    </button>
                </form>
            </section>

            <div class="space-y-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-white">Daftar Produk Tefa</h2>
                        <p class="text-xs text-slate-400">Total <span class="font-bold text-cyan-400">{{ $tefaProducts->count() }}</span> produk terdaftar.</p>
                    </div>
                    <input
                        type="text"
                        x-model="tefaSearch"
                        placeholder="Cari produk atau kategori..."
                        class="w-full rounded-xl border border-slate-800 bg-slate-900 px-4 py-2 text-xs text-white placeholder:text-slate-500 focus:border-cyan-500 focus:outline-none sm:w-64"
                    >
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900/60">
                    <div class="max-h-[28rem] overflow-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-slate-800 bg-slate-950/80 font-mono text-[11px] uppercase text-slate-400">
                                <tr>
                                    <th class="px-4 py-3">Judul Produk</th>
                                    <th class="px-4 py-3">Kategori</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/70">
                                @forelse($tefaProducts as $prod)
                                    <tr
                                        x-show="tefaSearch.trim() === '' || {{ json_encode(strtolower($prod->title . ' ' . ($prod->category->name ?? ''))) }}.includes(tefaSearch.toLowerCase())"
                                        class="hover:bg-slate-800/40"
                                    >
                                        <td class="px-4 py-3 font-semibold text-white">{{ $prod->title }}</td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full bg-cyan-500/15 px-2.5 py-0.5 text-[11px] font-bold text-cyan-300">
                                                {{ $prod->category->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="{{ route('public.tefa.show', $prod) }}" target="_blank" class="font-semibold text-cyan-400 hover:underline">Lihat ↗</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-8 text-center text-slate-500">Belum ada produk Tefa.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 3: TAMBAH DOSEN --}}
        <div x-show="tab === 'dosen'" x-cloak class="grid gap-6 lg:grid-cols-[1fr_1.3fr]">
            <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Tambah Dosen Baru (+ Akun Login)</h2>
                <form method="POST" action="{{ route('dev-tools.dosen.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-300">Nama Lengkap &amp; Gelar *</label>
                        <input type="text" name="name" required placeholder="Contoh: Dr. Budi Santoso, M.Kom." class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none">
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-300">NIDN</label>
                            <input type="text" name="nidn" placeholder="0012345678" class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-300">Jabatan</label>
                            <input type="text" name="jabatan" placeholder="Lektor / Asisten Ahli" class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none">
                        </div>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-300">Email Login</label>
                            <input type="email" name="email" placeholder="Otomatis jika kosong" class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-300">Password</label>
                            <input type="text" name="password" placeholder="Default: password" class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none">
                        </div>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-cyan-500 py-2.5 text-xs font-bold text-slate-950 transition hover:bg-cyan-400">
                        + Simpan Dosen &amp; Buat Akun
                    </button>
                </form>
            </section>

            <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Daftar Dosen Terdaftar ({{ $dosens->count() }})</h2>
                <div class="mt-4 max-h-96 divide-y divide-slate-800/70 overflow-y-auto text-xs">
                    @foreach($dosens as $d)
                        <div class="flex items-center justify-between py-2.5">
                            <div>
                                <div class="font-semibold text-white">{{ $d->name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $d->jabatan ?: 'Dosen' }} · {{ $d->email ?: 'Belum ada email' }}</div>
                            </div>
                            <span class="rounded-full bg-slate-800 px-2.5 py-0.5 font-mono text-[10px] text-slate-300">
                                {{ $d->nidn ?: 'No NIDN' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- TAB 4: BERITA --}}
        <div x-show="tab === 'news'" x-cloak class="grid gap-6 lg:grid-cols-[1fr_1.3fr]">
            <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Tambah Berita Cepat</h2>
                <form method="POST" action="{{ route('dev-tools.news.store') }}" class="mt-4 space-y-3.5">
                    @csrf
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-300">Judul Berita *</label>
                        <input type="text" name="title" required placeholder="Masukkan judul berita..." class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-300">Kategori *</label>
                        <select name="category" required class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none">
                            <option value="Berita">Berita</option>
                            <option value="Informasi">Informasi</option>
                            <option value="Kegiatan">Kegiatan</option>
                            <option value="Pengumuman">Pengumuman</option>
                            <option value="Prestasi">Prestasi</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-300">Ringkasan *</label>
                        <textarea name="excerpt" rows="2" required placeholder="Ringkasan singkat berita..." class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none"></textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-300">Isi Berita *</label>
                        <textarea name="content" rows="4" required placeholder="Tulis isi berita lengkap..." class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-xs text-white focus:border-cyan-500 focus:outline-none"></textarea>
                    </div>
                    <label class="flex items-center gap-2 text-xs text-slate-300">
                        <input type="checkbox" name="is_published" value="1" checked class="rounded border-slate-700 bg-slate-950 text-cyan-500">
                        Langsung publikasikan di website
                    </label>
                    <button type="submit" class="w-full rounded-xl bg-cyan-500 py-2.5 text-xs font-bold text-slate-950 transition hover:bg-cyan-400">
                        + Terbitkan Berita
                    </button>
                </form>
            </section>

            <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Daftar Berita ({{ $newsList->count() }})</h2>
                <div class="mt-4 max-h-[28rem] divide-y divide-slate-800/70 overflow-y-auto text-xs">
                    @foreach($newsList as $item)
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <div class="min-w-0">
                                <div class="truncate font-semibold text-white">{{ $item->title }}</div>
                                <div class="text-[11px] text-slate-400">{{ $item->category }} · {{ $item->is_published ? 'Terbit' : 'Draft' }}</div>
                            </div>
                            <a href="{{ route('public.news.show', $item->slug) }}" target="_blank" class="shrink-0 font-semibold text-cyan-400 hover:underline">Buka ↗</a>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- TAB 5: SWITCH AKUN (IMPERSONATE) --}}
        <div x-show="tab === 'users'" x-cloak class="space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-sm font-bold text-white">Switch / Menyusupi Akun Lain</h2>
                    <p class="text-xs text-slate-400">Klik <strong>Login Sebagai</strong> untuk langsung masuk menggunakan akun Dosen, Kaprodi, atau Super Admin.</p>
                </div>
                <input
                    type="text"
                    x-model="userSearch"
                    placeholder="Cari nama, email, atau role..."
                    class="w-full rounded-xl border border-slate-800 bg-slate-900 px-4 py-2 text-xs text-white placeholder:text-slate-500 focus:border-cyan-500 focus:outline-none sm:w-72"
                >
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900/60">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-slate-800 bg-slate-950/80 font-mono text-[11px] uppercase text-slate-400">
                            <tr>
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Role</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/70">
                            @foreach($allUsers as $u)
                                <tr
                                    x-show="userSearch.trim() === '' || {{ json_encode(strtolower($u->name . ' ' . $u->email . ' ' . $u->role)) }}.includes(userSearch.toLowerCase())"
                                    class="hover:bg-slate-800/40"
                                >
                                    <td class="px-4 py-3 font-semibold text-white">
                                        {{ $u->name }}
                                        @if(auth()->id() === $u->id)
                                            <span class="ml-1.5 rounded bg-emerald-500/20 px-1.5 py-0.5 text-[10px] font-bold text-emerald-300">Aktif</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 font-mono text-slate-300">{{ $u->email }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full bg-slate-800 px-2.5 py-0.5 font-mono text-[10px] font-bold text-cyan-300">
                                            {{ $u->role }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        @if(auth()->id() !== $u->id)
                                            <form method="POST" action="{{ route('dev-tools.impersonate', $u) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="rounded-lg bg-cyan-500 px-3 py-1.5 text-[11px] font-bold text-slate-950 transition hover:bg-cyan-400">
                                                    Login Sebagai
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-[11px] text-slate-500">Sedang dipakai</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- TAB 4: LARAVEL LOGS --}}
        <div x-show="tab === 'logs'" x-cloak class="space-y-4">
            <div class="flex items-center justify-between">
                <p class="text-xs text-slate-400">Menampilkan maksimal 120 baris terakhir dari <code class="text-cyan-400">storage/logs/laravel.log</code> ({{ $logSize }} KB).</p>
                <form method="POST" action="{{ route('dev-tools.action') }}" onsubmit="return confirm('Kosongkan file laravel.log?')">
                    @csrf
                    <input type="hidden" name="action" value="clear_log">
                    <button type="submit" class="rounded-lg border border-rose-500/30 bg-rose-500/10 px-3 py-1.5 text-xs font-bold text-rose-300 transition hover:bg-rose-500/20">
                        Clear Log
                    </button>
                </form>
            </div>

            <div class="max-h-[34rem] overflow-auto rounded-2xl border border-slate-800 bg-slate-950 p-4 font-mono text-[11px] leading-relaxed">
                @forelse($logLines as $line)
                    @php
                        $lineClass = 'text-slate-300';
                        if (str_contains($line, '.ERROR:') || str_contains($line, 'Exception')) {
                            $lineClass = 'text-rose-400';
                        } elseif (str_contains($line, '.WARNING:')) {
                            $lineClass = 'text-amber-300';
                        } elseif (str_contains($line, '.INFO:')) {
                            $lineClass = 'text-cyan-300';
                        }
                    @endphp
                    <div class="whitespace-pre-wrap break-all {{ $lineClass }}">{{ $line }}</div>
                @empty
                    <div class="py-12 text-center text-slate-500">Log kosong atau file laravel.log belum ada.</div>
                @endforelse
            </div>
        </div>

        {{-- TAB 3: ROUTES INSPECTOR --}}
        <div x-show="tab === 'routes'" x-cloak class="space-y-4">
            <input
                type="text"
                x-model="routeSearch"
                placeholder="Cari URI, nama route, atau controller..."
                class="w-full rounded-xl border border-slate-800 bg-slate-900 px-4 py-2.5 text-xs text-white placeholder:text-slate-500 focus:border-cyan-500 focus:outline-none"
            >

            <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900/60">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-slate-800 bg-slate-950/80 font-mono text-[11px] uppercase text-slate-400">
                            <tr>
                                <th class="px-4 py-3">Method</th>
                                <th class="px-4 py-3">URI</th>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/70 font-mono">
                            @foreach($routes as $r)
                                <tr
                                    x-show="routeSearch.trim() === '' || {{ json_encode(strtolower($r['uri'] . ' ' . $r['name'] . ' ' . $r['action'])) }}.includes(routeSearch.toLowerCase())"
                                    class="hover:bg-slate-800/40"
                                >
                                    <td class="px-4 py-2.5 font-bold text-cyan-400">{{ $r['methods'] }}</td>
                                    <td class="px-4 py-2.5 text-slate-200">/{{ $r['uri'] }}</td>
                                    <td class="px-4 py-2.5 text-emerald-400">{{ $r['name'] }}</td>
                                    <td class="px-4 py-2.5 text-slate-400">{{ $r['action'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
