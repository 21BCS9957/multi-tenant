@extends('layouts.app')

@section('title', 'Login - ' . $tenant->name)

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Sign in to {{ $tenant->name }}
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Tenant: <span class="font-medium text-blue-600">{{ $tenant->tenant_code }}</span>
            </p>
        </div>

        <div class="bg-white shadow-md rounded-lg p-8">
            <form class="space-y-6" method="POST" action="{{ route('login.post', ['tenant' => $tenant->tenant_code]) }}">
                @csrf

                @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">
                        Email address
                    </label>
                    <input 
                        id="email" 
                        name="email" 
                        type="email" 
                        autocomplete="email" 
                        required 
                        value="{{ old('email') }}"
                        class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                        placeholder="admin@{{ $tenant->tenant_code }}.com"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        Password
                    </label>
                    <input 
                        id="password" 
                        name="password" 
                        type="password" 
                        autocomplete="current-password" 
                        required 
                        class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                        placeholder="••••••••"
                    >
                </div>

                <div>
                    <button 
                        type="submit" 
                        class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                    >
                        Sign in
                    </button>
                </div>
            </form>

            <div class="mt-6 border-t border-gray-200 pt-6">
                <h3 class="text-sm font-medium text-gray-700 mb-3">Demo Credentials:</h3>
                <div class="space-y-2 text-xs text-gray-600">
                    <div class="bg-gray-50 p-2 rounded">
                        <strong>Admin:</strong> admin@{{ $tenant->tenant_code }}.com / password
                    </div>
                    <div class="bg-gray-50 p-2 rounded">
                        <strong>Manager:</strong> manager@{{ $tenant->tenant_code }}.com / password
                    </div>
                    <div class="bg-gray-50 p-2 rounded">
                        <strong>User:</strong> user@{{ $tenant->tenant_code }}.com / password
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="/" class="text-sm text-blue-600 hover:text-blue-500">
                ← Back to Home
            </a>
        </div>
    </div>
</div>
@endsection
