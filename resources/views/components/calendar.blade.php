<div x-data="app()" x-init="[initDate(), getNoOfDays()]" x-cloak>
    <div class="m-auto">
        <div class="overflow-hidden bg-white rounded-md shadow h-80 md:h-[19rem] lg:h-96">
            <!-- Header -->
            <div class="flex items-center justify-between px-6 pt-4 pb-2 md:pt-2">
                <div>
                    <span x-text="MONTH_NAMES[month]" class="text-xl font-bold text-gray-800"></span>
                    <span x-text="year" class="ml-1 text-xl font-normal text-gray-600"></span>
                </div>
                <!-- Next and Prev button -->
                <div class="px-1 border rounded-lg" style="padding-top: 2px;">
                    <button type="button"
                        class="inline-flex items-center p-1 leading-none transition duration-100 ease-in-out rounded-lg cursor-pointer hover:bg-gray-200"
                        :class="{ 'cursor-not-allowed opacity-25': month == 0 }" :disabled="month == 0 ? true : false"
                        @click="month--; getNoOfDays()">
                        <svg class="inline-flex w-6 h-6 leading-none text-gray-500" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <div class="inline-flex h-6 border-r"></div>
                    <button type="button"
                        class="inline-flex items-center p-1 leading-none transition duration-100 ease-in-out rounded-lg cursor-pointer hover:bg-gray-200"
                        :class="{ 'cursor-not-allowed opacity-25': month == 11 }" :disabled="month == 11 ? true : false"
                        @click="month++; getNoOfDays()">
                        <svg class="inline-flex w-6 h-6 leading-none text-gray-500" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Body -->
            <div class="px-4">
                <div class="grid grid-cols-7">
                    @foreach (['SUN','MON','TUE','WED','THU','FRI','SAT'] as $item)
                    <div class="py-2">
                        <div
                            class="text-sm font-bold tracking-wide text-center text-gray-600 uppercase lg:text-sm md:text-xs">
                            {{$item}}</div>
                    </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-7 border-t border-l ">
                    <!-- Empty cells in the calendar -->
                    <template x-for="blankday in blankdays">
                        <div class="h-10 border-b border-r text-end lg:h-14 max-h-16"></div>
                    </template>
                    <!-- days in the calendar -->
                    <template x-for="(date, dateIndex) in no_of_days" :key="dateIndex">
                        <div class="flex items-center justify-center h-10 border-b border-r lg:h-14 max-h-16">
                            <div x-text="date" class="px-2 py-1 leading-none rounded-full cursor-pointer " :class="{
                                    'bg-blue-500 text-white': isToday(date) ==
                                        true,
                                    'text-gray-700 hover:bg-blue-200': isToday(date) == false
                                }">
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>


    <script>
        const MONTH_NAMES = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September',
            'October', 'November', 'December'
        ];
        const DAYS = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

        function app() {
            return {
                month: '',
                year: '',
                no_of_days: [],
                blankdays: [],
                days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],

                initDate() {
                    let today = new Date();
                    this.month = today.getMonth();
                    this.year = today.getFullYear();
                    this.datepickerValue = new Date(this.year, this.month, today.getDate()).toDateString();
                },

                isToday(date) {
                    const today = new Date();
                    const d = new Date(this.year, this.month, date);

                    return today.toDateString() === d.toDateString() ? true : false;
                },

                getNoOfDays() {
                    let daysInMonth = new Date(this.year, this.month + 1, 0).getDate();

                    // find where to start calendar day of week
                    let dayOfWeek = new Date(this.year, this.month).getDay();
                    let blankdaysArray = [];
                    for (var i = 1; i <= dayOfWeek; i++) {
                        blankdaysArray.push(i);
                    }

                    let daysArray = [];
                    for (var i = 1; i <= daysInMonth; i++) {
                        daysArray.push(i);
                    }

                    this.blankdays = blankdaysArray;
                    this.no_of_days = daysArray;
                }
            }
        }
    </script>
</div>