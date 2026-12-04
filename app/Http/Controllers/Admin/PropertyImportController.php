<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PropertyImportController extends Controller
{
    private const MAX_ROWS = 1000;

    /**
     * Show the CSV upload form.
     */
    public function create(): View
    {
        return view('admin.properties.import');
    }

    /**
     * Parse the uploaded CSV and create properties from it.
     *
     * Expected header row: title,type,location,size_value,size_unit,price,status,bedrooms,bathrooms,listed_date
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'csv' => ['required', 'file', 'mimes:csv,txt', 'max:1024'],
        ]);

        return DB::transaction(fn () => $this->import($request));
    }

    private function import(Request $request): RedirectResponse
    {
        $remaining = $request->user()->agency->remainingQuota('properties');

        $handle = fopen($request->file('csv')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        $header = array_map(fn ($col) => strtolower(trim((string) $col)), $header ?: []);

        $created = 0;
        $skipped = 0;
        $nextNumber = ((int) (Property::query()
            ->selectRaw('MAX(CAST(SUBSTRING(reference_code, 5) AS UNSIGNED)) as max_number')
            ->value('max_number') ?? 1853)) + 1;

        while (($row = fgetcsv($handle)) !== false) {
            $data = count($row) <= count($header) ? array_combine($header, array_pad($row, count($header), null)) : [];

            if ($created >= self::MAX_ROWS || ($remaining !== null && $created >= $remaining) || ! $this->isValidRow($data)) {
                $skipped++;

                continue;
            }

            $location = null;
            if (! empty($data['location'])) {
                $location = Location::query()->firstOrCreate(
                    ['slug' => Str::slug($data['location'])],
                    ['name' => $data['location']]
                );
            }

            Property::create([
                'reference_code' => 'REF-'.$nextNumber++,
                'title' => $data['title'],
                'type' => in_array($data['type'], ['house', 'land', 'apartment', 'commercial', 'condominium', 'villa'], true) ? $data['type'] : 'house',
                'location_id' => $location?->id,
                'size_value' => (float) ($data['size_value'] ?? 0),
                'size_unit' => ($data['size_unit'] ?? 'sqft') === 'perches' ? 'perches' : 'sqft',
                'price' => (float) ($data['price'] ?? 0),
                'status' => in_array($data['status'] ?? null, ['available', 'reserved', 'sold', 'draft'], true) ? $data['status'] : 'draft',
                'bedrooms' => ($data['bedrooms'] ?? '') !== '' ? (int) $data['bedrooms'] : null,
                'bathrooms' => ($data['bathrooms'] ?? '') !== '' ? (int) $data['bathrooms'] : null,
                'listed_date' => ! empty($data['listed_date']) ? $data['listed_date'] : now(),
            ]);

            $created++;
        }

        fclose($handle);

        return redirect()->route('admin.properties.index')
            ->with('success', "Imported {$created} properties.".($skipped ? " Skipped {$skipped} rows (invalid, or over the import or plan limit)." : ''));
    }

    /**
     * @param  array<string, string|null>  $data
     */
    private function isValidRow(array $data): bool
    {
        return Validator::make($data, [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'size_value' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'listed_date' => ['nullable', 'date'],
        ])->passes();
    }
}
