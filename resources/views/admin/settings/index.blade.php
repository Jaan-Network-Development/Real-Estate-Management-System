@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
    <x-page-header title="Settings" :crumbs="['Admin', 'Manage', 'Settings']" />

    <x-card style="max-width:480px;">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <x-form.label for="site_name" required>Site name</x-form.label>
            <x-form.input name="site_name" :value="$settings['site_name']" />

            <div style="margin-top:16px;">
                <x-form.label for="currency" required>Currency</x-form.label>
                <x-form.input name="currency" :value="$settings['currency']" />
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="contact_email" required>Contact email</x-form.label>
                <x-form.input type="email" name="contact_email" :value="$settings['contact_email']" />
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="timezone" required>Timezone</x-form.label>
                <x-form.input name="timezone" :value="$settings['timezone']" />
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="annual_sales_target">Annual sales target (LKR, optional)</x-form.label>
                <x-form.input type="number" min="0" step="1" name="annual_sales_target" :value="$settings['annual_sales_target']" />
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="inquiry_retention_months">Delete inquiries after (months)</x-form.label>
                <x-form.input type="number" min="6" max="120" step="1" name="inquiry_retention_months" :value="$settings['inquiry_retention_months']" />
                <p style="font-size:12px;color:#526071;margin-top:4px;">Leave empty to keep them. Counted from the last update; deletion is permanent. 24 months is a sensible start.</p>
            </div>

            <div style="margin-top:20px;">
                <x-button variant="primary" type="submit">Save Settings</x-button>
            </div>
        </form>
    </x-card>

    <x-card style="max-width:480px;margin-top:16px;">
        <x-form.label for="inquiry_form_url">Public inquiry form</x-form.label>
        <input id="inquiry_form_url" type="text" readonly value="{{ $inquiryFormUrl }}" style="width:100%;font-size:12px;border-radius:8px;border:1px solid #D3DCE6;">
        <p style="font-size:12px;color:#526071;margin-top:4px;">Link to this from your website or social pages. <a href="{{ $inquiryFormUrl }}" target="_blank" style="color:#0369A1;">Open form</a></p>
    </x-card>
@endsection
