@extends('layouts.platform')
@section('title', 'Audit log')
@section('content')
    <x-page-header title="Audit log" />
    @include('partials.audit-table')
@endsection
