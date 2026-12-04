@extends('layouts.admin')

@section('title', 'Agents & Users')

@section('content')
    <x-breadcrumb :items="['Admin', 'Manage', 'Agents & Users']" />
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0;">Agents &amp; Users</h1>
        <x-button variant="primary" tag="a" href="{{ route('admin.users.create') }}">+ Add User</x-button>
    </div>

    <x-card style="padding:0;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="text-align:left;color:#808B86;">
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Name</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Email</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Role</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;text-align:right;">Properties</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Status</th>
                    <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr style="border-bottom:1px solid #E3E7E4;">
                        <td style="padding:10px 16px;display:flex;align-items:center;gap:10px;">
                            <x-avatar-initials :name="$user->name" :size="24" />
                            {{ $user->name }}
                        </td>
                        <td style="padding:10px 16px;color:#4A5450;">{{ $user->email }}</td>
                        <td style="padding:10px 16px;color:#4A5450;">{{ ucfirst($user->role) }}</td>
                        <td class="num" style="padding:10px 16px;text-align:right;">{{ $user->properties_count }}</td>
                        <td style="padding:10px 16px;"><x-badge :bg="$user->is_active ? '#E7F3EC' : '#F0F2F1'" :color="$user->is_active ? '#157347' : '#808B86'">{{ $user->is_active ? 'Active' : 'Inactive' }}</x-badge></td>
                        <td style="padding:10px 16px;text-align:right;">
                            <div style="display:flex;gap:12px;justify-content:flex-end;">
                                <a href="{{ route('admin.staff.show', $user) }}" style="color:#808B86;font-size:12px;font-weight:600;text-decoration:none;">Profile</a>
                                <a href="{{ route('admin.users.edit', $user) }}" style="color:#808B86;font-size:12px;font-weight:600;text-decoration:none;">Edit</a>
                                @if($user->id !== auth()->id() && $user->hasMfaEnabled())
                                    <form method="POST" action="{{ route('admin.users.reset-mfa', $user) }}" data-confirm="Reset this user's authenticator? Verify their identity first.">
                                        @csrf
                                        <button type="submit" style="color:#B4780D;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;">Reset MFA</button>
                                    </form>
                                @endif
                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Delete this user?">
                                        @csrf @method('DELETE')
                                        <button type="submit" style="color:#B42318;background:none;border:none;font-size:12px;font-weight:600;cursor:pointer;">Delete</button>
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
