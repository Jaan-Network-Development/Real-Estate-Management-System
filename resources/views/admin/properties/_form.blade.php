@php
    $selectedCategories = old('categories', $property->categories->pluck('id')->all());
    $selectedAmenities = old('amenities', $property->amenities->pluck('id')->all());
@endphp

<div class="grid grid-cols-1 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)] gap-4">
    <x-card>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div style="grid-column:1 / -1;">
                <x-form.label for="title" required>Title</x-form.label>
                <x-form.input name="title" :value="$property->title" required />
            </div>

            <div>
                <x-form.label for="type" required>Type</x-form.label>
                <x-form.select name="type" :value="$property->type" :options="['house' => 'House', 'land' => 'Land', 'apartment' => 'Apartment', 'condominium' => 'Condominium', 'villa' => 'Villa', 'commercial' => 'Commercial']" />
            </div>

            <div>
                <x-form.label for="location_id">Location</x-form.label>
                <x-form.select name="location_id" :value="$property->location_id" placeholder="— Select —" :options="$locations->pluck('name', 'id')" />
            </div>

            <div>
                <x-form.label for="size_value" required>Size</x-form.label>
                <x-form.input type="number" step="0.01" name="size_value" :value="$property->size_value" />
            </div>

            <div>
                <x-form.label for="size_unit" required>Size unit</x-form.label>
                <x-form.select name="size_unit" :value="$property->size_unit" :options="['perches' => 'Perches', 'sqft' => 'Sq.ft']" />
            </div>

            <div>
                <x-form.label for="bedrooms">Bedrooms</x-form.label>
                <x-form.input type="number" name="bedrooms" :value="$property->bedrooms" />
            </div>

            <div>
                <x-form.label for="bathrooms">Bathrooms</x-form.label>
                <x-form.input type="number" name="bathrooms" :value="$property->bathrooms" />
            </div>

            <div>
                <x-form.label for="listing_type">Listing</x-form.label>
                <x-form.select name="listing_type" :value="$property->listing_type ?? 'sale'" :options="['sale' => 'Sale', 'rent' => 'Rent']" />
            </div>

            <div>
                <x-form.label for="map_url">Location sharing link (https)</x-form.label>
                <x-form.input type="url" name="map_url" :value="$property->map_url" />
            </div>

            @if(! $property->exists || $property->ownerVisibleTo(auth()->user()))
                <div>
                    <x-form.label for="owner_name">Owner name</x-form.label>
                    <x-form.input name="owner_name" :value="$property->owner_name" />
                </div>
                <div>
                    <x-form.label for="owner_phone">Owner number</x-form.label>
                    <x-form.input name="owner_phone" :value="$property->owner_phone" />
                </div>
                <div style="grid-column:1 / -1;">
                    <x-form.label for="owner_address">Owner address</x-form.label>
                    <x-form.input name="owner_address" :value="$property->owner_address" />
                </div>
            @endif

            <div style="grid-column:1 / -1;">
                <x-form.label for="description">Description</x-form.label>
                <x-form.textarea name="description" :rows="5">{{ $property->description }}</x-form.textarea>
            </div>
        </div>
    </x-card>

    <div style="display:flex;flex-direction:column;gap:16px;">
        <x-card>
            <x-form.label for="status" required>Status</x-form.label>
            <x-form.select name="status" :value="$property->status ?: 'draft'" :options="\App\Models\Property::STATUSES" />

            <div style="margin-top:16px;">
                <x-form.label for="price" required>Price (LKR)</x-form.label>
                <x-form.input type="number" step="0.01" name="price" :value="$property->price" />
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="rental_price">Rental price / month (LKR)</x-form.label>
                <x-form.input type="number" step="0.01" name="rental_price" :value="$property->rental_price" />
            </div>

            <label style="display:flex;gap:8px;align-items:center;margin-top:12px;font-size:13px;">
                <input type="hidden" name="negotiable" value="0">
                <input type="checkbox" name="negotiable" value="1" @checked(old('negotiable', $property->negotiable))> Price is negotiable
            </label>

            <div style="margin-top:16px;">
                <x-form.label for="address">Address</x-form.label>
                <x-form.input name="address" :value="$property->address" />
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="agent_id">Agent</x-form.label>
                <x-form.select name="agent_id" :value="$property->agent_id" placeholder="— Unassigned —" :options="$agents->pluck('name', 'id')" />
            </div>

            <div style="margin-top:16px;">
                <x-form.label for="listed_date" required>Listed date</x-form.label>
                <x-form.input type="date" name="listed_date" :value="optional($property->listed_date)->format('Y-m-d') ?? now()->format('Y-m-d')" />
            </div>
        </x-card>

        <x-card>
            <x-form.label>Categories</x-form.label>
            <div style="display:flex;flex-direction:column;gap:6px;">
                @foreach($categories as $category)
                    <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#334155;">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}" @checked(in_array($category->id, $selectedCategories))>
                        {{ $category->name }}
                    </label>
                @endforeach
            </div>
        </x-card>

        <x-card>
            <x-form.label>Amenities</x-form.label>
            <div style="display:flex;flex-direction:column;gap:6px;">
                @foreach($amenities as $amenity)
                    <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#334155;">
                        <input type="checkbox" name="amenities[]" value="{{ $amenity->id }}" @checked(in_array($amenity->id, $selectedAmenities))>
                        {{ $amenity->name }}
                    </label>
                @endforeach
            </div>
        </x-card>
    </div>
</div>
