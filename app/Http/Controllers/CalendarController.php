<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalendarRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function show(CalendarRequest $request)
    {

        $month = $request->month;
        $year = $request->year;

        $date = Carbon::create($year, $month, 1);
        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();

        $weeks = [];
        $current = $startOfMonth->copy()->startOfWeek(Carbon::MONDAY);

        while ($current <= $endOfMonth->copy()->endOfWeek(Carbon::SUNDAY)) {
            $weeks[] = collect(range(0, 6))->map(fn($i) => $current->copy()->addDays($i));
            $current->addWeek();
        }

        return view('calendar', [
            'weeks' => $weeks,
            'date' => $date,
            'currentMonth' => $month,
            'currentYear' => $year,
        ]);
    }
}
