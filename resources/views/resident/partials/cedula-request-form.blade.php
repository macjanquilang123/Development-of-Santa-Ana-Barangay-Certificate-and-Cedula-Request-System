<dialog id="cedula_req_form" class="modal">
  <div
    class="w-full max-w-5xl max-h-screen rounded-none sm:rounded-lg sm:max-h-[calc(100vh - 5em)] p-0 sm:w-11/12 modal-box">
    <x-header name="Cedula Request Form" />
    <!-- Form -->
    <form onsubmit="submitRecord(event, 'cedula_req_form')" method="POST" class="px-4 pt-4 space-y-10"
      action="{{ route('cedula.submit') }}">
      @csrf
      <!-- PERSONAL INFO -->
      <section>
        <!-- Label -->
        <div class="flex items-center mb-4 font-semibold gap-x-2">
          <div class="w-1.5 h-8  bg-gray-600"></div>
          <h2>PERSONAL INFORMATION</h2>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
          <!-- Name -->
          <div class="lg:col-span-1">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input class="w-full" id="name" type="text" name="name" value="{{ Auth::user()->name }}" placeholder="ex. Cruz, Juan A." />

          </div>
          <!-- Address -->
          <div class="lg:col-span-2">
            <x-input-label for="address" :value="__('Address')" />
            <x-text-input class="w-full" id="address" type="text" name="address" value="{{ Auth::user()->address }}" placeholder="ex. Cagayan de Oro, Villanueva Misamis Oriental"/>

          </div>
          <!-- ICR no. -->
          <div>
            <x-input-label for="icr_number" :value="__('ICR no.')" />
            <x-text-input class="w-full" id="icr_number" type="text" name="icr-number"
              value="{{ Auth::user()->icr_number }}" required />
          </div>
          <!-- Sex -->
          <div>
            <x-input-label for="sex" :value="__('Sex')" />
            <select name="sex" id="sex" required
              class="w-full min-h-0 border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
              <x-dropdown-option-sex />
            </select>
          </div>
          <!-- Civil Status -->
          <div>
            <x-input-label for="civil_status" :value="__('Civil Status')" />
            <select name="civil-status" id="civil_status" required
              class="w-full min-h-0 border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
              <x-dropdown-option-civil-status />
            </select>
          </div>
          <!-- Citizenship -->
          <div>
            <x-input-label for="citizenship" :value="__('Citizenship')" />
            <x-text-input class="w-full" id="citizenship" type="text" name="citizenship"
              value="{{ Auth::user()->citizenship }}" required />
          </div>
          <!-- Height (CM) -->
          <div>
            <x-input-label for="height" :value="__('Height (cm)')" />
            <x-text-input class="w-full" id="height" type="number" name="height" value="{{ Auth::user()->height }}"
              required />
          </div>
          <!-- Weight (KL) -->
          <div>
            <x-input-label for="weight" :value="__('Weight (kg)')" />
            <x-text-input class="w-full" id="weight" type="number" name="weight" value="{{ Auth::user()->weight }}"
              required />
          </div>
          <!-- Profession -->
          <div>
            <x-input-label for="profession" :value="__('Profession')" />
            <x-text-input class="w-full" id="profession" type="text" name="profession"
              value="{{ Auth::user()->profession }}" required />
          </div>
          <!-- Birth Place -->
          <div>
            <x-input-label for="birth_place" :value="__('Birth Place')" />
            <x-text-input class="w-full" id="birth_place" type="text" name="birth-place"
              value="{{ Auth::user()->birth_place }}" required />
          </div>
          <!-- Birth Date -->
          <div>
            <x-input-label for="birth_date" :value="__('Birth Date')" />
            <x-text-input class="w-full" id="birth_date" type="date" name="birth-date"
              value="{{ Auth::user()->birth_date }}" required />
          </div>

        </div>
      </section>

      <!-- Actions -->
      <div class="flex justify-end modal-action">
        {{-- Close form modal --}}
        <x-primary-button onclick="cedula_req_form.close()" type="button"
          class="w-full text-white bg-red-500 focus:outline-red-500 active:outline-red-500 hover:bg-red-900 md:w-28">
          Close</x-primary-button>
        {{-- Submit form modal --}}
        <x-primary-button type="submit"
          class="w-full text-white bg-green-500 focus:outline-green-500 active:outline-green-500 hover:bg-green-900 md:w-28">
          Submit</x-primary-button>
    </form>
  </div>

  {{-- Show confirmation alert --}}
  <script>
    function submitRecord(e, targetContainer) {
        //access the form element
        const form = e.target;
        // intercept the submission
        e.preventDefault();
        // ask confirmation
        Swal.fire({
            title: "Are you sure you want to submit?",
            showCancelButton: true,
            confirmButtonColor: "#22c55e",
            cancelButtonColor: "#d33",
            cancelButtonText: "Cancel",
            confirmButtonText: "Confirm",
            icon: "question",
            target: document.getElementById(targetContainer),
        }).then((result) => {
            if (result.isConfirmed) {
              //show success alert
                Swal.fire({
                    title: "Submitted",
                    icon: "success",
                    showConfirmButton: false,
                    target: document.getElementById(targetContainer),
                    timer: 2000
                });
                // if confirmed then submit form
                form.submit();
            }
        });
    }
  </script>
</dialog>