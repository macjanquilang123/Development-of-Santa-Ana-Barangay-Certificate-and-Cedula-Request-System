<div>
    <option value="Single" {{ Auth::user()->civil_status == 'Single' ? $attributes->merge(['selected' => true]) : '' }}>
        Single
    </option>
    <option value="Married" {{ Auth::user()->civil_status == 'Married' ? $attributes->merge(['selected' => true]) : '' }}>
        Married
    </option>
    <option value="Divorced" {{ Auth::user()->civil_status == 'Divorced' ? $attributes->merge(['selected' => true]) : '' }}>
        Divorced
    </option>
    <option value="Widowed" {{ Auth::user()->civil_status == 'Widowed' ? $attributes->merge(['selected' => true]) : '' }}>
        Widowed
    </option>
</div>

