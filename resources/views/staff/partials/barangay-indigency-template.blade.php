@props(['certId', 'name', 'age', 'gender', 'civilStatus', 'citizenship', 'address', 'issuedDate'])

{{-- ? Barangay certificate template for print --}}
<div id="print-barangay-indigency-{{ $certId }}" class="hidden print:block">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <div class="relative font-san py-10 mx-auto w-[210mm] h-[296mm] max-h-full">
        {{-- Header --}}
        <div class="flex flex-col items-center w-full font-semibold">
            <div class="absolute left-4 size-28">
                <x-application-logo class="object-contain w-full h-full" />
            </div>

            <span>Republic of the Philippines</span>
            <span>Province of Misamis Oriental</span>
            <span>Municipality of Tagoloan</span>
            <span class="text-lg font-bold">BARANGAY STA ANA</span>

            <span class="mt-12 text-lg font-semibold text-center">OFFICE OF THE PUNONG BARANGAY</span>
        </div>
        {{-- Divider --}}
        <hr class="mt-8 mb-16 border-t-2 border-black" />

        {{-- Title: Certificate type --}}
        <h1 class="text-2xl font-bold text-center">BARANGAY CERTIFICATION</h1>

        {{-- Body --}}
        <span class="block my-8 text-lg font-bold ">TO WHOM IT MAY CONCERN:</span>

        <div class="space-y-6 font-medium text-justify">
            <p class="indent-10">As per record of this barangay, <span id="name"
                    class="font-bold">{{ $name }}</span>,
                <span id="age">{{ $age }}</span> years old,
                <span id="gender">{{ $gender }}</span>, <span id="civil-status">{{ $civilStatus }}</span>, a
                <span id="citizenship">{{ $citizenship }}</span>
                citizen, is a bonafide
                resident of <span id="address">{{ $address }}</span>.
            </p>
            <p class="indent-10">This certifies further, that the aforementioned belongs to an <span
                    class="font-bold">INDIGENT FAMILY</span>.</p>
            <p class="indent-10"> This certification is issued upon the request of the above-name mention for <span
                    id="purpose" class="font-bold">SCHOOL</span> purposes
                this may serve.
            </p>
            <p class="indent-10">Issued on this
                <span id="issued-date" class="font-bold">
                <?php
                    $issuedDateTime = new DateTime($issuedDate);
                    echo $issuedDateTime->format('jS \d\a\y \o\f F, Y');
            ?>
            </span> at
                Barangay, Sta Ana, Tagoloan
                Misamis
                Oriental.</p>
        </div>

        {{-- Signature --}}
        <div class="absolute text-center right-10 bottom-20">
            <span class="block font-bold">HON. ELMO D. RAGANDANG</span>
            <span class="block text-sm font-semibold">Punong Barangay</span>
        </div>
    </div>
</div>
