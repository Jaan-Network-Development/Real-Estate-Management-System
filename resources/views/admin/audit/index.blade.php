@extends('layouts.admin')
@section('title', 'Audit Log')
@section('content')
    <x-page-header title="Audit Log" :crumbs="['Admin', 'Manage', 'Audit Log']" />
    @include('partials.audit-table')
@endsection
