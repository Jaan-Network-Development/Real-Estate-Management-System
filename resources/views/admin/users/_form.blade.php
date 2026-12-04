@php $isEdit = $user->exists; @endphp
<x-form.label for="name">Name</x-form.label>
<x-form.input name="name" :value="$user->name" required />

<div style="margin-top:16px;">
    <x-form.label for="email">Email</x-form.label>
    <x-form.input type="email" name="email" :value="$user->email" required />
</div>

<div style="margin-top:16px;">
    <x-form.label for="password">Password {{ $isEdit ? '(leave blank to keep current)' : '' }}</x-form.label>
    <x-form.input type="password" name="password" />
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:16px;">
    <div>
        <x-form.label for="role">Role</x-form.label>
        <x-form.select name="role" :value="$user->role ?: 'agent'" :options="['agent' => 'Agent', 'admin' => 'Admin']" />
    </div>
    <div>
        <x-form.label for="phone">Phone</x-form.label>
        <x-form.input name="phone" :value="$user->phone" />
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:16px;">
    <div>
        <x-form.label for="employee_code">Company ID</x-form.label>
        <x-form.input name="employee_code" :value="$user->employee_code" />
    </div>
    <div>
        <x-form.label for="designation">Designation</x-form.label>
        <x-form.input name="designation" :value="$user->designation" />
    </div>
</div>

<div style="margin-top:16px;">
    <x-form.label for="color">Calendar color</x-form.label>
    <input type="color" name="color" value="{{ old('color', $user->color ?: '#0B6B4F') }}" style="width:60px;height:36px;border-radius:8px;border:1px solid #E3E7E4;padding:2px;">
</div>

<div style="margin-top:16px;">
    <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#4A5450;">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->exists ? $user->is_active : true))>
        Active
    </label>
</div>
