<div>
    @if (! request()->routeIs('timetracker'))
    <div class="mt-5 mb-5">
        @if (session('success'))
        <flux:callout variant="success" icon="check-circle" heading="{{ session('success') }}" />
        @endif

        @if (session('error'))
        <flux:callout variant="danger" icon="check-circle" heading="{{ session('error') }}" />
        @endif
    </div>
    @if ($isSignedIn)
    <flux:button class="mt-5" icon="arrow-left-start-on-rectangle" variant="danger" wire:click="signMeOut">
        Sign out from work
    </flux:button>
    @else
    <flux:button class="mt-5" icon="arrow-left-start-on-rectangle" variant="primary" wire:click="trackMe">
        Sign in to work
    </flux:button>
    @endif
    @endif
    <br />

    @if (request()->routeIs('timetracker'))
    @php
    // use Carbon\Carbon;
    @endphp
    <table class="table-default">
        <thead>
            <tr>
                <th>ID</th>
                <th>User_id</th>
                <th>Date</th>
                <th>Time in</th>
                <th>Time out</th>
                <th>Work-H</th>
                <th>Diff</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($signIns as $signIn)
            @php
                $isToday = $signIn->sign_date === date('Y-m-d');
            @endphp
            <tr>
                <td>{{ $signIn->id }}</td>
                <td>{{ $signIn->user_id }}</td>
                <td>{{ $signIn->sign_date }}</td>

                <td>{{ $signIn->time_in }}</td>
                <td>
                    @if (is_null($signIn->time_out) && $isToday)
                    <span style="color: green;">Not signed out</span>
                    @elseif (is_null($signIn->time_out))
                    <span style="color: red;">Forgot to sign out</span>
                    @else
                    {{ $signIn->time_out }}
                    @endif
                </td>
                <td>8</td>
                <td>

                    @if (!$isToday && !is_null($signIn->time_out))
                    @php
                    $start = \Carbon\Carbon::parse($signIn->time_in);
                    $end = \Carbon\Carbon::parse($signIn->time_out);
                    $workedHours = $start->diffInMinutes($end) / 60;
                    $diff = round($workedHours - 8, 2);
                    @endphp

                    {{ $diff > 0 ? '+' . $diff : $diff }}
                    @elseif (!$isToday && is_null($signIn->time_out))
                    N/A
                    @else
                    <!-- For today, leave blank or handle differently -->
                    @endif
                </td>
                @if (is_null($signIn->time_out) && !$isToday)
                <!-- Optional request cell for missed logout on non-today records -->
                <td>Request</td>
                @endif
            </tr>
            @endforeach
        </tbody>

    </table>
    @endif
</div>