<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#800000] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#722f37] focus:bg-[#722f37] active:bg-[#5c1515] focus:outline-none focus:ring-2 focus:ring-[#800000] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
