@extends('layouts.app')

@section('title', $project->name . ' - ' . $tenant->name)

@section('content')
<div class="min-h-screen bg-gray-100 py-8">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $project->name }}</h1>
                    <p class="text-gray-600 mt-2">Project Details</p>
                </div>
                <div class="flex space-x-3">
                    @can('update', $project)
                    <a href="{{ route('projects.edit', ['tenant' => $tenant->tenant_code, 'project' => $project->id]) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Edit Project
                    </a>
                    @endcan
                    <a href="{{ route('projects.index', ['tenant' => $tenant->tenant_code]) }}" 
                       class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- Project Details Card -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
            <div class="px-8 py-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Project Information</h2>
            </div>
            <div class="px-8 py-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Status -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Status</dt>
                        <dd>
                            @if($project->status === 'active')
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                    Active
                                </span>
                            @elseif($project->status === 'completed')
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Completed
                                </span>
                            @else
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    On Hold
                                </span>
                            @endif
                        </dd>
                    </div>

                    <!-- Created By -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Created By</dt>
                        <dd class="text-sm text-gray-900">{{ $project->creator->name ?? 'Unknown' }}</dd>
                    </div>

                    <!-- Start Date -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Start Date</dt>
                        <dd class="text-sm text-gray-900">
                            {{ $project->start_date ? $project->start_date->format('M d, Y') : 'Not set' }}
                        </dd>
                    </div>

                    <!-- End Date -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">End Date</dt>
                        <dd class="text-sm text-gray-900">
                            {{ $project->end_date ? $project->end_date->format('M d, Y') : 'Not set' }}
                        </dd>
                    </div>

                    <!-- Created At -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Created</dt>
                        <dd class="text-sm text-gray-900">
                            {{ $project->created_at->format('M d, Y h:i A') }}
                            <span class="text-gray-500">({{ $project->created_at->diffForHumans() }})</span>
                        </dd>
                    </div>

                    <!-- Updated At -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Last Updated</dt>
                        <dd class="text-sm text-gray-900">
                            {{ $project->updated_at->format('M d, Y h:i A') }}
                            <span class="text-gray-500">({{ $project->updated_at->diffForHumans() }})</span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Description Card -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
            <div class="px-8 py-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Description</h2>
            </div>
            <div class="px-8 py-6">
                <p class="text-gray-700 whitespace-pre-line">
                    {{ $project->description ?: 'No description provided.' }}
                </p>
            </div>
        </div>

        <!-- Tenant Information -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Tenant Information</h2>
            </div>
            <div class="px-8 py-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Company Name</dt>
                        <dd class="text-sm text-gray-900">{{ $project->tenant->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Tenant Code</dt>
                        <dd class="text-sm text-gray-900 font-mono">{{ $project->tenant->tenant_code }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Isolation Strategy</dt>
                        <dd class="text-sm text-gray-900 capitalize">{{ $project->tenant->isolation_strategy }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">Database</dt>
                        <dd class="text-sm text-gray-900 font-mono">{{ $project->tenant->database_name }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Delete Button -->
        @can('delete', $project)
        <div class="mt-8 border-t border-gray-200 pt-6">
            <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-red-900 mb-2">Danger Zone</h3>
                <p class="text-sm text-red-700 mb-4">
                    Once you delete this project, there is no going back. Please be certain.
                </p>
                <form action="{{ route('projects.destroy', ['tenant' => $tenant->tenant_code, 'project' => $project->id]) }}" 
                      method="POST" 
                      onsubmit="return confirm('Are you absolutely sure you want to delete this project? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button 
                        type="submit" 
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Delete Project
                    </button>
                </form>
            </div>
        </div>
        @endcan
    </div>
</div>
@endsection
