@props(['name', 'autocomplete' => 'current-password'])
<div x-data="{ visible: false }" class="relative mt-1">
    <input :type="visible ? 'text' : 'password'" type="password" id="{{ $name }}" name="{{ $name }}" autocomplete="{{ $autocomplete }}" required
        {{ $attributes->merge(['class' => 'block w-full pr-16']) }}>
    <button type="button" @click="visible = ! visible" x-text="visible ? 'Hide' : 'Show'" :aria-pressed="visible.toString()" class="absolute inset-y-0 right-0 px-4 text-xs font-semibold text-slate-500">Show</button>
</div>
