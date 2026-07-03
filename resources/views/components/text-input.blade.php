@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-350 focus:border-teal-500 focus:ring-teal-500/50 rounded-lg shadow-sm text-slate-800 text-sm py-2 px-3 transition duration-150']) }}>
