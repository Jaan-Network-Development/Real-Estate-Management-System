@php $r = $customer->requirements ?? []; @endphp
<x-card style="margin-top:16px;">
    <div style="font-size:15px;font-weight:600;margin-bottom:12px;">Client requirements</div>
    <form method="POST" action="{{ route('admin.customers.requirements', $customer) }}">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
            <div><x-form.label for="listing_type">Property</x-form.label><x-form.select name="listing_type" :value="$r['listing_type'] ?? null" placeholder="— Any —" :options="['sale' => 'Sale', 'rent' => 'Rent']" /></div>
            <div><x-form.label for="property_type">Property type</x-form.label><x-form.select name="property_type" :value="$r['property_type'] ?? null" placeholder="— Any —" :options="['house' => 'House', 'apartment' => 'Apartment', 'land' => 'Land', 'condominium' => 'Condominium', 'villa' => 'Villa', 'commercial' => 'Commercial']" /></div>
            <div><x-form.label for="location_id">Location</x-form.label><x-form.select name="location_id" :value="$r['location_id'] ?? null" placeholder="— Any —" :options="$locations->pluck('name', 'id')" /></div>
            <div><x-form.label for="budget">Budget (LKR)</x-form.label><x-form.input type="number" name="budget" :value="$r['budget'] ?? null" /></div>
            <div><x-form.label for="furnishing">Furnishing</x-form.label><x-form.select name="furnishing" :value="$r['furnishing'] ?? null" placeholder="— Any —" :options="['furnished' => 'Furnished', 'unfurnished' => 'Unfurnished']" /></div>
            <div><x-form.label for="size_value">Size</x-form.label><x-form.input type="number" name="size_value" :value="$r['size_value'] ?? null" /></div>
            <div><x-form.label for="size_unit">Unit</x-form.label><x-form.select name="size_unit" :value="$r['size_unit'] ?? 'sqft'" :options="['sqft' => 'Sq.ft', 'sqm' => 'Sq.metres']" /></div>
            <div><x-form.label for="floor">Floor</x-form.label><x-form.input type="number" name="floor" :value="$r['floor'] ?? null" /></div>
            <div><x-form.label for="bedrooms">Bedrooms</x-form.label><x-form.input type="number" name="bedrooms" :value="$r['bedrooms'] ?? null" /></div>
            <div><x-form.label for="bathrooms">Bathrooms</x-form.label><x-form.input type="number" name="bathrooms" :value="$r['bathrooms'] ?? null" /></div>
            <div><x-form.label for="parking">Parking</x-form.label><x-form.input type="number" name="parking" :value="$r['parking'] ?? null" /></div>
            <div><x-form.label for="maintenance_fee">Maintenance fee</x-form.label><x-form.input type="number" name="maintenance_fee" :value="$r['maintenance_fee'] ?? null" /></div>
        </div>
        <div style="display:flex;gap:16px;flex-wrap:wrap;margin:14px 0;font-size:13px;">
            @foreach(\App\Models\Customer::FEATURES as $key => $label)
                <label><input type="checkbox" name="features[]" value="{{ $key }}" @checked(in_array($key, old('features', $r['features'] ?? [])))> {{ $label }}</label>
            @endforeach
        </div>
        <x-button type="submit">Save requirements</x-button>
    </form>

    <form method="POST" action="{{ route('admin.customers.calls', $customer) }}" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-top:20px;">
        @csrf
        <span style="font-size:13px;">Log a call:</span>
        <div style="width:220px;"><x-form.select name="outcome" :options="['positive' => 'Positive response', 'negative' => 'Negative response', 'unresponsive' => 'Unresponsive']" /></div>
        <x-button variant="secondary" type="submit">Log call</x-button>
    </form>
</x-card>
