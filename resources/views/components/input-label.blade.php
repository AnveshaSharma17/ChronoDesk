<label {{ $attributes->merge(['class' => 'block text-xs font-semibold mb-1']) }} style="color:#262626;">
    {{ $value ?? $slot }}
</label>
