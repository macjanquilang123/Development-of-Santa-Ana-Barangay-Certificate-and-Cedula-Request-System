<div>
    <option value="Male"  {{ Auth::user()->sex == 'Male' ? $attributes->merge(['selected' => true]) : '' }}>
        Male
    </option>

    <option value="Female"  {{ Auth::user()->sex == 'Female' ? $attributes->merge(['selected' => true]) : '' }}>
        Female
    </option>
</div>
