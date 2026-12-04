@extends('layouts.admin')
@section('title', $member->name)
@section('content')
    <x-breadcrumb :items="['Admin', 'Staff', $member->name]" />
    <h1 style="font-size:24px;font-weight:600;margin:0 0 20px;">Staff Profile</h1>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <x-card>
            @if($member->photo_path)
                <img src="{{ route('admin.staff.photo', $member) }}" alt="Profile picture of {{ $member->name }}" width="140" height="140" style="border-radius:12px;">
            @else
                <x-avatar-initials :name="$member->name" :size="72" />
            @endif
            <div style="font-size:14px;line-height:2;margin-top:12px;">
                <div>Name: <strong>{{ $member->name }}</strong></div>
                <div>Company ID: {{ $member->employee_code ?? '—' }}</div>
                <div>Designation: {{ $member->designation ?? '—' }}</div>
            </div>
            <form method="POST" action="{{ route('admin.staff.photo.store', $member) }}" enctype="multipart/form-data" style="margin-top:12px;">
                @csrf
                <input type="file" name="photo" accept="image/jpeg,image/png" required style="font-size:13px;">
                <x-button variant="secondary" type="submit">Upload photo</x-button>
                @error('photo')<div style="color:#B42318;font-size:12px;">{{ $message }}</div>@enderror
            </form>
        </x-card>

        <x-card>
            <div style="font-size:14px;line-height:2;">
                <div>Annual leave taken this year: <strong>{{ $taken['annual'] }}</strong> working days</div>
                <div>Sick leave taken this year: <strong>{{ $taken['sick'] }}</strong> working days</div>
            </div>
            <div style="font-size:15px;font-weight:600;margin:16px 0 8px;">Upcoming leave</div>
            @forelse($upcoming as $leave)
                <div style="display:flex;justify-content:space-between;font-size:13px;padding:6px 0;border-bottom:1px solid #E3E7E4;">
                    <span>{{ $leave->starts_on->format('d M Y') }} – {{ $leave->ends_on->format('d M Y') }}: {{ ucfirst($leave->type) }}</span>
                    @if(auth()->user()->isAdmin() || $leave->starts_on->isFuture())
                        <form method="POST" action="{{ route('admin.leaves.destroy', $leave) }}" data-confirm="Remove this leave?">
                            @csrf @method('DELETE')<button type="submit" style="background:none;border:none;color:#B42318;cursor:pointer;">Remove</button>
                        </form>
                    @endif
                </div>
            @empty
                <div style="font-size:13px;color:#808B86;">None.</div>
            @endforelse

            <form method="POST" action="{{ route('admin.staff.leaves.store', $member) }}" style="margin-top:16px;display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;">
                @csrf
                <x-form.select name="type" :options="['annual' => 'Annual', 'sick' => 'Sick']" />
                <div><x-form.input type="date" name="starts_on" required aria-label="From" /></div>
                <div><x-form.input type="date" name="ends_on" required aria-label="To" /></div>
                <div><x-button type="submit">Add leave</x-button></div>
            </form>
        </x-card>
    </div>
@endsection
