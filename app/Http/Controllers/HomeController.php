<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\ClubEvent;
use App\Models\UkmProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $clubs = Club::query()
            ->select(['id', 'name', 'category', 'icon', 'schedule', 'contact', 'short_description', 'description'])
            ->orderBy('name')
            ->get()
            ->map(fn (Club $club) => [
                'id' => $club->id,
                'name' => $club->name,
                'category' => $club->category,
                'icon' => $club->icon,
                'schedule' => $club->schedule,
                'contact' => $club->contact,
                'short' => $club->short_description,
                'description' => $club->description,
            ])
            ->values();

        $events = ClubEvent::query()
            ->join('clubs', 'clubs.id', '=', 'club_events.club_id')
            ->select([
                'club_events.id',
                'club_events.title',
                'club_events.status',
                'club_events.day',
                'club_events.month',
                'club_events.time',
                'club_events.location',
                'clubs.name as club',
            ])
            ->orderByRaw("CASE club_events.status WHEN 'Berlangsung' THEN 1 WHEN 'Akan Datang' THEN 2 WHEN 'Selesai' THEN 3 ELSE 4 END")
            ->orderBy('club_events.event_date')
            ->orderBy('club_events.id')
            ->get();

        $ukmPrograms = UkmProgram::latest()->take(6)->get();

        return view('home', [
            'clubs' => $clubs,
            'events' => $events,
            'ukmPrograms' => $ukmPrograms,
        ]);
    }
}
