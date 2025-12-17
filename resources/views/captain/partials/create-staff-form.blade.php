<dialog id="create_staff" class="px-2 modal">
    <div
        class="w-full max-w-4xl max-h-screen rounded-none md:rounded-lg md:max-h-[calc(100vh - 5em)] p-0 md:w-11/12 modal-box">
        <x-header name="Staff" />
        <!-- Form -->
        <form onsubmit="createStaff(event)" class="px-4 pt-4 md:px-6" method="POST"
            action="{{ route('captain.staff.submit') }}" id="createStaffForm">
            @csrf
            <!-- Label -->
            <div class="flex items-center mb-4 font-semibold gap-x-2">
                <div class="w-1.5 h-8  bg-gray-600"></div>
                <h2>PERSONAL INFORMATION</h2>
            </div>
            <div class="grid md:grid-cols-2 gap-x-2">
                <!-- Name -->
                <div class="space-y-1.5">
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input class="w-full" id="name" type="text" name="name" value="" required />
                </div>
                <!-- Email -->
                <div class="space-y-1.5">
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input class="w-full" id="email" type="email" name="email" value="" required />
                </div>
                <!-- Contact Number -->
                <div class="space-y-1.5  md:col-span-2 md:max-w-[50%] pr-1.5">
                    <x-input-label for="contact" :value="__('Contact Number')" />
                    <x-text-input class="w-full" id="contact" type="number" minlength="10" name="contact"
                        value="" required />
                </div>
            </div>

            <!-- Label -->
            <div class="flex items-center mt-8 mb-4 font-semibold gap-x-2">
                <div class="w-1.5 h-8  bg-gray-600"></div>
                <h2>PASSWORD</h2>
            </div>

            <x-alert variant="warning"
                message="Please note that the password will not be shown again after creation. Make sure to write it down as possible." />
            <x-alert variant="info" message="Ensure your password: Minimum 8 characters and mix letters & numbers." />

            <div class="grid md:grid-cols-2 gap-x-2">
                <!-- Password -->
                <div class="space-y-1.5">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input class="w-full" id="password" type="password"
                        pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d!@#$%^&*()_+\-=\[\]{};':\\|,.<>\/?]{8,}$" name="password"
                        minlength="8" value="" required />
                </div>
                <!-- Confirm Password -->
                <div class="space-y-1.5">
                    <x-input-label for="confirm_password" :value="__('Confirm Password')" />
                    <x-text-input class="w-full" id="confirm_password"
                        pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d!@#$%^&*()_+\-=\[\]{};':\\|,.<>\/?]{8,}$" name="password"
                        minlength="8" type="password" name="password_confirmation" value="" required />
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end mt-12 modal-action">
                <x-primary-button onclick="create_staff.close()" type="button"
                    class="w-full text-white bg-red-500 focus:outline-red-500 active:outline-red-500 hover:bg-red-900 md:w-28">
                    Close</x-primary-button>
                <x-primary-button type="submit"
                    class="w-full text-white bg-green-500 focus:outline-green-500 active:outline-green-500 hover:bg-green-900 md:w-28">
                    Create</x-primary-button>
            </div>
            {{-- If staff form password is successfully updated --}}
            @if (session('status') === 'password-updated')
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        // display success alert
                        Swal.fire({
                            title: "Staff Created",
                            icon: "success",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    });
                </script>
            @endif
        </form>
    </div>


    {{-- Confirmation alert after submitting create staff form --}}
    <script>
        function createStaff(e) {
            const form = e.target; //access form element
            const password = form.querySelector('#password').value; //access password element
            const confirmPassword = form.querySelector('#confirm_password').value; //access confirm_pass element

            //verify if pass and confirm pass matched
            //if not matched then display not matched alert 
            if (password !== confirmPassword) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    target: document.getElementById('create_staff'),
                    text: 'Password confirmation does not match!',
                });
                e.preventDefault();
                return;
            }
            //if matched then submit form
            e.preventDefault();
            form.submit();
        }
    </script>
</dialog>
