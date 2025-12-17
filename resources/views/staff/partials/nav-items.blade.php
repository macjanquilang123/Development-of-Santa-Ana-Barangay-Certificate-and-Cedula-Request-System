<!-- Navigation Links -->
<x-nav-btn :href="route('dashboard.staff')" :active="request()->routeIs('dashboard.staff')" iconName="space_dashboard"
    name="Dashboard" />
<x-nav-btn :href="route('staff.certificates.table')"
    :active="request()->routeIs('staff.certificates.table') || request()->routeIs('staff.certificates.specific') || request()->routeIs('staff-search-cert')"
    iconName="description" name="Certificate" />
<x-nav-btn :href="route('staff.cedulas.table')"
    :active="request()->routeIs('staff.cedulas.table') || request()->routeIs('staff.cedulas.specific') || request()->routeIs('staff-search-ced')"
    iconName="article" name="Cedula" />
<x-nav-btn :href="route('staff.announcements.slide')" :active="request()->routeIs('staff.announcements.slide')"
    iconName="campaign" name="Announcement" />

<li role="space" class="h-4" />
<x-nav-btn :href="route('profile.edit')"
    :active="request()->routeIs('profile.edit') || request()->routeIs('user-account') || request()->routeIs('change-avatar') || request()->routeIs('change-password')"
    iconName=" person" name="Account" />

<!-- Log Out -->
<form method="POST" action="{{ route('logout') }}" id="staffLogoutForm">
    @csrf
    <x-nav-btn type="button" id="staffLogoutBtn" iconName="logout" class="cursor-pointer" name="Logout" />
</form>


<script>
    //access the logout button element
    const logoutBtn = document.getElementById("staffLogoutBtn");
    logoutBtn.addEventListener("click", (e) => {
        //access the form element
        const form = document.getElementById("staffLogoutForm")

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
