<x-app-layout class="flex flex-col gap-y-4">
  <x-breadcrumbs iconName="description">
    <ul>
      <li>Cedula</li>
      <li>Specific Record</li>
    </ul>
  </x-breadcrumbs>
  <div class="flex-1 w-full mx-auto bg-white rounded-none max-w-7xl 2xl:flex-none 2xl:h-4/6">
    <x-header name="Cedula Request" />
    <!-- Form -->
    <form class="md:h-[calc(100%-44px)] flex flex-col justify-between gap-8 p-4 md:p-8">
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
            <x-text-input disabled class="w-full input-disabled" id="name" type="text" name="name" value="{{ $name }}" />
          </div>
          <!-- Address -->
          <div class="lg:col-span-2">
            <x-input-label for="address" :value="__('Address')" />
            <x-text-input disabled class="w-full input-disabled" id="address" type="text" name="address" value="{{ $address }}" />
          </div>
          <!-- ICR no. -->
          <div>
            <x-input-label for="icr_number" :value="__('ICR no.')" />
            <x-text-input disabled class="w-full input-disabled" id="icr_number" type="text" name="icr-number" value="{{ $icrNumber }}" />
          </div>
          <!-- Sex -->
          <div>
            <x-input-label for="sex" :value="__('Sex')" />
            <select name="sex" id="sex" disabled
              class="w-full min-h-0 disabled:bg-neutral-200/70 disabled:text-gray-500 disabled:border-slate-400/60 border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
              <x-show-sex sex="{{ $sex }}" />
            </select>
          </div>
          <!-- Civil Status -->
          <div>
            <x-input-label for="civil_status" :value="__('Civil Status')" />
            <select name="civil-status" id="civil_status" disabled
              class="w-full min-h-0 disabled:bg-neutral-200/70 disabled:text-gray-500 disabled:border-slate-400/60 border rounded-md focus:border-primary focus:border-2 active:border-2 active:border-primary focus:outline-none active:outline-none border-gray-300 select-md max-h-[42px] select">
              <x-show-civil-status status="{{ $civilStatus }}" />
            </select>
          </div>
          <!-- Citizenship -->
          <div>
            <x-input-label for="citizenship" :value="__('Citizenship')" />
            <x-text-input disabled class="w-full input-disabled" id="citizenship" type="text" name="citizenship" value="{{ $citizenship }}" />
          </div>
          <!-- Height (CM) -->
          <div>
            <x-input-label for="height" :value="__('Height (cm)')" />
            <x-text-input disabled class="w-full input-disabled" id="height" type="number" name="height" value="{{ $height }}" />
          </div>
          <!-- Weight (KL) -->
          <div>
            <x-input-label for="weight" :value="__('Weight (kg)')" />
            <x-text-input disabled class="w-full input-disabled" id="weight" type="number" name="weight" value="{{ $weight }}" />
          </div>
          <!-- Profession -->
          <div>
            <x-input-label for="profession" :value="__('Profession')" />
            <x-text-input disabled class="w-full input-disabled" id="profession" type="text" name="profession" value="{{ $profession }}" />
          </div>
          <!-- Birth Place -->
          <div>
            <x-input-label for="birth_place" :value="__('Birth Place')" />
            <x-text-input disabled class="w-full input-disabled" id="birth_place" type="text" name="birth-place" value="{{ $birthPlace }}" />
          </div>
          <!-- Birth Date -->
          <div>
            <x-input-label for="birth_date" :value="__('Birth Date')" />
            <x-text-input disabled class="w-full input-disabled" id="birth_date" type="date" name="birth-date" value="{{ $birthDate }}" />
          </div>

        </div>
      </section>

      <!-- Actions -->
      <div class="flex md:self-end gap-x-3">
        {{-- Close Button: when clicked navigate back to cedula request page --}}
        <x-primary-button onclick="window.location='{{ route('captain.cedula.table')}}'" type="button"
          class="w-full text-white bg-red-500 focus:outline-red-500 active:outline-red-500 hover:bg-red-900 md:w-28">
          Close</x-primary-button>
    </form>
  </div>
</x-app-layout>
