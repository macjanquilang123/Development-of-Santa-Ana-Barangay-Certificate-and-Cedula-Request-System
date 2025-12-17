@vite(['resources/css/app.css', 'resources/js/app.js'])

<x-app-layout class="flex flex-col">
    <x-breadcrumbs iconName="supervisor_account">
        <ul>
            <li>Staff</li>
        </ul>
    </x-breadcrumbs>

    @include('captain.partials.create-staff-form')
    <!-- Cedula Request Table -->
    <div class="flex flex-col mt-4 bg-white md:flex-1 2xl:flex-none 2xl:h-3/4 drop-shadow">
        <x-header name="Staff">
            <x-slot:actions>
                    <x-icon-button onclick="create_staff.showModal()" iconStart class="bg-green-500 hover:bg-green-600"
                        iconName="add_circle">
                        ADD
                    </x-icon-button>
                         {{-- Search feature --}}
                         <x-search-item search="{{request()->get('search', '')}}" route="{{ route('cap-search-staff') }}" />
            </x-slot:actions>
        </x-header>

        <div class="overflow-x-auto min-h-[30rem] md:flex-1">
            <table class="table text-center rounded-none table-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NAME</th>
                        <th>EMAIL</th>
                        <th>CONTACT NUMBER</th>
                        <th>DATE CREATED</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody class="relative">
                    @forelse ($users as $user)
                    <tr class="hover text-nowrap">
                        <th>{{ $user->id }}</th>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->contact_number }}</td>
                        <td>{{ $user->created_at }}</td>
                        <td class="space-x-1">
                            <form onsubmit="deleteAnnouncement(event)" class="mb-0" method="post"
                                action="{{ route('captain.staff.delete', ['staff' => $user->id]) }}">
                                @csrf
                                @method('delete')
                                <x-icon-button type="submit" class="bg-red-600 hover:bg-red-800" iconName="delete">
                                    DELETE</x-icon-button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <x-empty-label>No Staff Created</x-empty-label>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Footer -->
        <div class="flex items-center justify-center py-2">
            {{-- Pagination buttons --}}
            @if ($users->links()->paginator->hasPages())
            {{ $users->onEachSide(0)->links('pagination.default') }}
            @endif
        </div>
    </div>

    {{-- Show confirmation alert --}}
    <script>
        function deleteAnnouncement(e) {
            //access the form element
            const form = e.target;
            // intercept the submission
            e.preventDefault();
            // ask confirmation
            Swal.fire({
            title: "Are you sure you want to delete it?",
            showCancelButton: true,
            confirmButtonColor: "#22c55e",
            cancelButtonColor: "#d33",
            icon: "warning",
            cancelButtonText: "Cancel",
            confirmButtonText: "Confirm",
            }).then((result) => {
            if (result.isConfirmed) {
                //show success alert
                Swal.fire({
                title: "Deleted",
                text: "You have successfully deleted request.",
                icon: "success"
                });
                // if confirmed then submit form
                form.submit();
            }
            });
        }
    </script>
</x-app-layout>