@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#D3DCE6] focus:border-[#0369A1] focus:ring-[#0369A1] rounded-full px-4 shadow-sm']) }}>
