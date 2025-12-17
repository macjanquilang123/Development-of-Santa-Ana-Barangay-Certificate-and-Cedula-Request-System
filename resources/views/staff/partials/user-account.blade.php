<form id="send-verification" method="post" action="{{ route('verification.send') }}">
  @csrf
</form>

<header>
  <x-alert message="Update your account's profile information." />
</header>

<form onsubmit="updateProfile(event)" method="post" action="{{ route('profile.update') }}"
  class="flex flex-col justify-between flex-1 gap-6 2xl:pt-8">
  @csrf
  @method('patch')

  <div class="flex-1 w-full space-y-6">
    <!-- Name -->
    <div class="max-w-md">
      <x-input-label for="name" :value="__('Name')" />
      <x-text-input id="name" name="name" type="text" class="w-full" :value="old('name', $user->name)" required
        autofocus autocomplete="name" />
      <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>

    <!-- Email -->
    <div class="max-w-md">
      <x-input-label for="email" :value="__('Email')" />
      <x-text-input id="email" name="email" type="email" class="w-full" :value="old('email', $user->email)" required
        autocomplete="username" />
      <x-input-error class="mt-2" :messages="$errors->get('email')" />

      @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
      <div>
        <p class="mt-2 text-sm text-gray-800 dark:text-gray-200">
          {{ __('Your email address is unverified.') }}

          <button form="send-verification"
            class="text-sm text-gray-600 underline rounded-md dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
            {{ __('Click here to re-send the verification email.') }}
          </button>
        </p>

        @if (session('status') === 'verification-link-sent')
        <p class="mt-2 text-sm font-medium text-green-600 dark:text-green-400">
          {{ __('A new verification link has been sent to your email address.') }}
        </p>
        @endif
      </div>
      @endif
    </div>

    <!-- Contact Number -->
    <div class="max-w-md">
      <x-input-label for="contact" :value="__('Contact Number')" />
      <x-text-input id="contact" name="contact_number" class="w-full" type="number" required autofocus
        autocomplete="contact" :value="old('name', $user->contact_number)" />
      <x-input-error class="mt-2" :messages="$errors->get('contact_number')" />
    </div>
  </div>
  <div class="lg:self-end">
    <x-primary-button type="submit"
      class="w-full text-white bg-green-500 lg:w-auto focus:outline-green-500 active:outline-green-500 hover:bg-green-900">
      {{ __('Save Changes') }}</x-primary-button>

    @if (session('status') === 'profile-updated')
    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
      class="text-sm text-gray-600 dark:text-gray-400">{{ __('Saved.') }}</p>
    @endif
  </div>
</form>

{{-- Show confirmation alert --}}
<script>
  function updateProfile(e) {
      //access the form element
              const form = e.target;
// intercept the submission
              e.preventDefault();
              // ask confirmation
        Swal.fire({
            title: "Are you sure you want to save changes?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#22c55e",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, save changes"
        }).then((result) => {
            if (result.isConfirmed) {
              //show success alert
                Swal.fire({
                    title: "Account Updated",
                    text: "You have successfully update your account.",
                    icon: "success"
                });
                // if confirmed then submit form
                form.submit();
            }
        });

        return false;
          }
</script>