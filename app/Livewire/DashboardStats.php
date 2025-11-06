<?php
namespace App\Livewire;

use App\Models\Customer;
use App\Models\Holiday;
use App\Models\Item;
use App\Models\LeaveRequest;
use App\Models\Order;
use App\Models\Supplier;
use App\Models\Team;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class DashboardStats extends Component
{
    use WithPagination;
    public $ordersCount;

    public $itemsCount;

    public $suppliersCount;

    public $customersCount;

    public bool $enableEdit = false;

    public bool $isUpdate = false;

    public $holidayId;

    public string $search = '';

    public string $filterByCountry = '';

    public string $title = 'Public Holidays';

    public function mount()
    {
        $this->ordersCount    = Order::count();
        $this->itemsCount     = Item::count();
        $this->suppliersCount = Supplier::count();
        $this->customersCount = Customer::count();
    }

    public function render()
    {
        $today = now()->toDateString();

        $usersOnLeaveToday = LeaveRequest::whereDate('dateFrom', '<=', $today)
            ->whereDate('dateTo', '>=', $today)
            ->where('status', 'approved')
            ->with('users') // eager load user
            ->get();
        $leaves = $usersOnLeaveToday;
        //dd($leaves);

        $holidays = Holiday::search($this->search)
            ->when($this->filterByCountry, function ($query) {
                $query->where('country', $this->filterByCountry);
            })
            ->whereBetween('date', [Carbon::today(), Carbon::today()->addWeeks(2)])
            ->get();

// Get today's date and two weeks from now
        $today         = Carbon::today();
        $twoWeeksLater = Carbon::today()->addWeeks(2);

// 1. Today's birthdays
        $todaysBirthdays = Team::whereMonth('dob', $today->month)
            ->whereDay('dob', $today->day)
            ->get();

// 2. Upcoming birthdays (next two weeks)
        $upcomingBirthdays = Team::whereRaw('DATE_FORMAT(dob, "%m-%d") > ?', [$today->format('m-d')])
            ->whereRaw('DATE_FORMAT(dob, "%m-%d") <= ?', [$twoWeeksLater->format('m-d')])
            ->get();
// up coming leaves;
$upcomingLeaves = LeaveRequest::where('status', 'approved')
    ->whereDate('dateFrom', '>=', $today)
    ->whereDate('dateFrom', '<=', $twoWeeksLater)
    ->with('users') // eager load the related users
    ->get();

        return view('livewire.dashboard-stats', compact('leaves', 'holidays', 'todaysBirthdays', 'upcomingBirthdays', 'upcomingLeaves'));
    }
}
