@props(['status'])
<div>
    <option value="Single" {{ $status == 'Single' ? $attributes->merge(['selected' => true]) : '' }}>
        Single
    </option>
    <option value="Married" {{ $status == 'Married' ? $attributes->merge(['selected' => true]) : '' }}>
        Married
    </option>
    <option value="Divorced" {{ $status == 'Divorced' ? $attributes->merge(['selected' => true]) : '' }}>
        Divorced
    </option>
    <option value="Widowed" {{ $status == 'Widowed' ? $attributes->merge(['selected' => true]) : '' }}>
        Widowed
    </option>
</div>

