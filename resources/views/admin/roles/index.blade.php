@extends('layouts.admin')

@section('title', 'Roles & Permissions')

@section('content')
    <x-breadcrumb :items="['Admin', 'Manage', 'Roles & Permissions']" />
    <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;font-weight:600;letter-spacing:-0.01em;margin:0 0 8px;">Roles &amp; Permissions</h1>
    <div style="font-size:13px;color:#808B86;margin-bottom:20px;">Choose what agents in your agency can do. Admins always have full access; users, roles, settings and the audit log are admin-only.</div>

    <form method="POST" action="{{ route('admin.roles.update') }}">
        @csrf
        <x-card style="padding:0;overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:13px;">
                <thead>
                    <tr style="text-align:left;color:#808B86;">
                        <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;">Permission</th>
                        <th style="padding:12px 16px;font-weight:500;border-bottom:1px solid #E3E7E4;text-align:center;">Agent</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($permissions as $key => $allowed)
                        <tr style="border-bottom:1px solid #E3E7E4;">
                            <td style="padding:10px 16px;">{{ $key }}</td>
                            <td style="padding:10px 16px;text-align:center;">
                                <input type="checkbox" name="allowed[agent][{{ $key }}]" value="1" @checked($allowed)>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-card>

        <div style="margin-top:20px;">
            <x-button variant="primary" type="submit">Save Permissions</x-button>
        </div>
    </form>
@endsection
