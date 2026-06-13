<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Administrator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 text-slate-800 flex h-screen overflow-hidden">

    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col h-full shrink-0">
        <div class="h-16 flex items-center px-6 border-b border-slate-800">
            <h1 class="text-xl font-bold text-white tracking-tight">CMS Admin</h1>
        </div>
        
        <nav class="flex-1 py-6 px-3 space-y-1 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-500/10 text-emerald-400' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-home w-5 mr-3"></i> Dashboard
            </a>
            <a href="{{ route('admin.artikel.index') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.artikel.*') ? 'bg-emerald-500/10 text-emerald-400' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-file-alt w-5 mr-3"></i> Kelola Artikel
            </a>
            <a href="{{ route('admin.kategori.index') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.kategori.*') ? 'bg-emerald-500/10 text-emerald-400' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-folder w-5 mr-3"></i> Kelola Kategori
            </a>
            <a href="{{ route('admin.penulis.index') }}" class="flex items-center px-3 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.penulis.*') ? 'bg-emerald-500/10 text-emerald-400' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="fas fa-users w-5 mr-3"></i> Kelola Penulis
            </a>
        </nav>
        
        <div class="p-4 border-t border-slate-800">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center text-white font-bold uppercase">
                    {{ session('penulis_inisial') }}
                </div>
                <div>
                    <div class="text-sm font-medium text-white">{{ session('penulis_nama') }}</div>
                    <div class="text-xs text-slate-500">Administrator</div>
                </div>
            </div>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 bg-rose-500/10 text-rose-400 hover:bg-rose-500/20 rounded-lg font-medium transition-colors">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
            
            <a href="{{ url('/') }}" target="_blank" class="flex justify-center mt-3 text-xs text-slate-500 hover:text-slate-300">
                Lihat Web Pengunjung
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full bg-slate-50 overflow-hidden">
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8 shrink-0">
            <h2 class="text-xl font-bold tracking-tight text-slate-800">@yield('title')</h2>
        </header>

        <div class="flex-1 overflow-auto p-8">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg p-4 mb-6 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

</body>
</html>