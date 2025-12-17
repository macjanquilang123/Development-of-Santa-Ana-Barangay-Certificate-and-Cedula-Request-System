<x-nav-btn :href="route('dashboard.resident')" iconName="space_dashboard" name="Dashboard"
    :active="request()->routeIs('dashboard.resident')" />
<x-nav-btn :href="route('certificates.table')" iconName="description" name="Certificate"
    :active="request()->routeIs('certificates.table') || request()->routeIs('certificates.specific') || request()->routeIs('res-search-cert')" />
<x-nav-btn :href="route('cedula.table')" iconName="article" name="Cedula"
    :active="request()->routeIs('cedula.table') || request()->routeIs('cedula.specific') || request()->routeIs('res-search-ced')" />
<li aria-label="space" class="h-4" />
<x-nav-btn :href="route('profile.edit')" iconName="person" name="Account"
    :active="request()->routeIs('profile.edit') || request()->routeIs('user-account') || request()->routeIs('change-avatar') || request()->routeIs('change-password')" />

<!-- Log Out -->
<form method="POST" action="{{ route('logout') }}" id="logoutForm">
    @csrf
    <x-nav-btn type="button" id="logoutBtn" iconName="logout" class="cursor-pointer" name="Logout" />

</form>

<script>
    //access the logout button element
    const logoutBtn = document.getElementById("logoutBtn");
    logoutBtn.addEventListener("click", (e) => {
        //access the form element
        const form = document.getElementById("logoutForm")

        // intercept the submission
        e.preventDefault();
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