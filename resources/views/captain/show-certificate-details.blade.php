<x-app-layout class="flex flex-col gap-y-4">
    <x-breadcrumbs iconName="description">
        <ul>
            <li>Certificate</li>
            <li>Specific Record</li>
        </ul>
    </x-breadcrumbs>

    <div class="flex-1 w-full mx-auto bg-white rounded-none max-w-7xl 2xl:flex-none 2xl:h-3/4">
        <x-header name="Certificate Request" />
        <!-- Form -->
        <form class="md:h-[calc(100%-44px)] flex flex-col justify-between gap-8 p-4 md:p-8" method="POST">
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
                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input disabled class="w-full input-disabled" id="name" type="text" name="name"
                            value="{{ $name }}" />
                    </div>
                    <!-- Age -->
                    <div>
                        <x-input-label for="age" :value="__('Age')" />
                        <x-text-input disabled class="w-full input-disabled" id="age" type="text" name="age" value="{{ $age }}"/>
                    </div>
                    <!-- Civil Status -->
                    <div>
                        <x-input-label for="civil_status" :value="__('Civil Status')" />
                        <select name="civil_status" id="civil_status" disabled
                            class="w-full min-h-0 border rounded-md disabled:bg-neutral-200/70 disabled:text-gray-500 disabled:border-slate-400/60  focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
                            <x-show-civil-status status="{{ $civilStatus }}" />
                        </select>
                    </div>
                    <!-- Citizenship -->
                    <div>
                        <x-input-label for="citizenship" :value="__('Citizenship')" />
                        <x-text-input disabled class="w-full input-disabled" id="citizenship" type="text" name="citizenship"
                        value="{{ $citizenship }}" />
                    </div>
                    <!-- Zone -->
                    <div>
                        <x-input-label for="zone" :value="__('Zone')" />
                        <select name="zone" id="zone" disabled
                            class="w-full min-h-0 border disabled:bg-neutral-200/70 disabled:text-gray-500 disabled:border-slate-400/60  focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none rounded-md border-gray-300 select-md max-h-[42px] select">
                            <x-show-zone zone="{{ $zone }}" />
                        </select>
                    </div>
                    <!-- Barangay -->
                    <div>
                        <x-input-label for="barangay" :value="__('Barangay')" />
                        <x-text-input disabled class="w-full input-disabled" id="barangay" type="text" name="barangay"
                            value="{{ $barangay }}" />
                    </div>
                    <!-- Municipality -->
                    <div>
                        <x-input-label for="municipality" :value="__('Municipality')" />
                        <x-text-input disabled class="w-full input-disabled" id="municipality" type="text"
                            name="municipality" value="{{ $municipality }}" />
                    </div>
                    <!-- Province -->
                    <div>
                        <x-input-label for="province" :value="__('Province')" />
                        <x-text-input disabled class="w-full input-disabled" id="province" type="text" name="province"
                            value="{{ $province }}" />
                    </div>
                    <!-- Sex -->
                    <div>
                        <x-input-label for="sex" :value="__('Sex')" />
                        <select disabled name="sex" id="sex"
                            class="w-full min-h-0  disabled:bg-neutral-200/70 disabled:text-gray-500 disabled:border-slate-400/60   border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
                            <x-show-sex sex="{{ $sex }}" />
                        </select>
                    </div>
                </div>
            </section>

            <!-- CERTIFICATION INFORMATION -->
            <section>
                <!-- Label -->
                <div class="flex items-center mb-4 font-semibold gap-x-2">
                    <div class="w-1.5 h-8 bg-gray-600"></div>
                    <h2>CERTIFICATION INFORMATION</h2>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Purpose -->
                    <div>
                        <x-input-label for="purpose" :value="__('Purpose')" />
                        <x-text-input disabled class="w-full input-disabled" id="purpose" type="text" name="purpose"
                            value="{{ $purpose }}" />
                    </div>
                    <!-- Certificate Type -->
                    <div>
                        <x-input-label for="certificate-type" :value="__('Certificate Type')" />
                        <select name="certificate_type" id="certificate-type" disabled
                            class="w-full min-h-0  disabled:bg-neutral-200/70 disabled:text-gray-500 disabled:border-slate-400/60  border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
                            <x-show-cert-type type="{{ $requestType }}" />
                        </select>
                    </div>

            </section>

            <!-- Actions -->
            <div class="flex md:self-end gap-x-3">
                    
                <x-primary-button onclick="window.location='{{ route('captain.certificates.table')}}'" type="button"
                    class="w-full text-white bg-red-500 focus:outline-red-500 active:outline-red-500 hover:bg-red-900 md:w-28">
                    Close</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
