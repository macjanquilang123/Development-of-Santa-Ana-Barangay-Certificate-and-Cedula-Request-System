<x-app-layout class="flex flex-col gap-y-4">
    <!-- Scripts -->
    <x-breadcrumbs iconName="description">
        <ul>
            <li>Certificate</li>
            <li>Specific Record</li>
        </ul>
    </x-breadcrumbs>

    <div class="flex-1 w-full mx-auto bg-white rounded-none max-w-7xl 2xl:flex-none 2xl:h-3/4">
        <x-header name="Certificate Request" />
        <!-- Form -->
        <form onsubmit="updateRecord(event)"
            class="md:h-[calc(100%-44px)] flex flex-col justify-between gap-8 p-4 md:p-8" method="POST"
            action="{{ route('certificates.update', ['certificate' => $id]) }}">
            @csrf
            @method('put')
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
                        <x-text-input class="w-full" id="name" type="text" name="name" value="{{ $name }}" />
                    </div>
                    <!-- Age -->
                    <div>
                        <x-input-label for="age" :value="__('Age')" />
                        <x-text-input class="w-full" id="age" type="text" name="age" value="{{ $age }}"/>
                    </div>
                    <!-- Civil Status -->
                    <div>
                        <x-input-label for="civil_status" :value="__('Civil Status')" />
                        <select name="civil_status" id="civil_status"
                            class="w-full min-h-0 border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
                            <x-show-civil-status status="{{ $civilStatus }}" />
                        </select>
                    </div>
                    <!-- Citizenship -->
                    <div>
                        <x-input-label for="citizenship" :value="__('Citizenship')" />
                        <x-text-input class="w-full" id="citizenship" type="text" name="citizenship"
                        value="{{ $citizenship }}" />
                    </div>
                    <!-- Zone -->
                    <div>
                        <x-input-label for="zone" :value="__('Zone')" />
                        <select name="zone" id="zone"
                            class="w-full min-h-0 border focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none rounded-md border-gray-300 select-md max-h-[42px] select">
                            <x-show-zone zone="{{ $zone }}" />
                        </select>
                    </div>
                    <!-- Barangay -->
                    <div>
                        <x-input-label for="barangay" :value="__('Barangay')" />
                        <x-text-input class="w-full" id="barangay" type="text" name="barangay"
                            value="{{ $barangay }}" />
                    </div>
                    <!-- Municipality -->
                    <div>
                        <x-input-label for="municipality" :value="__('Municipality')" />
                        <x-text-input class="w-full" id="municipality" type="text" name="municipality"
                            value="{{ $municipality }}" />
                    </div>
                    <!-- Province -->
                    <div>
                        <x-input-label for="province" :value="__('Province')" />
                        <x-text-input class="w-full" id="province" type="text" name="province"
                            value="{{ $province }}" />
                    </div>
                    <!-- Sex -->
                    <div>
                        <x-input-label for="sex" :value="__('Sex')" />
                        <select name="sex" id="sex"
                            class="w-full min-h-0  border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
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
                        <x-text-input class="w-full" id="purpose" type="text" name="purpose" value="{{ $purpose }}" />
                    </div>
                    <!-- Certificate Type -->
                    <div>
                        <x-input-label for="certificate-type" :value="__('Certificate Type')" />
                        <select name="request_type" id="certificate-type"
                            class="w-full min-h-0 border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
                            <x-show-cert-type type="{{ $requestType }}" />
                        </select>
                    </div>

            </section>

            <!-- Actions -->
            <div class="flex md:self-end gap-x-3">
                {{-- Close Button: when clicked navigate back to cert request page --}}
                <x-primary-button onclick="window.location='{{ route('certificates.table')}}'" type="button"
                    class="w-full text-white bg-red-500 focus:outline-red-500 active:outline-red-500 hover:bg-red-900 md:w-28">
                    Close</x-primary-button>
                {{-- Update Button: when clicked update the specific record --}}
                <x-primary-button type="submit"
                    class="w-full text-white bg-green-500 focus:outline-green-500 active:outline-green-500 hover:bg-green-900 md:w-28">
                    Update</x-primary-button>
            </div>
        </form>
    </div>

    {{-- Show confirmation alert --}}
    <script>
        function updateRecord(e) {
            const form = e.target;
             // intercept the submission
            e.preventDefault();
            // ask confirmation
            Swal.fire({
                title: "Do you want to save the changes?",
                showCancelButton: true,
                confirmButtonColor: "#22c55e",
                cancelButtonColor: "#d33",
                cancelButtonText: "Cancel",
                confirmButtonText: "Confirm",
                icon: "question",
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Updated",
                        icon: "success",
                        showConfirmButton: false,
                    });
                    // if confirmed then submit form
                    form.submit();
                }
            });
        }
    </script>
</x-app-layout>