@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-[#800000] focus:ring-[#800000] rounded-md shadow-sm']) }}>
