<x-app-layout class="flex flex-col">
    <x-breadcrumbs iconName="description">
        <ul>
            <li>Request Certificate</li>
        </ul>
    </x-breadcrumbs>
    <!-- Certificate Request Table -->
    <div id="staffCertReq" class="flex flex-col mt-4 bg-white md:flex-1 2xl:flex-none 2xl:h-3/4 drop-shadow">
        <x-header name="Certificate Request" class="py-2.5">
            <x-slot:actions>
                {{-- Search feature --}}
                <x-search-item search="{{request()->get('search', '')}}" route="{{ route('staff-search-cert') }}" />
            </x-slot:actions>
        </x-header>
        <div class="overflow-x-auto min-h-[30rem] md:flex-1">
            <table class="table text-center rounded-none table-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>REQUEST TYPE</th>
                        <th>DATE REQUESTED</th>
                        <th>DATE RELEASED</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody class="relative">
                    @forelse ($certs as $cert)
                    <tr class="hover text-nowrap">
                        <th>{{ $cert->certificate_id }}</th>
                        <td>{{ $cert->request_type }}</td>
                        <td>{{ $cert->updated_at }}</td>
                        <td>{{ $cert->date_released }}</td>
                        <td class="space-x-1.5 select-sm">
                            {{-- Dropdown status --}}
                            <form class="inline" method="post"
                                action="{{ route('cert.status.update', ['id' => $cert->certificate_id]) }}">
                                @csrf
                                @method('put')
                                <x-dropdown-status name="status" value="{{ $cert->status }}" />
                            </form>
                            {{-- View action: when clicked navigate to specific cert details page --}}
                            <x-icon-button
                                onclick="window.location='{{ route('staff.certificates.specific', ['certificate' => $cert->certificate_id]) }}'"
                                class="bg-teal-500 hover:bg-teal-800" iconName="file_open">VIEW</x-icon-button>
                            {{-- Delete action: when clicked delete the specific cert --}}
                            <form onsubmit="deleteRequest(event)" class="inline" method="POST"
                                action="{{ route('staff.certificates.delete', ['certificate' => $cert->certificate_id]) }}">
                                @csrf
                                @method('delete')
                                <x-icon-button type="submit" class="bg-red-600 hover:bg-red-800" iconName="delete">
                                    DELETE
                                </x-icon-button>
                            </form>
                            {{-- Barangay certication template --}}
                            @include('staff.partials.barangay-certification-template', [
                            'certId' => $cert->certificate_id,
                            'name' => $cert->name,
                            'age' => $cert->age,
                            'gender' => $cert->sex,
                            'civilStatus' => $cert->civil_status,
                            'citizenship' => $cert->citizenship,
                            'address' => "$cert->zone, $cert->barangay, $cert->municipality $cert->province",
                            'issuedDate' => $cert->date_released,
                            ])
                            {{-- Barangay indigency template --}}
                            @include('staff.partials.barangay-indigency-template', [
                            'certId' => $cert->certificate_id,
                            'name' => $cert->name,
                            'age' => $cert->age,
                            'gender' => $cert->sex,
                            'civilStatus' => $cert->civil_status,
                            'citizenship' => $cert->citizenship,
                            'address' => "$cert->zone, $cert->barangay, $cert->municipality $cert->province",
                            'issuedDate' => $cert->date_released,
                            ])
                            {{-- Print action: open a new blank page for cert template then show print window --}}
                            <x-icon-button
                                onclick="printCert('{{ $cert->request_type }}', '{{ $cert->certificate_id }}')"
                                class="bg-yellow-500 hover:bg-yellow-800" iconName="print">
                                PRINT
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
        <div class="relative flex items-center justify-center py-2 overflow-x-auto">
            <!-- Pagination Buttons -->
            @if ($certs->links()->paginator->hasPages())
            {{ $certs->onEachSide(0)->links('pagination.default') }}
            @endif
        </div>
    </div>

    <script>
        // background colors for dropdown status
        const BG_COLORS = {
            'On Process': '#6366f1',
            'Ready to Pickup': '#22c55e',
            'Released': '#B3B3B3',
            'Rejected': '#ef4444'
        }

        /* !set default background color based on the value */
        const selects = document.querySelectorAll('select[name="status"]');
        // Loop through each select element
        selects.forEach(function(select) {
            // Set default background color based on the initial value
            var value = select.value;
            select.style.backgroundColor = BG_COLORS[value];
        });

        /* !set background color when selected option changed */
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

        function printCert(cert_type, cert_id) {
            //change the id of the target cert template to print based on the given certificate type
            const CERT_TEMPLATE_ID = {
                'Barangay Certification': 'print-barangay-certification',
                'Barangay Indigency': 'print-barangay-indigency',
            };

            // Open a new window with the URL of the separate HTML file
            const printWindow = window.open('', '_blank');
            // Write the content of selected cert template into the new window
            printWindow.document.write(document.getElementById(CERT_TEMPLATE_ID[cert_type] + '-' + cert_id).innerHTML);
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