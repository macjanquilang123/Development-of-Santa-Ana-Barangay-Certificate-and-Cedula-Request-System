@props(['sex'])
<div>
    <option value="Male" {{ $sex == 'Male' ? $attributes->merge(['selected' => true]) : '' }}>Male</option>
    <option value="Female" {{ $sex == 'Female' ? $attributes->merge(['selected' => true]) : '' }}>Female</option>
</div>
