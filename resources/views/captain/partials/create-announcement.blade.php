<dialog id="create_announcement" class="md:px-2 modal">
    <div
        class="w-full max-w-4xl rounded-none  md:w-11/12 max-h-screen sm:rounded-lg sm:max-h-[calc(100vh - 5em)] p-0 modal-box">
        <x-header name="Announcement" />
        <!-- Form -->
        <form onsubmit="createAnnouncement(event)" class="p-4 md:p-6" method="POST"
            action="{{ route('captain.announcements.submit') }}" enctype="multipart/form-data">
            @csrf
            <div>
                <!-- Label -->
                <div class="flex items-center mb-4 font-semibold gap-x-2">
                    <div class="w-1.5 h-8  bg-gray-600"></div>
                    <h2>CREATE ANNOUCEMENT captain</h2>
                </div>
                <div class="space-y-4">
                    <!-- Title -->
                    <div class="space-y-1.5">
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input class="w-full max-w-sm" id="title" type="text" name="title" value="" required />
                    </div>

                    <!-- Annoucement Body -->
                    <div class="space-y-1.5">
                        <x-input-label for="body" :value="__('Announcement Body')" />
                        <textarea
                            class="w-full border-gray-300 rounded-md shadow-sm resize-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary dark:focus:border-primaryDark focus:ring-primary dark:focus:ring-primaryDark"
                            rows="8" id="title" name="body"></textarea>
                    </div>

                    <!-- Divider -->
                    <div
                        class="flex items-center max-w-sm py-3 mx-auto text-sm text-gray-800 before:flex-1 before:border-t before:border-gray-200 before:me-6 after:flex-1 after:border-t after:border-gray-200 after:ms-6 dark:text-white dark:before:border-neutral-600 dark:after:border-neutral-600">
                        Or add photo as announcement</div>
                    <x-alert class="sm:mx-auto sm:px-8 sm:max-w-max" message="Accepted formats are png and jpeg." />

                    <div>
                        <input type="file"
                            class="block w-64 text-sm mx-auto file:mr-4 file:rounded-md file:border-0 file:bg-teal-500 file:py-2.5 file:px-4 file:text-sm file:font-semibold file:text-white hover:file:bg-primary-700 focus:outline-none disabled:pointer-events-none disabled:opacity-60 cursor-pointer"
                            name="image" />
                    </div>
                </div>
                <!-- Actions -->
                <div class="flex justify-end mt-12 modal-action">
                    <x-primary-button onclick="create_announcement.close()" type="button"
                        class="w-full text-white bg-red-500 focus:outline-red-500 active:outline-red-500 hover:bg-red-900 md:w-28">
                        Close</x-primary-button>
                    <x-primary-button type="submit"
                        class="w-full text-white bg-green-500 focus:outline-green-500 active:outline-green-500 hover:bg-green-900 md:w-28">
                        Create</x-primary-button>
                </div>
        </form>
    </div>

    {{-- Confirmation alert after submitting create announcement form --}}
    <script>
        function createAnnouncement(e) {
            const form = e.target;

            e.preventDefault();
            //display alert confirmation
            Swal.fire({
                title: "Are you sure you want to submit?",
                showCancelButton: true,
                confirmButtonColor: "#22c55e",
                cancelButtonColor: "#d33",
                cancelButtonText: "Cancel",
                confirmButtonText: "Submit",
                target: document.getElementById('create_announcement'),
            }).then((result) => {
                if (result.isConfirmed) {
                    //if confirmed then display success alert
                    Swal.fire({
                        title: "Created",
                        target: document.getElementById('create_announcement'),
                        icon: "success",
                        showConfirmButton: false,
                    });
                    //then submit form
                    form.submit();
                }
            });
        }
    </script>
</dialog>