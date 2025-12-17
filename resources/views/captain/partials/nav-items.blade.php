<!-- Navigation Links -->
<x-nav-btn :href="route('dashboard.captain')" :active="request()->routeIs('dashboard.captain')"
    iconName="space_dashboard" name="Dashboard" />
<x-nav-btn :href="route('captain.certificates.table')"
    :active="request()->routeIs('captain.certificates.table') || request()->routeIs('captain.certificates.specific') || request()->routeIs('cap-search-cert')"
    iconName="description" name="Certificate" />
<x-nav-btn :href="route('captain.cedula.table')"
    :active="request()->routeIs('captain.cedula.table') || request()->routeIs('captain.cedula.specific') || request()->routeIs('cap-search-ced')"
    iconName="article" name="Cedula" />
<x-nav-btn :href="route('captain.staff.table')"
    :active="request()->routeIs('captain.staff.table') || request()->routeIs('cap-search-staff')"
    iconName="supervisor_account" name="Staff" />
<x-nav-btn :href="route('captain.announcements.slide')" :active="request()->routeIs('captain.announcements.slide')"
    iconName="campaign" name="Announcement" />

<li role="space" class="h-4" />
<x-nav-btn :href="route('profile.edit')"
    :active="request()->routeIs('profile.edit') || request()->routeIs('user-account') || request()->routeIs('change-avatar') || request()->routeIs('change-password')"
    iconName=" person" name="Account" />

<!-- Log Out -->
<form method="POST" action="{{ route('logout') }}" id="captainLogoutForm">
    @csrf
    <x-nav-btn type="button" id="captainLogoutBtn" iconName="logout" class="cursor-pointer" name="Logout" />
</form>


<script>
    //access the logout button element
    const logoutBtn = document.getElementById("captainLogoutBtn");
    logoutBtn.addEventListener("click", (e) => {
        //access the form element
        const form = document.getElementById("captainLogoutForm")

        // intercept the submission
        e.preventDefault();
        //show confirmation
        Swal.fire({
        title: "Are you sure you want to logout?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#22c55e",
        cancelButtonColor: "#d33",
        cancelButtonText: "Cancel",
        confirmButtonText: "Confirm"
        }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
            title: "Logout!",
            text: "You have successfully logged out.",
            icon: "success",
            showConfirmButton: false,
            });
            // if confirmed then submit form
            form.submit();
        }
        });

        return false;
    })
</script>