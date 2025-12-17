@props(['name' => '', 'address' => '', 'icrNumber' => '', 'civilStatus' => '', 'citizenship' => '', 'sex' => '',
'height' => '', 'weight' => '', 'profession' => '', 'birthPlace' => '', 'birthDate' => ''])

<dialog :class="{'modal-open' : open}" class="modal">
    <div
        class="w-full max-w-5xl max-h-screen rounded-none sm:rounded-lg sm:max-h-[calc(100vh - 5em)] p-0 sm:w-11/12 modal-box">
        <x-header name="View Cedula Request" />
        <!-- Form -->
        <form class="px-4 pt-4 space-y-10">
            @csrf
            <!-- PERSONAL INFO -->
            <section>
                <!-- Label -->
                <div class="flex items-center mb-4 font-semibold gap-x-2">
                    <div class="w-1.5 h-8  bg-gray-600"></div>
                    <h2>PERSONAL INFORMATION</h2>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Name -->
                    <div class="lg:col-span-1">
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input disabled class="w-full border-none bg-neutral-100 input-disabled" id="name"
                            type="text" name="name" value="{{$name}}" />
                    </div>
                    <!-- Address -->
                    <div class="lg:col-span-2">
                        <x-input-label for="address" :value="__('Address')" />
                        <x-text-input disabled class="w-full border-none bg-neutral-100 input-disabled" id="address"
                            type="text" name="address" value="{{$address}}" />
                    </div>
                    <!-- ICR no. -->
                    <div>
                        <x-input-label for="icr_number" :value="__('ICR no.')" />
                        <x-text-input disabled class="w-full border-none bg-neutral-100 input-disabled" id="icr_number"
                            type="text" name="icr-number" value="{{$icrNumber}}" />
                    </div>
                    <!-- Sex -->
                    <div>
                        <x-input-label for="sex" :value="__('Sex')" />
                        <x-text-input disabled class="w-full border-none bg-neutral-100 input-disabled" id="sex"
                            type="text" name="sex" value="{{$sex}}" />
                    </div>
                    <!-- Civil Status -->
                    <div>
                        <x-input-label for="civil_status" :value="__('Civil Status')" />
                        <x-text-input disabled class="w-full border-none bg-neutral-100 input-disabled"
                            id="civil-status" type="text" name="civil-status" value="{{$civilStatus}}" />
                    </div>
                    <!-- Citizenship -->
                    <div>
                        <x-input-label for="citizenship" :value="__('Citizenship')" />
                        <x-text-input disabled class="w-full border-none bg-neutral-100 input-disabled" id="citizenship"
                            type="text" name="citizenship" value="{{ $citizenship}}" />
                    </div>
                    <!-- Height (CM) -->
                    <div>
                        <x-input-label for="height" :value="__('Height (cm)')" />
                        <x-text-input disabled class="w-full border-none bg-neutral-100 input-disabled" id="height"
                            type="number" name="height" value="{{$height}}" />
                    </div>
                    <!-- Weight (KL) -->
                    <div>
                        <x-input-label for="weight" :value="__('Weight (kg)')" />
                        <x-text-input disabled class="w-full border-none bg-neutral-100 input-disabled" id="weight"
                            type="number" name="weight" value="{{$weight}}" />
                    </div>
                    <!-- Profession -->
                    <div>
                        <x-input-label for="profession" :value="__('Profession')" />
                        <x-text-input disabled class="w-full border-none bg-neutral-100 input-disabled" id="profession"
                            type="text" name="profession" value="{{$profession}}" />
                    </div>
                    <!-- Birth Place -->
                    <div>
                        <x-input-label for="birth_place" :value="__('Birth Place')" />
                        <x-text-input disabled class="w-full border-none bg-neutral-100 input-disabled" id="birth_place"
                            type="text" name="birth-place" value="{{$birthPlace}}" />
                    </div>
                    <!-- Birth Date -->
                    <div>
                        <x-input-label for="birth_date" :value="__('Birth Date')" />
                        <x-text-input disabled class="w-full border-none bg-neutral-100 input-disabled" id="birth_date"
                            type="date" name="birth-date" value="{{$birthDate}}" />
                    </div>

                </div>
            </section>

            <!-- Actions -->
            <div class="flex justify-end modal-action">
                <x-primary-button @click="open = false" type="button"
                    class="w-full text-white bg-red-500 focus:outline-red-500 active:outline-red-500 hover:bg-red-900 md:w-28">
                    Close</x-primary-button>
        </form>
    </div>
</dialog>