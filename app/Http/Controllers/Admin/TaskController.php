<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use App\Support\Tenancy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Admins see every task; everyone else sees tasks assigned to or created by them.
     *
     * @return Builder<Task>
     */
    private function visible(Request $request): Builder
    {
        $user = $request->user();

        return Task::query()->when(! $user->isAdmin(), fn ($q) => $q->where(
            fn ($q) => $q->where('user_id', $user->id)->orWhere('created_by', $user->id)
        ));
    }

    public function index(Request $request): View
    {
        $show = $request->string('show')->value() === 'done' ? 'done' : 'open';

        $query = $this->visible($request)->with('assignee');
        $show === 'done' ? $query->whereNotNull('completed_at')->latest('completed_at') : $query->open()->orderBy('due_on');

        return view('admin.tasks.index', [
            'tasks' => $query->paginate(25)->withQueryString(),
            'show' => $show,
            'agents' => User::inCurrentAgency()->orderBy('name')->get(['id', 'name']),
            'openCount' => $this->visible($request)->open()->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'due_on' => ['required', 'date'],
            'user_id' => ['nullable', Rule::exists('users', 'id')->where('agency_id', Tenancy::id())],
            'subject_type' => ['nullable', Rule::in(array_keys(Task::SUBJECTS)), 'required_with:subject_id'],
            'subject_id' => ['nullable', 'integer', 'required_with:subject_type'],
        ]);

        // A task can only point at a record of this agency.
        if (! empty($data['subject_type']) && ! Task::SUBJECTS[$data['subject_type']]::whereKey($data['subject_id'])->exists()) {
            return back()->withInput()->withErrors(['subject_id' => 'That record was not found.']);
        }

        Task::create([...$data, 'user_id' => $data['user_id'] ?? $request->user()->id, 'created_by' => $request->user()->id]);

        return back()->with('success', 'Task added.');
    }

    public function complete(Request $request, int $task): RedirectResponse
    {
        $task = $this->visible($request)->findOrFail($task);
        $task->update(['completed_at' => $task->completed_at ? null : now()]);

        return back()->with('success', $task->completed_at ? 'Task completed.' : 'Task reopened.');
    }

    public function destroy(Request $request, int $task): RedirectResponse
    {
        $this->visible($request)->findOrFail($task)->delete();

        return back()->with('success', 'Task deleted.');
    }
}
