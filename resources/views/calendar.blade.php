@extends('layouts.app')

@section('title', 'Kalendarz')

@section('content')

    <h2 class="text-center mb-4">
        {{ $date->translatedFormat('F Y') }}
    </h2>

    <form method="GET" action="{{ route('calendar.show') }}" class="row g-2 justify-content-center mb-4">
        <div class="col-auto">
            <input type="number" name="month" class="form-control" value="{{ old('month', $currentMonth) }}" min="1" max="12">
        </div>

        <div class="col-auto">
            <input type="number" name="year" class="form-control" value="{{ old('year', $currentYear) }}" min="1900" max="2100">
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Pokaż</button>
        </div>
    </form>

    @error('month')
        <p class="text-danger text-center">{{ $message }}</p>
    @enderror

    @error('year')
        <p class="text-danger text-center">{{ $message }}</p>
    @enderror

    <div class="text-center mb-3">
        <a href="{{ route('calendar.show', ['month' => $date->copy()->subMonth()->month, 'year' => $date->copy()->subMonth()->year]) }}"
           class="btn btn-outline-secondary btn-sm">
            Poprzedni miesiąc
        </a>

        <a href="{{ route('calendar.show', ['month' => $date->copy()->addMonth()->month, 'year' => $date->copy()->addMonth()->year]) }}"
           class="btn btn-outline-secondary btn-sm">
            Następny miesiąc
        </a>
    </div>

    <table class="table table-bordered text-center bg-white shadow-sm">
        <thead class="table-light">
            <tr>
                @foreach(['Pon','Wt','Śr','Czw','Pt','Sob','Nd'] as $day)
                    <th>{{ $day }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @foreach($weeks as $week)
                <tr>
                    @foreach($week as $day)
                        <td class="
                            {{ $day->isToday() ? 'table-warning fw-bold' : '' }}
                            {{ $day->isSunday() ? 'text-danger' : '' }}
                        ">
                            {{ $day->month === $date->month ? $day->day : '' }}
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection
