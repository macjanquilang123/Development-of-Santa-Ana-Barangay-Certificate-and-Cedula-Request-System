@props(['type'])
<div>
    <option value="Barangay Indigency" {{ $type == 'Barangay Indigency' ? $attributes->merge(['selected' => true]) : '' }}>Barangay Indigency</option>
    <option value="Barangay Certification" {{ $type == 'Barangay Certification' ? $attributes->merge(['selected' => true]) : '' }}>Barangay Certification</option>
</div>
