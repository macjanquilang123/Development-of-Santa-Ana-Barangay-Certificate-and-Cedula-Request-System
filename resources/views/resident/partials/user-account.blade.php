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

    <div class="grid grid-cols-1 gap-2 lg:gap-4 lg:grid-cols-2 xl:grid-cols-3">
        <!-- Email Row -->
        <div class="grid gap-4 xl:mb-4 xl:grid-cols-4 2xl:grid-cols-3 xl:col-span-3">
            <!-- Email -->
            <div class="lg:col-span-1 xl:col-span-2 2xl:col-span-1">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" name="email" type="email" class="w-full" :value="old('email', $user->email)"
                    required autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" required />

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
        </div>

        <!-- Name -->
        <div class="2xl:col-span-1">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="w-full" :value="old('name', $user->name)" required
                autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Address -->
        <div class="2xl:col-span-2">
            <x-input-label for="address" :value="__('Address')" />
            <x-text-input id="address" name="address" type="text" class="w-full" :value="old('address', $user->address)"
                required autofocus autocomplete="address" />
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>

        <!-- ICR no. -->
        <div>
            <x-input-label for="icrNumber" :value="__('ICR Number')" />
            <x-text-input id="icrNumber" name="icr_number" type="text" class="w-full"
                :value="old('icrNumber', $user->icr_number)" required autofocus autocomplete="icrNumber" />
            <x-input-error class="mt-2" :messages="$errors->get('icrNumber')" />
        </div>

        <!-- Sex -->
        <div>
            <x-input-label for="sex" :value="__('Sex')" />
            <select name="sex" id="sex"
                class="w-full min-h-0 border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
                <x-show-sex sex="{{ $user->sex }}" />
            </select>
        </div>

        <!-- Civil Status -->
        <div>
            <x-input-label for="civil_status" :value="__('Civil Status')" />
            <select name="civil_status" id="civil_status"
                class="w-full min-h-0 border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
                <x-show-civil-status status="{{ $user->civil_status }}" />
            </select>
        </div>

        <!-- Citizenship -->
        <div>
            <x-input-label for="citizenship" :value="__('Citizenship')" />
            <x-text-input id="citizenship" name="citizenship" type="text" class="w-full"
                :value="old('citizenship', $user->citizenship)" required autofocus autocomplete="citizenship" />
            <x-input-error class="mt-2" :messages="$errors->get('citizenship')" />
        </div>

        <!-- Height (CM) -->
        <div>
            <x-input-label for="height" :value="__('Height (cm)')" />
            <x-text-input id="height" name="height" type="text" class="w-full" :value="old('height', $user->height)"
                required autofocus autocomplete="height" />
            <x-input-error class="mt-2" :messages="$errors->get('height')" />
        </div>

        <!-- Weight (KL) -->
        <div class="2xl:col-span-1">
            <x-input-label for="weight" :value="__('Weight (kg)')" />
            <x-text-input id="weight" name="weight" type="text" class="w-full" :value="old('weight', $user->weight)"
                required autofocus autocomplete="weight" />
            <x-input-error class="mt-2" :messages="$errors->get('weight')" />
        </div>

        <!-- Profession -->
        <div class="2xl:col-span-1">
            <x-input-label for="profession" :value="__('Profession')" />
            <x-text-input id="profession" name="profession" type="text" class="w-full"
                :value="old('profession', $user->profession)" required autofocus autocomplete="profession" />
            <x-input-error class="mt-2" :messages="$errors->get('profession')" />
        </div>

        <!-- Contact Number -->
        <div class="2xl:col-span-1">
            <x-input-label for="contactNumber" :value="__('Contact Number')" />
            <x-text-input id="contactNumber" name="contact_number" type="text" class="w-full"
                :value="old('contactNumber', $user->contact_number)" required autofocus autocomplete="contactNumber" />
            <x-input-error class="mt-2" :messages="$errors->get('contactNumber')" />
        </div>

        <!-- Birth Place -->
        <div>
            <x-input-label for="birthPlace" :value="__('Birth Place')" />
            <x-text-input id="birthPlace" name="birth_place" type="text" class="w-full"
                :value="old('birthPlace', $user->birth_place)" required autofocus autocomplete="birthPlace" />
            <x-input-error class="mt-2" :messages="$errors->get('birthPlace')" />
        </div>

        <!-- Birth Date -->
        <div>
            <x-input-label for="birthDate" :value="__('Birth Date')" />
            <x-text-input id="birthDate" class="w-full" name="birth_date" type="date"
                :value="old('birthDate', $user->birth_date)" required autofocus autocomplete="birthDate" />
            <x-input-error class="mt-2" :messages="$errors->get('birthDate')" />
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


<script>
    function updateProfile(e) {
        const form = e.target;
  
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
                Swal.fire({
                    title: "Updated",
                    icon: "success",
                    showConfirmButton: false,
                });
  
                form.submit();
            }
        });
    }
</script>