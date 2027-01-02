<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Department;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Only the tasks this user is allowed to see
        $byStatus = Task::visibleTo($user)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $total = $byStatus->sum();

        $overdue = Task::visibleTo($user)
            ->whereNull('completed_at')
            ->whereDate('due_date', '<', today())
            ->count();

        $recentTasks = Task::visibleTo($user)
            ->with('assignee')
            ->latest()
            ->take(5)
            ->get();

        $extra = [];

        if ($user->isAdmin()) {
            $extra = [
                'Companies' => Company::count(),
                'Departments' => Department::count(),
                'Users' => User::count(),
                'Suspended users' => User::where('is_active', false)->count(),
            ];
        } elseif ($user->isManager()) {
            $extra = [
                'Employees in my department' => User::where('department_id', $user->department_id)
                    ->where('role', 'employee')->count(),
            ];
        }

        return view('dashboard', compact('user', 'byStatus', 'total', 'overdue', 'recentTasks', 'extra'));
    }
}
