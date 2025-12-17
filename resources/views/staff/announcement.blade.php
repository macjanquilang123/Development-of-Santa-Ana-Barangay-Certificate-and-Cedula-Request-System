@props([
'default' => '/images/no-image-placeholder.png',
])
<x-app-layout style="scrollbar-gutter: stable both-edges  overflow-y-auto" class="flex flex-col gap-y-4">
    <x-breadcrumbs iconName="campaign">
        <ul>
            <li>Announcement</li>
        </ul>
    </x-breadcrumbs>

    @include('staff.partials.create-announcement')
    <x-header name="Announcement">
        {{-- Button for showing create announcement for modal --}}
        <x-slot:actions>
            <x-icon-button onclick="create_announcement.showModal()" iconStart class="bg-green-500 hover:bg-green-600"
                iconName="add_circle">NEW</x-icon-button>
        </x-slot:actions>
    </x-header>

    <!-- Announcement container -->
    <div id="announcement" class="relative flex flex-col flex-1 px-4 py-4 bg-white max-h-max md:pb-0 md:px-1">
        @forelse ($announcements as $announcement)
        <!-- Heading -->
        <div class="flex items-center justify-between px-3 mb-4">
            <div class="text-xl font-bold text-primary">{{ $announcement->title }}</div>
            <form onsubmit="deleteAnnouncement(event)" class="self-end" method="post"
                action="{{ route('staff.announcements.delete', ['announcement' => $announcement->id]) }}">
                @csrf
                @method('delete')
                <x-icon-button type="submit" class="bg-red-600 hover:bg-red-800" iconName="delete">DELETE
                </x-icon-button>
            </form>
        </div>

        <!-- Announcement Body -->
        <div 
            class="flex flex-col justify-between px-2 pt-2 pb-12 bg-white md:px-4 gap-y-2">
            <div>{{ $announcement->body }}</div>
            @if ($announcement->image_path)
            <div class="mx-auto my-3 md:w-1/2"><img class="object-contain w-full h-full"
                    src="{{ $announcement->image_path ? asset($announcement->image_path) : $default }}" /></div>
            <div class="text-xs italic text-primary">Announcement Created {{ $announcement->created_at }}</div>
            @endif
        </div>
        <!-- Footer -->
        <div class="flex items-center justify-center py-2">
            {{-- Pagination prev and next button --}}
            {{ $announcements->links('pagination.button-only') }}
        </div>
        @empty
        <x-empty-label>No Announcement</x-empty-label>
        @endforelse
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