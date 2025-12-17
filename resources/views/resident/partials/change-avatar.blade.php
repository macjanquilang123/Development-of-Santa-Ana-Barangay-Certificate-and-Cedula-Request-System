@props(['default' => '/images/default-profile-avatar.jpg'])
<x-alert message="Accepted formats are png and jpeg." />
<form onsubmit="updateProfile(event)" action="{{ route('image.upload') }}" method="POST"
  class="flex flex-col justify-between flex-1 gap-6 2xl:pt-8" enctype="multipart/form-data">
  @method('PUT')
  @csrf
  <div class="flex-1 m-auto">
    {{-- Display current profile picture --}}
    <div class="w-64 h-64 mb-2"><img class="object-contain w-full h-full"
        src="{{ $profilePic ? asset($profilePic) : $default }}" /></div>
    {{-- input element for accepting new picture --}}
    <input type="file"
      class="block w-64 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-teal-500 file:py-2.5 file:px-4 file:text-sm file:font-semibold file:text-white hover:file:bg-primary-700 focus:outline-none disabled:pointer-events-none disabled:opacity-60 cursor-pointer"
      name="image" />
  </div>
  <div class="lg:self-end">
    <x-primary-button type="submit"
      class="w-full text-white bg-green-500 lg:w-auto focus:outline-green-500 active:outline-green-500 hover:bg-green-900">
      Save
      Changes</x-primary-button>
  </div>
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
              Swal.fire({
                  title: "Updated",
                  icon: "success",
                  showConfirmButton: false,
              });
              // if confirmed then submit form
              form.submit();
          }
      });
  }
</script>