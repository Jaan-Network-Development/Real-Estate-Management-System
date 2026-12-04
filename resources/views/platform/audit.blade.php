@extends('layouts.platform')
@section('title', 'Audit log')
@section('content')
    <h1 style="font-size:24px;font-weight:600;margin:0 0 20px;">Audit log</h1>
    @include('partials.audit-table')
@endsection
