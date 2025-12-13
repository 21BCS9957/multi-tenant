<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Multi-Tenant SaaS')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    @if(isset($tenant))
    <div class="bg-blue-600 text-white py-2 px-4 text-sm">
        <div class="container mx-auto flex justify-between items-center">
            <span>🏢 Tenant: <strong>{{ $tenant->name }}</strong> ({{ $tenant->tenant_code }})</span>
            @auth
            <div class="flex items-center gap-4">
                <span>👤 {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout', ['tenant' => $tenant->tenant_code]) }}" class="inline">
                    @csrf
                    <button type="submit" class="text-white hover:text-blue-200">Logout</button>
                </form>
            </div>
            @endauth
        </div>
    </div>
    
    @auth
    <nav class="bg-white shadow-sm">
        <div class="container mx-auto px-4">
            <div class="flex space-x-8 py-4">
                <a href="{{ route('dashboard', ['tenant' => $tenant->tenant_code]) }}" 
                   class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('dashboard') ? 'text-blue-600 border-b-2 border-blue-600' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('projects.index', ['tenant' => $tenant->tenant_code]) }}" 
                   class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('projects.*') ? 'text-blue-600 border-b-2 border-blue-600' : '' }}">
                    Projects
                </a>
            </div>
        </div>
    </nav>
    @endauth
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white py-4 mt-8">
        <div class="container mx-auto text-center text-sm">
            <p>Multi-Tenant SaaS Application &copy; 2025</p>
        </div>
    </footer>
</body>
</html>
