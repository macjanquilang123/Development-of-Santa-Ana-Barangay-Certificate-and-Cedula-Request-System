<nav id="sidebar"
    class="fixed inset-0 z-10 w-0 py-3 overflow-hidden transition-all bg-white md:w-14 md:static drop-shadow-xl"
    :class="showSideBar ? 'w-full md:w-60' : 'md:block'">
    <ul class="space-y-1">
        <li class="flex items-center justify-between mb-6 md:justify-end">
            <!-- Show user avatar in the sidebar in mobile view and hide in desktop view -->
            <x-user-avatar color="text-primary" name="{{ Auth::user()->name }}"
                imgSrc="{{ Auth::user()->image_path ? asset(Auth::user()->image_path) : '/images/default-profile-avatar.jpg' }}" />
            <!-- Button for closing ang opening sidebar -->
            <span @click="showSideBar = !showSideBar" role="button"
                class="text-3xl mr-2.5 block cursor-pointer font-extrabold text-primary material-symbols-outlined"
                x-text="showSideBar ? 'close' : 'menu'">menu</span>
        </li>

        <!-- Nav links -->
        @if (Auth::user()->role === 'Staff')
        @include('staff.partials.nav-items')
        @elseif (Auth::user()->role === 'Captain')
        @include('captain.partials.nav-items')
        @else
        @include('resident.partials.nav-items')
        @endif
    </ul>
</nav>

</ul>
</nav>