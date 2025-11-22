<?php

namespace App\Services;

use App\Models\Project;
use App\Repositories\ProjectRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProjectService
{
    public function __construct(
        protected ProjectRepository $repository
    ) {}

    public function getAllProjects(): Collection
    {
        return $this->repository->all();
    }

    public function getPaginatedProjects(int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage);
    }

    public function getProjectById(int $id): ?Project
    {
        return $this->repository->find($id);
    }

    public function createProject(array $data, int $userId): Project
    {
        $data['created_by'] = $userId;
        
        $tenant = app('tenant');
        if ($tenant && $tenant->isSharedDatabase()) {
            $data['tenant_id'] = $tenant->id;
        }

        return $this->repository->create($data);
    }

    public function updateProject(Project $project, array $data): bool
    {
        return $this->repository->update($project, $data);
    }

    public function deleteProject(Project $project): bool
    {
        return $this->repository->delete($project);
    }

    public function getProjectsByStatus(string $status): Collection
    {
        return $this->repository->findByStatus($status);
    }

    public function searchProjects(string $query): Collection
    {
        return $this->repository->search($query);
    }
}
