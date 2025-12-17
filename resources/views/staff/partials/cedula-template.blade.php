@props(["cedId",
"year","place_of_issue","date_issued","surname","first","middle","address","citizenship","cci","cedula_number",
"gender","place_of_birth","height","date_of_birth","weight","profession", "icr_number", "civil_status"])

{{-- ? Barangay certificate template for print --}}
<div id="print-cedula-{{$cedId}}" class="hidden bg-red-300 print:block">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <div class="relative font-san mx-auto h-[210mm] w-[297mm] max-h-screen">
        {{-- Container for Row 1 and 2 --}}
        <div class="flex">
            {{-- Left side --}}
            <div class="grid w-[63%] grid-cols-6 text-center">
                {{-- Row 1 left --}}
                <div class="col-span-4 p-2 text-3xl font-bold border-2 h-14 border-stone-600">COMMUNITY TAX CERTIFICATE
                </div>
                <div class="col-span-2 p-2 text-3xl text-white bg-black border-2 border-black h-14">INDIVIDUAL</div>
                {{-- Row 2 left --}}
                <div class="col-span-1 py-0.5 px-2 border-2 border-t-0 h-12 border-stone-600">
                    <span class="block text-xs font-semibold">YEAR</span>
                    <span class="block text-lg font-bold">{{$year}}</span>
                </div>
                <div class="col-span-3 py-0.5 px-2 border-2 h-12 border-t-0 border-l-0 border-stone-600">
                    <span class="block text-xs font-semibold text-start">PLACE OF ISSUE (City / Mun./ Prov. )</span>
                    <span class="block text-lg font-bold">{{$place_of_issue}}</span>
                </div>
                <div class="col-span-2 py-0.5 px-2 border-2 h-12 border-t-0 border-l-0 border-stone-600">
                    <span class="block text-xs font-semibold text-start">DATE ISSUED</span>
                    <span class="block text-lg font-bold">{{$date_issued}}</span>
                </div>
            </div>
            {{-- Right side --}}
            <div class="flex-1 border-2 border-l-0 border-stone-600">
                {{-- Row 1 right --}}
                <div class="flex items-center justify-between h-16 p-2 border-b-2 border-stone-600">
                    <span class="block text-3xl font-bold">CCI{{$cci}} </span>
                    <span class="block text-4xl tracking-widest">{{$cedula_number}}</span>
                </div>
                {{-- Row 2 right --}}
                <div class="p-1 mt-0.5 border-t-2 border-stone-600 text-center font-bold">
                    <span>TAXPAYER’S COPY</span>
                </div>
            </div>
        </div>

        {{-- Container for Row 2 and 3 --}}
        <div class="flex">
            {{-- Left side --}}
            <div class="grid w-[63%] grid-cols-6 text-center border-x-2 border-stone-600">
                {{-- Row 1 left --}}
                <div class="col-span-2 py-0.5 px-2 border-b-2 h-12 border-stone-600">
                    <span class="block text-xs font-semibold text-start">NAME (SURNAME)</span>
                    <span class="block text-lg font-bold">{{$surname}}</span>
                </div>
                <div class="col-span-2 py-0.5 px-2 border-b-2 h-12  border-stone-600">
                    <span class="block text-xs font-semibold">(FIRST)</span>
                    <span class="block text-lg font-bold">{{$first}}</span>
                </div>
                <div class="col-span-2 py-0.5 px-2 border-b-2 h-12 border-stone-600">
                    <span class="block text-xs font-semibold">(MIDDLE)</span>
                    <span class="block text-lg font-bold">{{$middle}}</span>
                </div>
                {{-- Row 2 left --}}
                <div class="col-span-6 py-0.5 px-2 border-b-2 h-12 border-stone-600">
                    <span class="block text-xs font-semibold text-start">ADDRESS</span>
                    <span class="block text-lg font-bold">{{$address}}</span>
                </div>
            </div>
            {{-- Right side --}}
            <div class="flex-1 border-2 border-t-0 border-l-0 border-stone-600">
                {{-- Row 1 right --}}
                <div class="flex flex-col items-center h-16 px-2 py-1 space-y-1 border-b-2 border-stone-600">
                    <span class="block text-sm font-medium">TIN (If Any):</span>
                    {{-- TIN boxes --}}
                    <div class="flex justify-between w-full">
                        <div class="grid grid-cols-3 border-2 divide-x-2 border-stone-600 divide-stone-600">
                            <div class="size-6"></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="grid grid-cols-3 border-2 divide-x-2 border-stone-600 divide-stone-600">
                            <div class="size-6"></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="grid grid-cols-3 border-2 divide-x-2 border-stone-600 divide-stone-600">
                            <div class="size-6"></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="grid grid-cols-5 border-2 divide-x-2 border-stone-600 divide-stone-600">
                            <div class="size-6"></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                    </div>
                </div>
                {{-- Row 1 right --}}
                <div class="flex items-center text-xs  p-1.5 h-7 gap-x-10">
                    <span class="block mr-10 font-semibold text-start">SEX:</span>
                    <div class="flex items-center gap-x-2">
                        <div class="grid h-5 grid-cols-2 border-2 divide-x-2 border-stone-600 divide-stone-600">
                            <div class="font-bold text-center size-4">{{strtolower($gender) == "male" ? "/" : ""}}</div>
                            <div class="font-bold text-center size-4">1</div>
                        </div>
                        <span class="block font-medium">MALE</span>
                    </div>
                    <div class="flex items-center gap-x-2 ">
                        <div class="grid h-5 grid-cols-2 border-2 divide-x-2 border-stone-600 divide-stone-600">
                            <div class="font-bold text-center size-4">{{strtolower($gender) == "female" ? "/" : ""}}
                            </div>
                            <div class="font-bold text-center size-4">2</div>
                        </div>
                        <span class="block font-medium ">FEMALE</span>
                    </div>
                </div>
            </div>
        </div>
        {{-- Row 4 --}}
        <div class="grid w-full h-12 grid-cols-11 text-center border-2 border-t-0 border-stone-600">
            <div class="col-span-2 py-0.5 px-2 border-r-2 border-stone-600">
                <span class="block text-xs font-semibold text-start">CITIZENSHIP</span>
                <span class="block text-lg font-bold">{{$citizenship}}</span>
            </div>
            <div class="col-span-2 py-0.5 px-2 border-r-2 border-stone-600">
                <span class="block text-xs font-semibold text-start">ICR NO. (If an Alien)</span>
                <span class="block text-lg font-bold">{{$icr_number}}</span>
            </div>
            <div class="col-span-5 py-0.5 px-2 border-r-2 border-stone-600">
                <span class="block text-xs font-semibold text-start">PLACE OF BIRTH</span>
                <span
                    class="block font-bold {{strlen($place_of_birth) > 40 ? 'text-sm py-1': 'text-base py-0.5'}}">{{$place_of_birth}}</span>
            </div>
            <div class="col-span-2 py-0.5 px-2 ">
                <span class="block text-xs font-semibold text-start">HEIGHT</span>
                <span class="block text-lg font-bold">{{$height}}</span>
            </div>
        </div>
        {{-- Row 5 --}}
        <div class="grid w-full h-12 grid-cols-11 text-center border-2 border-t-0 border-stone-600">
            <div class="col-span-7 py-0.5 px-2  text-xs border-r-2 border-stone-600 flex items-center gap-x-14">
                <p class="block mr-4 font-semibold text-center"><span class="block">CIVIL</span> <span
                        class="block">STATUS</span></p>
                <div class="space-y-0.5">
                    <div class="flex items-center gap-x-2">
                        <div class="grid grid-cols-2 border-2 divide-x-2 border-stone-600 divide-stone-600">
                            <div class="w-5 h-3 font-bold text-center">{{strtolower($civil_status) == "single" ? "/" :
                                ""}}</div>
                            <div class="font-medium leading-none text-[0.7rem] text-center">1</div>
                        </div>
                        <span class="block font-medium ">Single</span>
                    </div>
                    <div class="flex items-center gap-x-2">
                        <div class="grid grid-cols-2 border-2 divide-x-2 border-stone-600 divide-stone-600">
                            <div class="w-5 h-3 font-bold text-center">{{strtolower($civil_status) == "married"
                                ? "/" : ""}}</div>
                            <div class="font-medium leading-none text-[0.7rem] text-center">2</div>
                        </div>
                        <span class="block font-medium ">Married</span>
                    </div>
                </div>
                <div class="space-y-0.5">
                    <div class="flex items-center gap-x-2">
                        <div class="grid grid-cols-2 border-2 divide-x-2 border-stone-600 divide-stone-600">
                            <div class="w-5 h-3 font-bold text-center">{{strtolower($civil_status) == "others" ? "/" :
                                ""}}</div>
                            <div class="font-medium leading-none text-[0.7rem] text-center">3</div>
                        </div>
                        <span class="block font-medium ">Widow/ Widower/ Legally Seperated</span>
                    </div>
                    <div class="flex items-center gap-x-2">
                        <div class="grid grid-cols-2 border-2 divide-x-2 border-stone-600 divide-stone-600">
                            <div class="w-5 h-3 font-bold text-center">{{strtolower($civil_status) == "divorced" ? "/" :
                                ""}}</div>
                            <div class="font-medium leading-none text-[0.7rem] text-center">4</div>
                        </div>
                        <span class="block font-medium ">Divorced</span>
                    </div>
                </div>
            </div>
            <div class="col-span-2 py-0.5 px-2 border-r-2 border-stone-600">
                <span class="block text-xs font-semibold text-start">DATE OF BIRTH</span>
                <span class="block text-lg font-bold">{{$date_of_birth}}</span>
            </div>
            <div class="col-span-2 py-0.5 px-2 ">
                <span class="block text-xs font-semibold text-start">WEIGHT</span>
                <span class="block text-lg font-bold">{{$weight}}</span>
            </div>
        </div>
        {{-- Row 6 --}}
        <div class="grid w-full h-12 grid-cols-11 text-xs text-center border-2 border-t-0 border-stone-600">
            <div class="col-span-7 py-0.5 px-2 border-r-2 border-stone-600">
                <span class="block font-semibold text-start">PROFESSION / OCCUPATION / BUSINESS</span>
                <span class="block text-lg font-bold">{{$profession}}</span>
            </div>
            <div class="col-span-2 py-0.5 px-2 border-r-2 border-stone-600 grid place-items-center">
                <p class="block mr-4 font-semibold text-center"><span class="block">TAXABLE</span> <span
                        class="block">AMOUNT</span></p>
            </div>
            <div class="col-span-2 py-0.5 px-2 grid place-items-center">
                <p class="block mr-4 font-semibold text-center"><span class="block">COMMUNITY</span> <span
                        class="block">TAX DUE</span></p>
            </div>
        </div>
        {{-- Row 7 --}}
        <div class="grid w-full h-12 grid-cols-11 border-2 border-t-0 border-stone-600">
            <div class="col-span-7 p-2 border-r-2 border-stone-600">
                <p class="text-xl font-semibold">A. BASIC COMMUNITY TAX (₱5.00) VOLUNTARY OR EXEMPTED (₱1.00)</p>
            </div>
            <div class="col-span-2 border-r-2 bg-zinc-300 border-stone-600"></div>
            <div class="col-span-2 py-0.5 px-2 flex items-center">
                <span class="font-semibold text-start">₱</span>
            </div>
        </div>
        {{-- Row 8 --}}
        <div class="grid w-full h-12 grid-cols-11 border-2 border-t-0 border-stone-600">
            <div class="col-span-7 p-2 border-r-2 border-stone-600">
                <p class="text-xl font-semibold">B. ADDITIONAL COMMUNITY TAX (tax not to exceed ₱5,000.00)</p>
            </div>
            <div class="col-span-2 border-r-2 bg-zinc-300 border-stone-600"></div>
            <div class="col-span-2 bg-zinc-300"></div>
        </div>
        {{-- Row 9 --}}
        <div class="grid w-full h-12 grid-cols-11 border-2 border-t-0 border-stone-600">
            <div class="flex items-center  col-span-7 px-3 border-r-2 py-0.5 border-stone-600 gap-x-4">
                <span class="block font-medium">1.</span>
                <p class="text-xs font-medium">GROSS RECEIPTS OR EARNINGS DERIVED FROM BUSINESS DURING THE
                    <span class="block">PRECEDING YEAR ( ₱1.00 for every ₱ 1,000.00 )</span>
                </p>
            </div>
            <div class="col-span-2 py-0.5 px-2 flex items-center  border-r-2 border-stone-600">
                <span class="font-semibold text-start">₱</span>
            </div>
            <div class="col-span-2"></div>
        </div>
        {{-- Row 10 --}}
        <div class="grid w-full h-12 grid-cols-11 border-2 border-t-0 border-stone-600">
            <div class="flex items-center  col-span-7 px-3 border-r-2 py-0.5 border-stone-600 gap-x-4">
                <span class="block font-medium">2.</span>
                <p class="text-xs font-medium">SALARIES OR GROSS RECEIPT OR EARNINGS DERIVED FROM EXERCISE OF
                    <span class="block">PROFESSION OR PURSUIT OF ANY OCCUPATION ( ₱1.00 for every ₱ 1,000.00 )</span>
                </p>
            </div>
            <div class="col-span-2 border-r-2 border-stone-600"></div>
            <div class="col-span-2"></div>
        </div>
        {{-- Row 11 --}}
        <div class="grid w-full h-12 grid-cols-11 border-2 border-t-0 border-stone-600">
            <div class="flex items-center  col-span-7 px-3 border-r-2 py-0.5 border-stone-600 gap-x-4">
                <span class="block font-medium">3.</span>
                <p class="text-xs font-medium">INCOME FROM REAL PROPERTY ( ₱1.00 for every ₱ 1,000.00 )</p>
            </div>
            <div class="col-span-2 border-r-2 border-stone-600"></div>
            <div class="col-span-2"></div>
        </div>
        {{-- Row 12-16 --}}
        <div class="grid w-full grid-cols-11 border-2 border-t-0 border-stone-600">
            {{-- Column 1 and Row 1-4 --}}
            <div class="col-span-2 row-span-4 px-2 py-1 border-r-2 border-stone-600">
                <p class="text-lg font-bold leading-5 text-center">Right Thumb <span class="block">Print</span>
                </p>
            </div>
            {{-- Column 2 and Row 1-2 --}}
            <div class="col-span-5 row-span-2 px-4 py-2 border-b-2 border-r-2 border-stone-600">
                <p class="text-xs font-medium">TAXPAYER’S SIGNATURE</p>
            </div>
            {{-- Column 3 and Row 1 --}}
            <div
                class="grid col-span-2 text-xs font-bold border-b-2 border-r-2 h-11 place-items-center border-stone-600">
                TOTAL</div>
            {{-- Column 4 and Row 1 --}}
            <div class="col-span-2 h-11 py-0.5 px-2 flex border-b-2 border-stone-600 items-center">
                <span class="font-semibold text-start">₱</span>
            </div>
            {{-- Column 3 and Row 2 --}}
            <div
                class="grid col-span-2 text-xs font-bold border-b-2 border-r-2 h-11 place-items-center border-stone-600">
                INTEREST</div>
            {{-- Column 4 and Row 2 --}}
            <div class="col-span-2 border-b-2 border-stone-600"></div>
            {{-- Column 2 and Row 2-4 --}}
            <div
                class="flex flex-col items-center justify-end col-span-5 row-span-2 px-4 py-2 border-r-2 border-stone-600">
                <div>_____________________________________________________</div>
                <p class="text-xs font-medium text-center">MUNICIPAL / CITY TREASURER</p>
            </div>
            {{-- Column 3 and Row 3 --}}
            <div
                class="grid col-span-2 text-xs font-bold border-b-2 border-r-2 h-11 place-items-center border-stone-600">
                TOTAL AMOUNT PAID</div>
            <div class="col-span-2 py-0.5 px-2 flex h-11 items-center border-b-2 border-stone-600">
                <span class="font-semibold text-start">₱</span>
            </div>
            {{-- Column 4 and Row 3 --}}
            <div class="col-span-4 px-2 py-0.5 h-11"><span class="text-xs font-medium">(In words):</span></div>
            {{-- Column 3 and Row 4 --}}
        </div>
    </div>
</div>