@props(['label', 'value', 'icon' => '', 'color' => 'bg-brand-50 text-brand-600'])

<div class="bg-white border border-gray-200 rounded-xl p-4">
    <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-lg flex items-center justify-center text-xl {{ $color }}">{{ $icon }}</div>
        <div>
            <p class="text-xs text-gray-400">{{ $label }}</p>
            <p class="text-xl font-bold text-gray-900">{{ $value }}</p>
        </div>
    </div>
</div>
