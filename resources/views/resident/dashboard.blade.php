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
                    <x-analytic-card class="bg-violet-200" value="{{ $combinedValues[4] }}" iconName="file_copy"
                        title="TOTAL REQUEST" subtitle="Total Requests" />
                    <x-analytic-card class="bg-red-200" value="{{ $combinedValues[2] }}" iconName="scan_delete"
                        title="REJECTED" subtitle="Rejected Requests" />
                    <x-analytic-card class="bg-yellow-200" value="{{ $combinedValues[3] }}" iconName="task"
                        title="RELEASED" subtitle="Released Requests" />
                    <x-analytic-card class="bg-blue-200" value="{{ $combinedValues[0] }}" iconName="quick_reference_all"
                        title="ON PROCESS" subtitle="On Process Requests" />
                    <x-analytic-card class="bg-green-200" value="{{ $combinedValues[1] }}" iconName="upload_file"
                        title="READY TO PICKUP" subtitle="To Pickup Requests" />
                </div>
            </div>

            <!-- Bottom Left Content:  Announcement Container -->
            <div class="relative flex flex-col flex-1 pb-12 shadow-2xl min-h-96 md:min-h-52 max-h-max">
                <x-header iconName="campaign" name="Announcement" />
                <!-- Announcement body -->
                <div class="flex flex-col justify-between min-h-full px-2 pt-2 pb-12 overflow-y-auto bg-white max-h-max gap-y-2">
                    @forelse ($announcements as $announcement)
                        <div class="mb-2 text-2xl font-bold text-primary">{{ $announcement->title }}</div>
                        <div class="text-gray-600 ">{{ $announcement->body }}</div>
                        @if ($announcement->image_path)
                            <div class="px-2 mx-auto my-3 md:px-0 md:w-4/6"><img class="object-contain w-full h-full"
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
