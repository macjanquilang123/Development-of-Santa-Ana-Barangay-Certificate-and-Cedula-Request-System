<x-app-layout style="scrollbar-gutter: stable both-edges" class="flex flex-col overflow-y-auto">
    <x-breadcrumbs iconName="space_dashboard">
        <ul>
            <li>Dashboard</li>
        </ul>
    </x-breadcrumbs>

    <div class="flex flex-col flex-1 mt-4 gap-y-4 gap-x-6 max-w-screen-2xl md:flex-row">
        <!-- Left Content -->
        <div class="flex flex-col flex-1">
            <!-- Top Left Content: Overview Container -->
            <div>
                <x-header iconName="format_list_bulleted" name="Overview" />
                <!-- Cards -->
                <div class="grid grid-cols-2 gap-3 py-4 sm:grid-cols-3 md:grid-cols-2 lg:grid-cols-3">
                    <x-analytic-card class="bg-violet-200" value="{{ $combinedValues }}" iconName="file_copy"
                        title="TOTAL REQUEST" subtitle="Total Current Requests" />
                    <x-analytic-card class="bg-green-200" value="{{ $staffCount }}" iconName="supervisor_account"
                        title="STAFF" subtitle="Total Staff" />
                    <x-analytic-card class="bg-gray-200" value="{{ $residentCount }}" iconName="group" title="RESIDENT"
                        subtitle="Total Resident" />
                </div>
            </div>

            <!-- Bottom Left Content:  Announcement Container -->
            <div class="relative flex flex-col flex-1 pb-12 min-h-96 md:min-h-52 max-h-max">
                <x-header iconName="campaign" name="Announcement" />
                <!-- Announcement body -->
                <div 
                    class="flex flex-col justify-between min-h-full px-2 pt-2 pb-12 bg-white max-h-max gap-y-2">
                    @forelse ($announcements as $announcement)
                        <div class="mb-2 text-2xl font-bold text-primary">{{ $announcement->title }}</div>
                        <div class="text-gray-600 ">{{ $announcement->body }}</div>
                        @if ($announcement->image_path)
                            <div class="w-4/6 mx-auto my-3"><img class="object-contain w-full h-full"
                                    src="{{ asset($announcement->image_path) }}" /></div>
                        @endif
                        <div class="mt-1 text-xs italic text-gray-400">Announcement Created
                            {{ $announcement->created_at }}</div>
                        {{-- Pagination prev and next button --}}
                        {{ $announcements->links('pagination.button-only') }}
                    @empty
                        <x-empty-label>No Announcement</x-empty-label>
                    @endforelse

                </div>
            </div>
        </div>

        <!-- Right Content -->
        <div class="w-full pb-2 md:w-60 lg:w-96">
            <x-calendar />
        </div>
    </div>
</x-app-layout>
