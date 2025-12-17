<x-alert message="Ensure your password: Minimum 8 characters and mix letters & numbers." />

<form onsubmit="updateProfile(event)" method="POST" action="{{ route('password.update') }}" id="changePassForm"
    class="flex flex-col justify-between flex-1 gap-6 2xl:pt-8">
    @csrf
    @method('put')
    <div class="w-full">
        <!-- Current Password -->
        <div class="max-w-md mb-10">
            <x-input-label for="current_password" :value="__('Current Password')" />
            <x-password-with-icon-form-field iconName="vpn_key" id="current_password" name="current_password"
                autocomplete="current-password" required />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>
        <div class="items-center gap-4 2xl:flex">
            <!-- Password -->
            <div class="max-w-md mb-5 2xl:mb-0 2xl:flex-1">
                <x-input-label for="password" :value="__('New Password')" />
                <x-password-with-icon-form-field iconName="vpn_key" id="password" minlength="8"
                    pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d!@#$%^&*()_+\-=\[\]{};':\\|,.<>\/?]{8,}$" name="password"
                    autocomplete="password" required />
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="max-w-md 2xl:flex-1">
                <x-input-label for="password_confirmation" :value="__('Confirm New Password')" />
                <x-password-with-icon-form-field iconName="vpn_key"
                    pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d!@#$%^&*()_+\-=\[\]{};':\\|,.<>\/?]{8,}$"
                    id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password"
                    required />
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
            </div>
        </div>
    </div>

    <div class="lg:self-end">
        <x-primary-button type="submit"
            class="w-full text-white bg-green-500 lg:w-auto focus:outline-green-500 active:outline-green-500 hover:bg-green-900">
            Save
            Changes</x-primary-button>
    </div>
    @if (session('status') === 'password-updated')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    title: "Updated",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 1500
                });
            });
    </script>
    @endif

</form>



<script>
    function updateProfile(e) {
    //access the form element
      const form = e.target;
      // intercept the submission
      e.preventDefault();
      Swal.fire({
          title: "Do you want to save the changes?",
          showCancelButton: true,
          confirmButtonColor: "#22c55e",
          cancelButtonColor: "#d33",
          cancelButtonText: "Cancel",
          confirmButtonText: "Confirm",
          icon: "question",
      }).then((result) => {
          if (result.isConfirmed) {
              // if confirmed then submit form
              form.submit();
          }
      });
  }
</script>