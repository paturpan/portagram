<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        .sidebar-gradient {
            background: linear-gradient(180deg, #1D4ED8 0%, #6366F1 50%, #7C3AED 100%);
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <div class="flex min-h-screen">
        <aside id="sidebar" class="sidebar-gradient w-72 text-white p-6 transition-all duration-300">
            <div class="mb-10">
                <div class="mb-3 text-2xl font-semibold">Logo</div>
                <div class="text-sm text-slate-200">Space logo</div>
            </div>
            <nav class="space-y-3 text-sm">
                <a href="dashboard.blade.php" class="block rounded-lg bg-white/10 px-4 py-3 transition hover:bg-white/20">Dashboard</a>
                <a href="aduan.blade.php" class="block rounded-lg bg-white/10 px-4 py-3 transition hover:bg-white/20">List Posting Aduan</a>
                <div class="rounded-lg bg-white/10 px-4 py-3">
                    <button type="button" id="masterToggle" class="w-full text-left font-semibold flex items-center justify-between">
                        Master
                        <span id="masterArrow">▾</span>
                    </button>
                    <div id="masterMenu" class="mt-3 space-y-2 hidden">
                        <a href="mst_bidang.blade.php" class="block rounded-md bg-white/10 px-3 py-2 hover:bg-white/20">Master Bidang</a>
                        <a href="mst_tingkat_kerusakan.blade.php" class="block rounded-md bg-white/10 px-3 py-2 hover:bg-white/20">Master Tingkat Kerusakan</a>
                        <a href="mst_kategori_pekerjaan.blade.php" class="block rounded-md bg-white/10 px-3 py-2 hover:bg-white/20">Master Kategori Pekerjaan</a>
                    </div>
                </div>
                <div class="pt-4 border-t border-white/20">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-lg bg-white text-slate-900 px-4 py-3 font-semibold hover:bg-slate-200 transition">Logout</button>
                    </form>
                </div>
                <button type="button" id="toggleSidebar" class="mt-4 w-full rounded-lg border border-white/30 bg-white/10 px-4 py-3 text-left transition hover:bg-white/20">Toggle Hide Navbar</button>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between">
                <div>
                    <h1 class="text-lg font-semibold">Hello {{ auth()->user()->name ?? 'User' }}</h1>
                    <p class="text-sm text-slate-500">Welcome back to your dashboard.</p>
                </div>
                <button type="button" id="toggleSidebarHeader" class="rounded-lg border border-slate-300 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">Hide Sidebar</button>
            </header>

            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const masterToggle = document.getElementById('masterToggle');
        const masterMenu = document.getElementById('masterMenu');
        const masterArrow = document.getElementById('masterArrow');
        const sidebar = document.getElementById('sidebar');
        const toggleSidebar = document.getElementById('toggleSidebar');
        const toggleSidebarHeader = document.getElementById('toggleSidebarHeader');

        function setMasterOpen(open) {
            masterMenu.classList.toggle('hidden', !open);
            masterArrow.textContent = open ? '▴' : '▾';
        }

        masterToggle?.addEventListener('click', () => {
            setMasterOpen(masterMenu.classList.contains('hidden'));
        });

        function toggleSidebarVisibility() {
            sidebar.classList.toggle('hidden');
        }

        toggleSidebar?.addEventListener('click', toggleSidebarVisibility);
        toggleSidebarHeader?.addEventListener('click', toggleSidebarVisibility);
    </script>
</body>
</html>
