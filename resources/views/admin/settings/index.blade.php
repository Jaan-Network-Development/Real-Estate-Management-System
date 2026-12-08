@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
    <x-page-header title="Settings" :crumbs="['Admin', 'Manage', 'Settings']" />

    <x-card style="max-width:480px;">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <x-form.label for="site_name">Site name</x-form.label>
            <x-form.input name="site_name" :value="$settings['site_name']" />

            <div style="margin-top:16px;">
                <x-form.label for="currency">Currency</x-form.label>
                <x-form.input name="currency" :value="$settings['currency']" />
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="contact_email">Contact email</x-form.label>
                <x-form.input type="email" name="contact_email" :value="$settings['contact_email']" />
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="timezone">Timezone</x-form.label>
                <x-form.input name="timezone" :value="$settings['timezone']" />
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="annual_sales_target">Annual sales target (LKR, optional)</x-form.label>
                <x-form.input type="number" min="0" step="1" name="annual_sales_target" :value="$settings['annual_sales_target']" />
            </div>

            <div style="margin-top:20px;">
                <x-button variant="primary" type="submit">Save Settings</x-button>
            </div>
        </form>
    </x-card>
@endsection
