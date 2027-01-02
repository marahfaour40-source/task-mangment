<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    // Suspended users can do nothing
    public function before(User $user, string $ability): ?bool
    {
        if (! $user->is_active) {
            return false;
        }

        // Admin can do everything
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        if ($user->isManager()) {
            return $task->department_id === $user->department_id;
        }

        return $task->assigned_to === $user->id || $task->created_by === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isManager();
    }

    public function update(User $user, Task $task): bool
    {
        return $user->isManager() && $task->department_id === $user->department_id;
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->isManager() && $task->department_id === $user->department_id;
    }

    // Employees can change the status of their own assigned tasks
    public function updateStatus(User $user, Task $task): bool
    {
        if ($user->isManager()) {
            return $task->department_id === $user->department_id;
        }

        return $task->assigned_to === $user->id;
    }

    // A manager can assign tasks only inside their own department
    public function assign(User $user, Task $task): bool
    {
        return $user->isManager() && $task->department_id === $user->department_id;
    }

    public function comment(User $user, Task $task): bool
    {
        return $this->view($user, $task);
    }
}