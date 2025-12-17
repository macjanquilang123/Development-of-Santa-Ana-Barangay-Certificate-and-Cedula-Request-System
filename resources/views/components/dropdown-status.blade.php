@props(['value', 'id' => 'status', 'name' => 'status'])

<select id="{{$id}}" name="{{$name}}" onchange="changeColor(event)" class='border-none focus:outline-none active:outline-none
    rounded-md  text-white  border-gray-300 h-[2.05rem] min-h-[2.05rem] text-sm
    py-1 select'>
    <option {{ $value=='On Process' ? $attributes->merge(['selected' => true]) : '' }} value="On Process">On Process
    </option>
    <option {{ $value=='Ready to Pickup' ? $attributes->merge(['selected' => true]) : '' }}
        value="Ready to Pickup">Ready to Pickup</option>
    <option {{ $value=='Released' ? $attributes->merge(['selected' => true]) : '' }} value="Released">Released</option>
    <option {{ $value=='Rejected' ? $attributes->merge(['selected' => true]) : '' }} value="Rejected">Rejected
    </option>
</select>