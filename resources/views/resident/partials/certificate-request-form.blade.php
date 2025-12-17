<dialog id="certificate_req_form" class="modal">
    <div
        class="w-full max-w-5xl max-h-screen rounded-none sm:rounded-lg sm:max-h-[calc(100vh - 5em)] p-0 sm:w-11/12 modal-box">
        <x-header name="Certificate Request Form" />
        <!-- Form -->
        <form onsubmit="submitRecord(event, 'certificate_req_form')" class="px-4 pt-4 space-y-10" method="POST"
            action="{{ route('certificates.submit') }}" enctype="multipart/form-data">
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
                        <x-text-input class="w-full" id="name" type="text" name="name" required
                            value="{{ Auth::user()->name }}" />
                    </div>
                    <!-- Age -->
                    <div>
                        <x-input-label for="age" :value="__('Age')" />
                        <x-text-input class="w-full" id="age" type="number" name="age" />
                    </div>
                    <!-- Civil Status -->
                    <div>
                        <x-input-label for="civil_status" :value="__('Civil Status')" />
                        <select name="civil_status" id="civil_status"
                            class="w-full min-h-0 border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
                            <x-show-civil-status status="{{ Auth::user()->civil_status }}" />
                        </select>
                    </div>
                    <!-- Citizenship -->
                    <div>
                        <x-input-label for="citizenship" :value="__('Citizenship')" />
                        <x-text-input class="w-full" id="citizenship" type="text" name="citizenship"
                            value="{{ Auth::user()->citizenship }}" />
                    </div>
                    <!-- Zone -->
                    <div>
                        <x-input-label for="zone" :value="__('Zone')" />
                        <select name="zone" id="zone" required
                            class="w-full min-h-0 border focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none rounded-md border-gray-300 select-md max-h-[42px] select">
                            <option value="Zone 1">Zone 1</option>
                            <option value="Zone 2">Zone 2</option>
                            <option value="Zone 3">Zone 3</option>
                            <option value="Zone 4">Zone 4</option>
                            <option value="Zone 5">Zone 5</option>
                            <option value="Zone 6">Zone 6</option>
                            <option value="Zone 7">Zone 7</option>
                            <option value="Zone 8">Zone 8</option>
                        </select>
                    </div>
                    <!-- Barangay -->
                    <div>
                        <x-input-label for="barangay" :value="__('Barangay')" />
                        <x-text-input class="w-full" id="barangay" type="text" name="barangay" required />
                    </div>
                    <!-- Municipality -->
                    <div>
                        <x-input-label for="municipality" :value="__('Municipality')" />
                        <x-text-input class="w-full" id="municipality" type="text" name="municipality" required />
                    </div>
                    <!-- Province -->
                    <div>
                        <x-input-label for="province" :value="__('Province')" />
                        <x-text-input class="w-full" id="province" type="text" name="province" required />
                    </div>
                    <!-- Sex -->
                    <div>
                        <x-input-label for="sex" :value="__('Sex')" />
                        <select name="sex" id="sex" required
                            class="w-full min-h-0  border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
                            <x-dropdown-option-sex />
                        </select>
                    </div>
                </div>
            </section>

            <!-- CERTIFICATION INFORMATION -->
            <section class="relative">
                <!-- Label -->
                <div class="flex justify-between mb-2 font-semibold gap-x-2">
                    <div class="flex items-center gap-x-2">
                        <div class="w-1.5 h-8 bg-gray-600"></div>
                        <h2>CERTIFICATION INFORMATION</h2>
                    </div>
                    <div>
                        <x-alert class="hidden md:flex" message="Accepts png, jpeg, jpg, pdf, & docx." />
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Purpose -->
                    <div>
                        <x-input-label for="purpose" :value="__('Purpose')" />
                        <x-text-input class="w-full" id="purpose" type="text" name="purpose" required />
                    </div>
                    <!-- Certificate Type -->
                    <div>
                        <x-input-label for="certificate-type" :value="__('Certificate Type')" />
                        <select name="certificate_type" id="certificate-type" required
                            class="w-full min-h-0 border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
                            <option value="Barangay Indigency">Barangay Indigency</option>
                            <option value="Barangay Certification">Barangay Certification</option>
                        </select>
                    </div>
                    <!-- Zone Clearance -->
                    <div>
                        <x-alert class="md:hidden" message="Accepts png, jpeg, jpg, pdf, & docx." />
                        <x-input-label for="zone-clearance" :value="__('Zone Clearance')" />
                        <x-text-input
                            class="w-full file-input focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none min-h-0 file-input-md file-input-bordered max-h-[42px]"
                            id="zone-clearance" type="file" name="zone_clearance" required />
                    </div>
            </section>

            <!-- Actions -->
            <div class="flex justify-end modal-action">
                {{-- Close form modal --}}
                <x-primary-button onclick="certificate_req_form.close()" type="button"
                    class="w-full text-white bg-red-500 focus:outline-red-500 active:outline-red-500 hover:bg-red-900 md:w-28">
                    Close</x-primary-button>
                {{-- Submit form modal --}}
                <x-primary-button type="submit"
                    class="w-full text-white bg-green-500 focus:outline-green-500 active:outline-green-500 hover:bg-green-900 md:w-28">
                    Submit</x-primary-button>
            </div>
        </form>
    </div>


    {{-- Show confirmation alert --}}
    <script>
        function submitRecord(e, targetContainer) {
            //access the form element
            const form = e.target;
            // intercept the submission
            e.preventDefault();
            // ask confirmation
            Swal.fire({
                title: "Are you sure you want to submit?",
                showCancelButton: true,
                confirmButtonColor: "#22c55e",
                cancelButtonColor: "#d33",
                cancelButtonText: "Cancel",
                confirmButtonText: "Confirm",
                icon: "question",
                target: document.getElementById(targetContainer),
            }).then((result) => {
                if (result.isConfirmed) {
                    //show success alert
                    Swal.fire({
                        title: "Submitted",
                        icon: "success",
                        showConfirmButton: false,
                        target: document.getElementById(targetContainer),
                        timer: 2000
                    });
                    // if confirmed then submit form
                    form.submit();
                }
            });
        }
    </script>
</dialog>