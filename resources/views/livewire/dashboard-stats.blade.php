<div>

    <div class="grid auto-rows-min gap-4 md:grid-cols-4">
        {{-- <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 bg-white dark:bg-neutral-800">
            <h2 class="text-sm font-medium text-gray-600 dark:text-gray-300">Total Orders</h2>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $ordersCount }}</p>
        </div>
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 bg-white dark:bg-neutral-800">
            <h2 class="text-sm font-medium text-gray-600 dark:text-gray-300">Total Items</h2>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $itemsCount }}</p>
        </div>
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 bg-white dark:bg-neutral-800">
            <h2 class="text-sm font-medium text-gray-600 dark:text-gray-300">Total Suppliers</h2>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $suppliersCount }}</p>
        </div>
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 bg-white dark:bg-neutral-800">
            <h2 class="text-sm font-medium text-gray-600 dark:text-gray-300">Total Customers</h2>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $customersCount }}</p>
        </div> --}}


        <div class="rounded-xl bg-amber-50 border border-neutral-200 dark:border-neutral-700 p-4 dark:bg-neutral-800">
            <h2 class="text-sm font-medium text-gray-600 dark:text-gray-300">Who's Birthday is today</h2>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">Birthdays - 🎂</p>
            <ul>
                @foreach ($todaysBirthdays as $person)
                <li>
                    <span>Today is {{$person->first_name}} {{$person->middle_name}} {{$person->last_name}}'s
                        birthday!</span>
                </li>
                @endforeach
            </ul>
            @if ($todaysBirthdays->isNotEmpty())
                <p> &#127801; Gtech Wishes you all the best wishes &#127801; </p>
            @endif
        </div>
        @php
        use Carbon\Carbon;

        // Sort upcoming birthdays by month-day
        $upcomingBirthdays = $upcomingBirthdays->sortBy(function ($person) {
        return Carbon::parse($person->dob)->format('m-d');
        });
        @endphp

        <div class="rounded-xl border border-pink-300 bg-pink-50 dark:border-pink-500 dark:bg-pink-900/20 p-4">
            <h2 class="text-sm font-medium text-pink-600 dark:text-pink-300 flex items-center" icon="cake">🎂 Upcoming
                Birthdays in Two Weeks</h2>
            <p class="text-2xl font-bold text-pink-800 dark:text-pink-100 mb-2">Upcoming Birthdays</p>

            <ul class="list-decimal list-inside pl-5 space-y-1 text-pink-700 dark:text-pink-200">
                @foreach ($upcomingBirthdays as $person)
                <li class="flex items-center gap-1">
                    <span>{{ $person->first_name }} {{ $person->middle_name }} {{ $person->last_name }}</span>
                    <span class="text-pink-500">on</span>
                    <span class="font-medium">{{ Carbon::parse($person->dob)->format('F j') }}</span>
                </li>
                @endforeach
            </ul>
        </div>



        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 bg-red-50 dark:bg-neutral-800">
            <h2 class="text-sm font-medium text-gray-600 dark:text-gray-300">Who is on leave?</h2>
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Members on Leave:</h2>
                <ol class="list-decimal pl-6 text-gray-800 dark:text-gray-200 text-lg">
                    @foreach ($leaves as $leave)
                    @foreach ($leave->users as $user)
                    @php
                    $today = strtotime(now());
                    $endLeave = strtotime($leave->dateTo);
                    $daysLeft = round(($endLeave - $today) / (60 * 60 * 24) + 1);
                    @endphp
                    <li class="text-sm font-medium text-gray-600 dark:text-gray-300">
                        {{ $user->name }} till {{ $leave->dateTo }},
                        ({{ $daysLeft }} more {{ Str::plural('day', $daysLeft) }})
                    </li>
                    @endforeach
                    @endforeach
                </ol>
            </div>

        </div>
       <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 bg-white dark:bg-neutral-800">
    <h2 class="text-sm font-medium text-gray-600 dark:text-gray-300">Upcoming leave plan</h2>
    <p class="text-2xl font-bold text-gray-900 dark:text-white">Upcoming leave plan</p>
    <ol class="list-decimal pl-6 text-gray-800 dark:text-gray-200 text-lg">
        @foreach ($upcomingLeaves as $leave)
            @foreach ($leave->users as $user)
                <li class="text-sm font-medium text-gray-600 dark:text-gray-300">
                    {{ $user->name }} from {{ $leave->dateFrom }} to {{ $leave->dateTo }}
                </li>
            @endforeach
        @endforeach
    </ol>
</div>


    </div>
    <br>
    <div class="text-2xl font-bold text-gray-900 dark:text-white">Public Holidays</div>
    <div class="flex gap-2 float-end mb-3">

        <flux:select wire:model.live='filterByCountry' class="!w-50" placeholder="Filter by country...">

            <flux:select.option>Germany</flux:select.option>
            <flux:select.option>Cyprus</flux:select.option>
            <flux:select.option>China</flux:select.option>
        </flux:select>

        <flux:input class="md:w-50" wire:model.live="search" icon="magnifying-glass"
            placeholder="Search {{ $title }}" />
    </div>

    <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 bg-white dark:bg-neutral-800">
        <table class="table-default w-full mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Country</th>
                    <th>Date</th>
                    <th>Day</th>
                    <th>Holiday name</th>
                    <th>Type</th>
                    <th>Comments</th>

                </tr>
            </thead>
            <tbody>
                @forelse ($holidays as $holiday)
                <tr>
                    <td>{{ $holiday->id }}</td>
                    <td>{{ $holiday->country }}</td>
                    <td>{{ $holiday->date }}</td>
                    <td>{{ $holiday->day }}</td>
                    <td>{{ $holiday->name }}</td>
                    <td>{{ $holiday->type }}</td>
                    <td>{{ $holiday->comments }}</td>

                </tr>
                @empty
                <tr>
                    <th colspan="10">No holiday records found for upcomng two weeks</th>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>