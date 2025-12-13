<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ProjectService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function index(Request $request)
    {
        $tenant = app('tenant');
        $projects = $this->projectService->getPaginatedProjects(20);

        return view('projects.index', [
            'tenant' => $tenant,
            'projects' => $projects,
        ]);
    }

    public function create()
    {
        $tenant = app('tenant');
        return view('projects.create', ['tenant' => $tenant]);
    }

    public function store(Request $request)
    {
        // Check authorization
        $this->authorize('create', \App\Models\Project::class);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,completed,on_hold',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $this->projectService->createProject($validated, $request->user()->id);

        return redirect()
            ->route('projects.index', ['tenant' => app('tenant')->tenant_code])
            ->with('success', 'Project created successfully!');
    }

    public function show($id)
    {
        $tenant = app('tenant');
        $project = $this->projectService->getProjectById($id);
        
        // Check authorization
        $this->authorize('view', $project);

        return view('projects.show', [
            'tenant' => $tenant,
            'project' => $project,
        ]);
    }

    public function edit($id)
    {
        $tenant = app('tenant');
        $project = $this->projectService->getProjectById($id);
        
        // Check authorization
        $this->authorize('update', $project);

        return view('projects.edit', [
            'tenant' => $tenant,
            'project' => $project,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,completed,on_hold',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $project = $this->projectService->getProjectById($id);
        
        // Check authorization
        $this->authorize('update', $project);
        
        $this->projectService->updateProject($project, $validated);

        return redirect()
            ->route('projects.index', ['tenant' => app('tenant')->tenant_code])
            ->with('success', 'Project updated successfully!');
    }

    public function destroy($id)
    {
        $project = $this->projectService->getProjectById($id);
        
        // Check authorization
        $this->authorize('delete', $project);
        
        $this->projectService->deleteProject($project);

        return redirect()
            ->route('projects.index', ['tenant' => app('tenant')->tenant_code])
            ->with('success', 'Project deleted successfully!');
    }
}
