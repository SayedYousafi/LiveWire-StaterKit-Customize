<?php
namespace App\Livewire\Attendance;

use App\Models\Signin;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TimeTracker extends Component
{
    public $isSignedIn = false;
    public $signIns;
    public function signMeOut()
    {
         $this->isSignedIn = false;
        $user = Auth::user();

        // Find the latest sign-in for today
        $todaySignin = Signin::where('user_id', $user->id)
            //->whereDate('time_in', now()->toDateString())
            ->whereDate('sign_date', now()->toDateString())
            ->whereNull('time_out')
            ->latest('time_in')
            ->first();

        // If user has signed in today and not yet signed out, sign them out
        if ($todaySignin) {
            $todaySignin->update([
                'time_out' => now(),
            ]);
            session()->flash('success', 'Signed out successfully.');
            return; // stop further execution
        }

        // Otherwise, notify that user is not signed in today
        session()->flash('error', 'No active session found for today.');
        //return $this->redirect(route('timetracker'), navigate: true);
    }

    public function trackMe()
    {
        $this->isSignedIn = true;
        $user = Auth::user();

        // Prevent duplicate sign-ins on the same day (if not signed out yet)
        $alreadySignedIn = Signin::where('user_id', $user->id)
            ->whereDate('sign_date', now()->toDateString())
            ->whereNotNull('time_in')
            ->whereNull('time_out')
            ->exists();

        if ($alreadySignedIn) {
            session()->flash('error', 'You are already signed in today.');
            return; // stop further execution
        }

        // Track new sign-in
        Signin::create([
            'user_id'  => $user->id,
            'sign_date' =>now(),
            'time_in' => now(),
            'login_ip' => request()->ip(),
        ]);

        session()->flash('success', 'Signed in successfully.');
        //return $this->redirect(route('timetracker'), navigate: true);
    }

    public function render()
    {
        $this->signIns = Signin::latest()->get();
        return view('livewire.attendance.time-tracker')
        ->with([
            'signIns' => $this->signIns,
        ]);
    }
}
