@extends('layouts.admin')

@section('title', 'Agents & Users')

@section('content')
    <x-page-header title="Agents & Users" :crumbs="['Admin', 'Manage', 'Agents & Users']">
        <x-button variant="primary" tag="a" href="{{ route('admin.users.create') }}">+ Add User</x-button>
    </x-page-header>

    <x-card class="table-scroll" style="padding:0;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#526071;">
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Name</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Email</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Role</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;text-align:right;">Properties</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;">Status</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #D3DCE6;"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr style="border-bottom:1px solid #D3DCE6;">
                        <td style="padding:10px 16px;display:flex;align-items:center;gap:10px;">
                            <x-avatar-initials :name="$user->name" :size="24" />
                            {{ $user->name }}
                        </td>
                        <td style="padding:10px 16px;color:#334155;">{{ $user->email }}</td>
                        <td style="padding:10px 16px;color:#334155;">{{ ucfirst($user->role) }}</td>
                        <td class="num" style="padding:10px 16px;text-align:right;">{{ $user->properties_count }}</td>
                        <td style="padding:10px 16px;"><x-badge :bg="$user->is_active ? '#E7F3EC' : '#E2E8F0'" :color="$user->is_active ? '#157347' : '#526071'">{{ $user->is_active ? 'Active' : 'Inactive' }}</x-badge></td>
                        <td style="padding:10px 16px;text-align:right;">
                            <div style="display:flex;gap:12px;justify-content:flex-end;">
                                <a href="{{ route('admin.staff.show', $user) }}" class="pill-action" style="color:#526071;">Profile</a>
                                <a href="{{ route('admin.users.edit', $user) }}" class="pill-action" style="color:#526071;">Edit</a>
                                @if($user->id !== auth()->id() && $user->hasMfaEnabled())
                                    <form method="POST" action="{{ route('admin.users.reset-mfa', $user) }}" data-confirm="Reset this user's authenticator? Verify their identity first.">
                                        @csrf
                                        <button type="submit" class="pill-action" style="color:#92580A;">Reset MFA</button>
                                    </form>
                                @endif
                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Delete this user?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="pill-action" style="color:#B42318;">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-card>
@endsection
