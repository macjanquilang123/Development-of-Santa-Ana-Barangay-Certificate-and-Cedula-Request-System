@vite(['resources/css/app.css', 'resources/js/app.js'])

<x-app-layout class="flex flex-col">
    <x-breadcrumbs iconName="article">
        <ul>
            <li>Cedula Request</li>
        </ul>
    </x-breadcrumbs>
    <!-- Cedula Request Table -->
    <div class="flex flex-col mt-4 bg-white md:flex-1 2xl:flex-none 2xl:h-3/4 drop-shadow">
        <x-header name="Cedula Request" class="py-2.5">
            <x-slot:actions>
                {{-- Search feature --}}
                <x-search-item search="{{request()->get('search', '')}}" route="{{ route('staff-search-ced') }}" />
            </x-slot:actions>
        </x-header>
        <div class="overflow-x-auto min-h-[30rem] md:flex-1">
            <table class="table text-center rounded-none table-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>DATE REQUESTED</th>
                        <th>DATE RELEASED</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody class="relative">
                    @forelse ($cedulas as $cedula)
                    <tr class="hover text-nowrap">
                        <th>{{ $cedula->cedula_id }}</th>
                        <td>{{ $cedula->created_at }}</td>
                        <td>{{ $cedula->date_released }}</td>
                        <td class="space-x-1.5 select-sm">
                            {{-- Dropdown status --}}
                            <form class="inline" method="post"
                                action="{{ route('ced.status.update', ['id' => $cedula->cedula_id]) }}">
                                @csrf
                                @method('put')
                                <x-dropdown-status name="status" value="{{ $cedula->status }}" />
                            </form>
                            {{-- View action: when clicked navigate to specific cedula details page --}}
                            <x-icon-button
                                onclick="window.location='{{ route('staff.cedulas.specific', ['cedula' => $cedula->cedula_id]) }}'"
                                class="bg-teal-500 hover:bg-teal-800" iconName="file_open">VIEW</x-icon-button>
                            {{-- Delete action: when clicked delete the specific cedula --}}
                            <form onsubmit="deleteRequest(event)" class="inline" method="POST"
                                action="{{ route('staff.cedulas.delete', ['cedula' => $cedula->cedula_id]) }}">
                                @csrf
                                @method('delete')
                                <x-icon-button type="submit" class="bg-red-600 hover:bg-red-800" iconName="delete">
                                    DELETE
                                </x-icon-button>
                            </form>
                            {{-- Print action: open a new blank page for dedula template then show print window --}}
                            @include("staff.partials.cedula-template",
                            ["cedId" => $cedula->cedula_id, "year" =>"2025","place_of_issue" => "Sta Ana Tagoloan Misamis
                            Oriental","date_issued" => "$cedula->date_released","surname" =>
                            "Quilang","first" => "Mac Jan Well","middle" => "Pluna","address" => "$cedula->address","citizenship" =>
                            "$cedula->citizenship","cci" => "2020","cedula_number" =>
                            "23480753", "gender" => "$cedula->sex", "place_of_birth" => "$cedula->birth_place","height"
                            => "$cedula->height","weight" =>
                            "$cedula->weight","date_of_birth" => "$cedula->birth_date","profession" =>
                            "$cedula->profession", "icr_number" => "$cedula->icr_number", "civil_status" =>
                            "$cedula->civil_status"])
                            <x-icon-button onclick="printCedula('{{ $cedula->cedula_id }}')"
                                class="bg-yellow-500 hover:bg-yellow-800" iconName="print">PRINT
                            </x-icon-button>
                        </td>
                    </tr>
                    @empty
                    <x-empty-label>No Request</x-empty-label>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Footer -->
        <div class="flex items-center justify-center py-2">
            {{-- Pagination buttons --}}
            @if ($cedulas->links()->paginator->hasPages())
            {{ $cedulas->onEachSide(0)->links('pagination.default') }}
            @endif
        </div>
    </div>

    <script>
        // background colors for dropdown status
        const BG_COLORS = {
            'On Process' : '#6366f1',
            'Ready to Pickup' : '#22c55e',
            'Released' : '#B3B3B3',
            'Rejected' : '#ef4444'
            }

            /* ! set default background color based on the value */
            const selects = document.querySelectorAll('select[name="status"]');
            // Loop through each select element
            selects.forEach(function(select) {
                // Set default background color based on the initial value
                var value = select.value;
                select.style.backgroundColor = BG_COLORS[value];
            });

            /* ! set background color when selected option changed */
            function changeColor(e) {
            const select = e.target;
            const selectedOption = select.options[select.selectedIndex].value;
            select.style.backgroundColor = BG_COLORS[selectedOption];
            const form = select.parentElement; // Get the parent form element

            form.submit();
            }

        // Delete request record
        function deleteRequest(e) {
            const form = e.target;

            e.preventDefault();
            //show confirmation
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
                Swal.fire({
                title: "Deleted",
                text: "You have successfully deleted request.",
                icon: "success",
                showConfirmButton: false,
                });
                //if confirmed submit form
                form.submit();
            }
            });
        }

        function printCedula(ced_id) {
        // Open a new window with the URL of the separate HTML file
        const printWindow = window.open('', '_blank');
        // Write the content of #print-barangay-cert into the new window
        printWindow.document.write(document.getElementById("print-cedula" + '-' + ced_id).innerHTML);
        //its purpose is to delay the print window so that the styles for the template will load first before showing the print window
        setTimeout(() => {
            // show print window
            printWindow.print();
            //close the new blank page when close button is clicked
            printWindow.close();
        }, "1000");

    }
    </script>
</x-app-layout>
