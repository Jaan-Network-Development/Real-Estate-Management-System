@extends('layouts.admin')
@section('title', 'Audit Log')
@section('content')
    <x-breadcrumb :items="['Admin', 'Manage', 'Audit Log']" />
    <h1 style="font-size:24px;font-weight:600;margin:0 0 20px;">Audit Log</h1>
    @include('partials.audit-table')
@endsection
