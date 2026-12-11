<x-form.label for="name" required>Agency name</x-form.label>
<x-form.input name="name" :value="$agency->name" required />
<div style="margin-top:16px;">
    <x-form.label for="plan_id" required>Plan</x-form.label>
    <x-form.select name="plan_id" :value="$agency->plan_id" :options="$plans->pluck('name', 'id')->all()" />
</div>
<div style="margin-top:16px;">
    <x-form.label for="status" required>Status</x-form.label>
    <x-form.select name="status" :value="$agency->status ?? 'active'" :options="['active' => 'Active', 'suspended' => 'Suspended']" />
</div>
<div style="margin-top:16px;">
    <x-form.label for="subscription_ends_at">Subscription ends (empty = no end date)</x-form.label>
    <x-form.input type="date" name="subscription_ends_at" :value="$agency->subscription_ends_at?->format('Y-m-d')" />
</div>
