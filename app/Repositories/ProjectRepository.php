<?php

namespace App\Repositories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProjectRepository
{
    public function all(): Collection
    {
        return Project::with(['tenant', 'creator'])->get();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Project::with(['tenant', 'creator'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function find(int $id): ?Project
    {
        return Project::with(['tenant', 'creator'])->find($id);
    }

    public function create(array $data): Project
    {
        return Project::create($data);
    }

    public function update(Project $project, array $data): bool
    {
        return $project->update($data);
    }

    public function delete(Project $project): bool
    {
        return $project->delete();
    }

    public function findByStatus(string $status): Collection
    {
        return Project::where('status', $status)
            ->with(['tenant', 'creator'])
            ->get();
    }

    public function search(string $query): Collection
    {
        return Project::where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->with(['tenant', 'creator'])
            ->get();
    }
}
