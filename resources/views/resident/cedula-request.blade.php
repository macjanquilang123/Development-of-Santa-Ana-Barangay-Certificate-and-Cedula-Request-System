@vite(['resources/css/app.css', 'resources/js/app.js'])

<x-app-layout class="flex flex-col">
    <x-breadcrumbs iconName="article">
        <ul>
            <li>Request Cedula</li>
        </ul>
    </x-breadcrumbs>
    @include('resident.partials.cedula-request-form')
    <!-- Cedula Request Table -->
    <div class="flex flex-col mt-4 bg-white md:flex-1 2xl:flex-none 2xl:h-3/4 drop-shadow">
        <x-header name="Cedula Request">
            <x-slot:actions>
                {{-- when clicked open cedula request form modal --}}
                <x-icon-button onclick="cedula_req_form.showModal()" iconStart class="bg-green-500 hover:bg-green-600"
                    iconName="add_circle">REQUEST</x-icon-button>
                {{-- Search feature --}}
                <x-search-item search="{{request()->get('search', '')}}" route="{{ route('res-search-ced') }}" />
            </x-slot:actions>
        </x-header>
        {{-- TABLE: that display all request record --}}
        <div class="overflow-x-auto min-h-[30rem] md:flex-1">
            <table class="table text-center rounded-none table-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>DATE REQUESTED</th>
                        <th>DATE RELEASED</th>
                        <th>PROCESSED BY</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody class="relative">
                    @forelse ($cedulas as $cedula)
                    <tr class="hover text-nowrap">
                        <th>{{ $cedula->cedula_id }}</th>
                        <td>{{ $cedula->created_at }}</td>
                        <td>{{ $cedula->date_released }}</td>
                        <td>{{ $cedula->process_by }}</td>
                        <td>
                            <x-status-badge value="{{ $cedula->status }}" />
                        </td>
                        <td>
                            {{-- View button: when clicked navigate to specific cedula details page --}}
                            <x-icon-button
                                onclick="window.location='{{ route('cedula.specific', ['cedula' => $cedula->cedula_id]) }}'"
                                class="bg-teal-500 hover:bg-teal-800" iconName="file_open">VIEW</x-icon-button>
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
</x-app-layout>