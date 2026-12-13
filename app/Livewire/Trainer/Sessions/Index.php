<?php

declare(strict_types=1);

namespace App\Livewire\Trainer\Sessions;

use App\Actions\GetTrainerSchedule;
use App\Enums\PtSessionStatus;
use App\Models\PtSession;
use App\Services\PtSessionService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url(as: 'd')]
    public string $date = '';

    #[Url(as: 'v')]
    public string $view = 'month';

    #[Url(as: 'm')]
    public string $mode = 'calendar';

    #[Url(as: 'status')]
    public string $taskStatusFilter = 'all';

    public bool $viewDropdownOpen = false;

    public function mount(): void
    {
        if (Auth::id()) {
            app(PtSessionService::class)->completePastConfirmedSessions(Auth::id());
        }

        if (empty($this->date) && request()->has('date')) {
            $this->date = (string) request()->query('date');
        }

        $this->date = $this->date ?: now('Asia/Jakarta')->toDateString();

        $explicitMode = request()->query('m', request()->query('mode'));
        if (in_array($explicitMode, ['calendar', 'tasks'], true)) {
            $this->mode = (string) $explicitMode;
        }

        $tab = request()->query('tab');
        if ($tab === 'today') {
            $this->date = now('Asia/Jakarta')->toDateString();
            $this->view = 'day';
            $this->mode = $explicitMode === 'calendar' ? 'calendar' : 'tasks';
        } elseif (in_array($tab, ['all', 'pending', 'confirmed', 'completed', 'cancelled'], true)) {
            $this->taskStatusFilter = (string) $tab;
            if (! $explicitMode) {
                $this->mode = 'tasks';
            }
        } elseif (request()->has('status') && ! $explicitMode) {
            $this->mode = 'tasks';
        }

        if ($this->view === 'daily') {
            $this->view = 'day';
        } elseif ($this->view === 'weekly') {
            $this->view = 'week';
        } elseif (! in_array($this->view, ['day', 'week', 'month'])) {
            $this->view = 'month';
        }

        if (! in_array($this->mode, ['calendar', 'tasks'])) {
            $this->mode = 'calendar';
        }

        if (! in_array($this->taskStatusFilter, ['all', 'pending', 'confirmed', 'completed', 'cancelled'], true)) {
            $this->taskStatusFilter = 'all';
        }
    }

    public function updatedDate(string $value): void
    {
        try {
            Carbon::parse($value);
        } catch (\Exception $e) {
            $this->date = now('Asia/Jakarta')->toDateString();
        }
    }

    public function toggleViewDropdown(): void
    {
        $this->viewDropdownOpen = ! $this->viewDropdownOpen;
    }

    public function closeViewDropdown(): void
    {
        $this->viewDropdownOpen = false;
    }

    public function setView(string $view): void
    {
        $v = match ($view) {
            'daily' => 'day',
            'weekly' => 'week',
            default => $view,
        };

        if (in_array($v, ['day', 'week', 'month'])) {
            $this->view = $v;
            $this->viewDropdownOpen = false;
        }
    }

    public function setMode(string $mode): void
    {
        if (in_array($mode, ['calendar', 'tasks'])) {
            $this->mode = $mode;
            $this->viewDropdownOpen = false;
        }
    }

    public function setTaskStatusFilter(string $status): void
    {
        if (in_array($status, ['all', 'pending', 'confirmed', 'completed', 'cancelled'], true)) {
            $this->taskStatusFilter = $status;
            unset($this->tasksList);
        }
    }

    public function goToToday(): void
    {
        $this->date = now('Asia/Jakarta')->toDateString();
    }

    public function previousPeriod(): void
    {
        $carbon = Carbon::parse($this->date);
        if ($this->view === 'day') {
            $this->date = $carbon->subDay()->toDateString();
        } elseif ($this->view === 'week') {
            $this->date = $carbon->subWeek()->toDateString();
        } else {
            $this->date = $carbon->subMonth()->toDateString();
        }
    }

    public function nextPeriod(): void
    {
        $carbon = Carbon::parse($this->date);
        if ($this->view === 'day') {
            $this->date = $carbon->addDay()->toDateString();
        } elseif ($this->view === 'week') {
            $this->date = $carbon->addWeek()->toDateString();
        } else {
            $this->date = $carbon->addMonth()->toDateString();
        }
    }

    public function previousMonth(): void
    {
        $this->previousPeriod();
    }

    public function nextMonth(): void
    {
        $this->nextPeriod();
    }

    public function goToDate(string $date): void
    {
        $this->date = $date;
    }

    #[Computed]
    public function sessions()
    {
        $viewType = $this->view === 'week' ? 'weekly' : 'daily';

        return app(GetTrainerSchedule::class)->execute(
            Auth::id() ?? 1, // fallback for testing if no auth
            $this->date,
            $viewType
        );
    }

    #[Computed]
    public function weekDays(): array
    {
        $carbon = Carbon::parse($this->date);
        $start = $carbon->copy()->startOfWeek(Carbon::SUNDAY);

        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $dates[] = $start->copy()->addDays($i);
        }

        return $dates;
    }

    #[Computed]
    public function tasksList()
    {
        $carbon = Carbon::parse($this->date);

        if ($this->view === 'day') {
            $startDate = $carbon->toDateString();
            $endDate = $carbon->toDateString();
        } elseif ($this->view === 'week') {
            $startDate = $carbon->copy()->startOfWeek(Carbon::SUNDAY)->toDateString();
            $endDate = $carbon->copy()->endOfWeek(Carbon::SATURDAY)->toDateString();
        } else {
            // Month
            $startDate = $carbon->copy()->startOfMonth()->toDateString();
            $endDate = $carbon->copy()->endOfMonth()->toDateString();
        }

        $query = PtSession::with(['member.memberProfile', 'quota.ptPackage', 'memberPtQuota.ptPackage'])
            ->where('trainer_id', Auth::id() ?? 1)
            ->whereBetween('session_date', [$startDate, $endDate]);

        if ($this->taskStatusFilter === 'pending') {
            $query->where('status', PtSessionStatus::Pending->value);
        } elseif ($this->taskStatusFilter === 'confirmed') {
            $query->whereIn('status', [PtSessionStatus::Confirmed->value, PtSessionStatus::Scheduled->value]);
        } elseif ($this->taskStatusFilter === 'completed') {
            $query->whereIn('status', [PtSessionStatus::Completed->value, PtSessionStatus::Done->value]);
        } elseif ($this->taskStatusFilter === 'cancelled') {
            $query->where('status', PtSessionStatus::Cancelled->value);
        }

        return $query
            ->orderBy('session_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get()
            ->groupBy(fn ($session) => Carbon::parse($session->session_date)->locale('id')->translatedFormat('D, d M Y'));
    }

    #[Computed]
    public function taskStatusCounts(): array
    {
        $carbon = Carbon::parse($this->date);

        if ($this->view === 'day') {
            $startDate = $carbon->toDateString();
            $endDate = $carbon->toDateString();
        } elseif ($this->view === 'week') {
            $startDate = $carbon->copy()->startOfWeek(Carbon::SUNDAY)->toDateString();
            $endDate = $carbon->copy()->endOfWeek(Carbon::SATURDAY)->toDateString();
        } else {
            $startDate = $carbon->copy()->startOfMonth()->toDateString();
            $endDate = $carbon->copy()->endOfMonth()->toDateString();
        }

        $base = PtSession::where('trainer_id', Auth::id() ?? 1)
            ->whereBetween('session_date', [$startDate, $endDate]);

        $counts = (clone $base)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $confirmedCount = (int) ($counts[PtSessionStatus::Confirmed->value] ?? 0) + (int) ($counts[PtSessionStatus::Scheduled->value] ?? 0);
        $completedCount = (int) ($counts[PtSessionStatus::Completed->value] ?? 0) + (int) ($counts[PtSessionStatus::Done->value] ?? 0);

        return [
            'all' => (clone $base)->count(),
            'pending' => (int) ($counts[PtSessionStatus::Pending->value] ?? 0),
            'confirmed' => $confirmedCount,
            'completed' => $completedCount,
            'cancelled' => (int) ($counts[PtSessionStatus::Cancelled->value] ?? 0),
        ];
    }

    #[Computed]
    public function monthGrid(): array
    {
        $carbon = Carbon::parse($this->date);
        $startOfMonth = $carbon->copy()->startOfMonth();
        $endOfMonth = $carbon->copy()->endOfMonth();

        // Google Calendar starts on Sunday
        $gridStart = $startOfMonth->copy()->startOfWeek(Carbon::SUNDAY);
        $gridEnd = $endOfMonth->copy()->endOfWeek(Carbon::SATURDAY);

        $days = [];
        $curr = $gridStart->copy();
        while ($curr->lte($gridEnd)) {
            $days[] = $curr->copy();
            $curr->addDay();
        }

        return $days;
    }

    #[Computed]
    public function monthSessions()
    {
        $carbon = Carbon::parse($this->date);
        $startOfMonth = $carbon->copy()->startOfMonth()->startOfWeek(Carbon::SUNDAY);
        $endOfMonth = $carbon->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);

        $startOfWeek = $carbon->copy()->startOfWeek(Carbon::SUNDAY);
        $endOfWeek = $carbon->copy()->endOfWeek(Carbon::SATURDAY);

        $from = $startOfMonth->min($startOfWeek)->toDateString();
        $to = $endOfMonth->max($endOfWeek)->toDateString();

        return PtSession::with(['member.memberProfile', 'quota.ptPackage', 'memberPtQuota.ptPackage'])
            ->where('trainer_id', Auth::id() ?? 1)
            ->whereBetween('session_date', [$from, $to])
            ->orderBy('start_time', 'asc')
            ->get()
            ->groupBy(fn ($session) => Carbon::parse($session->session_date)->toDateString());
    }

    public function confirmSession(int $sessionId): void
    {
        $trainerId = Auth::id();
        $query = PtSession::where('id', $sessionId);
        if ($trainerId) {
            $query->where('trainer_id', $trainerId);
        }

        $session = $query->firstOrFail();

        if ($session->status === PtSessionStatus::Pending) {
            app(PtSessionService::class)->confirm($session, Auth::user());

            unset($this->sessions, $this->tasksList, $this->monthSessions, $this->taskStatusCounts);

            session()->flash('success', 'Sesi berhasil diterima dan status diubah menjadi terkonfirmasi.');
            $this->dispatch('toast', type: 'success', message: 'Sesi berhasil diterima dan status diubah menjadi terkonfirmasi.');
        }
    }

    public function rejectSession(int $sessionId): void
    {
        $trainerId = Auth::id();
        $query = PtSession::where('id', $sessionId);
        if ($trainerId) {
            $query->where('trainer_id', $trainerId);
        }

        $session = $query->firstOrFail();

        if ($session->status === PtSessionStatus::Pending) {
            app(PtSessionService::class)->cancel(
                $session,
                'Sesi ditolak oleh pelatih',
                Auth::user(),
                enforceDeadline: false
            );

            unset($this->sessions, $this->tasksList, $this->monthSessions, $this->taskStatusCounts);

            session()->flash('success', 'Sesi ditolak dan status diubah menjadi dibatalkan.');
            $this->dispatch('toast', type: 'success', message: 'Sesi ditolak dan status diubah menjadi dibatalkan.');
        }
    }

    public function render()
    {
        $isMobile = request()->is('m/*') || request()->routeIs('mobile.*');
        $layout = $isMobile ? 'layouts.mobile-trainer' : 'layouts.trainer';

        return view('trainer.sessions.index')->layout($layout, [
            'title' => 'Jadwal Sesi Personal Trainer - FitCore PT Portal',
            'active' => 'sessions',
            'activeTab' => 'sessions',
            'wide' => true,
        ]);
    }
}
