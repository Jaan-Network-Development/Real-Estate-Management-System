@extends('layouts.admin')

@section('title', 'Tasks & Reminders')

@section('content')
    <x-page-header title="Tasks & Reminders" :crumbs="['Admin', 'Sales', 'Tasks']" />

    <details class="glass p-4" style="margin-bottom:16px;" @if($errors->any()) open @endif>
        <summary style="cursor:pointer;font-size:14px;font-weight:600;">+ Add task</summary>
        <form method="POST" action="{{ route('admin.tasks.store') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-3" style="margin-top:16px;">
            @csrf
            <div class="sm:col-span-2"><x-form.label for="title" required>Task</x-form.label><x-form.input name="title" required /></div>
            <div><x-form.label for="due_on" required>Due date</x-form.label><x-form.input type="date" name="due_on" :value="now()->format('Y-m-d')" required /></div>
            <div><x-form.label for="user_id">Assign to</x-form.label><x-form.select name="user_id" placeholder="— Me —" :options="$agents->pluck('name', 'id')" /></div>
            <div class="sm:col-span-2"><x-form.label for="notes">Notes</x-form.label><x-form.input name="notes" /></div>
            <div><x-button variant="primary" type="submit">Add Task</x-button></div>
        </form>
    </details>

    <div style="display:flex;gap:4px;background:rgba(255,255,255,0.7);border-radius:22px;padding:3px;width:fit-content;margin-bottom:16px;">
        <a href="{{ route('admin.tasks.index') }}" style="padding:6px 14px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;{{ $show === 'open' ? 'background:#111827;color:#FFFFFF;' : 'color:#526071;' }}">Open {{ $openCount }}</a>
        <a href="{{ route('admin.tasks.index', ['show' => 'done']) }}" style="padding:6px 14px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;{{ $show === 'done' ? 'background:#111827;color:#FFFFFF;' : 'color:#526071;' }}">Completed</a>
    </div>

    <x-card style="padding:0;">
        @forelse($tasks as $task)
            <div style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-bottom:1px solid #D3DCE6;">
                <form method="POST" action="{{ route('admin.tasks.complete', $task->id) }}">
                    @csrf
                    <button type="submit" aria-label="Toggle complete" style="width:22px;height:22px;border-radius:50%;border:2px solid #84CC16;background:{{ $task->completed_at ? '#84CC16' : 'transparent' }};cursor:pointer;"></button>
                </form>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:14px;font-weight:600;{{ $task->completed_at ? 'text-decoration:line-through;color:#526071;' : '' }}">{{ $task->title }}</div>
                    <div style="font-size:12px;color:#526071;">
                        {{ $task->assignee?->name ?? 'Unassigned' }}
                        @if($task->notes) · {{ $task->notes }} @endif
                        @if($url = $task->subjectUrl()) · <a href="{{ $url }}" style="color:#0369A1;">Open {{ $task->subject_type }}</a> @endif
                    </div>
                </div>
                <x-badge :bg="$task->isOverdue() ? '#FDECEA' : '#ECFCCB'" :color="$task->isOverdue() ? '#B42318' : '#4D7C0F'">{{ $task->isOverdue() ? 'Overdue · ' : '' }}{{ $task->due_on->format('j M') }}</x-badge>
                <form method="POST" action="{{ route('admin.tasks.destroy', $task->id) }}" onsubmit="return confirm('Delete this task?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="font-size:12px;color:#B42318;background:none;border:none;cursor:pointer;">Delete</button>
                </form>
            </div>
        @empty
            <div style="padding:16px;color:#526071;font-size:13px;">Nothing here.</div>
        @endforelse
    </x-card>
    <div style="margin-top:20px;">{{ $tasks->links() }}</div>
@endsection
