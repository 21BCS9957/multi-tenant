@extends('layouts.app')

@section('title', 'Dashboard - ' . $tenant->name)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-2">Welcome back, {{ $user->name }}!</p>
    </div>

    <!-- User Info Card -->
    <div class="bg-white shadow rounded-lg p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Your Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <p class="text-sm text-gray-600">Name</p>
                <p class="font-medium">{{ $user->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Email</p>
                <p class="font-medium">{{ $user->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Roles</p>
                <p class="font-medium">
                    @foreach($user->roles as $role)
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                            {{ $role->name }}
                        </span>
                    @endforeach
                </p>
            </div>
        </div>
    </div>

    <!-- Projects Section -->
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold">Projects</h2>
            @can('create', App\Models\Project::class)
            <a href="{{ route('projects.create', ['tenant' => $tenant->tenant_code]) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + New Project
            </a>
            @endcan
        </div>

        @if($projects->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($projects as $project)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $project->name }}</div>
                            <div class="text-sm text-gray-500">{{ Str::limit($project->description, 50) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($project->status === 'active') bg-green-100 text-green-800
                                @elseif($project->status === 'completed') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($project->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $project->creator->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $project->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('projects.show', ['tenant' => $tenant->tenant_code, 'project' => $project->id]) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                            @can('update', $project)
                            <a href="{{ route('projects.edit', ['tenant' => $tenant->tenant_code, 'project' => $project->id]) }}" class="text-green-600 hover:text-green-900 mr-3">Edit</a>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-between items-center">
            {{ $projects->appends(['tenant' => $tenant->tenant_code])->links() }}
            <a href="{{ route('projects.index', ['tenant' => $tenant->tenant_code]) }}" class="text-blue-600 hover:text-blue-800">
                View All Projects →
            </a>
        </div>
        @else
        <div class="text-center py-8 text-gray-500">
            <p>No projects found.</p>
            @can('create', App\Models\Project::class)
            <a href="{{ route('projects.create', ['tenant' => $tenant->tenant_code]) }}" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">
                Create your first project
            </a>
            @endcan
        </div>
        @endif
    </div>
</div>
@endsection
