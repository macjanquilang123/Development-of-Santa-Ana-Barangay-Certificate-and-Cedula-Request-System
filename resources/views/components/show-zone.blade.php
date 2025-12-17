@props(['zone'])
<div>
    <option value="Zone 1" {{ $zone == 'Zone 1' ? $attributes->merge(['selected' => true]) : '' }}>Zone 1</option>
    <option value="Zone 2" {{ $zone == 'Zone 2' ? $attributes->merge(['selected' => true]) : '' }}>Zone 2</option>
    <option value="Zone 3" {{ $zone == 'Zone 3' ? $attributes->merge(['selected' => true]) : '' }}>Zone 3</option>
    <option value="Zone 4" {{ $zone == 'Zone 4' ? $attributes->merge(['selected' => true]) : '' }}>Zone 4</option>
    <option value="Zone 5" {{ $zone == 'Zone 5' ? $attributes->merge(['selected' => true]) : '' }}>Zone 5</option>
    <option value="Zone 6" {{ $zone == 'Zone 6' ? $attributes->merge(['selected' => true]) : '' }}>Zone 6</option>
    <option value="Zone 7" {{ $zone == 'Zone 7' ? $attributes->merge(['selected' => true]) : '' }}>Zone 7</option>
    <option value="Zone 8" {{ $zone == 'Zone 8' ? $attributes->merge(['selected' => true]) : '' }}>Zone 8</option>
</div>
