<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participant;
use App\Http\Requests\StoreParticipantRequest;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ParticipantsExport;

class ParticipantController extends Controller
{
    public function index(Event $event, Request $request)
    {
        $query = $event->participants();

        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->email) {
            $query->where('email', $request->email);
        }

        return response()->json(
            $query->latest()->get()
        );
    }

    public function store(StoreParticipantRequest $request, Event $event)
    {
        return response()->json(
            $event->participants()->create([
                ...$request->validated(),
                'registered_at' => now()
            ]),
            201
        );
    }

    public function update(Request $request, Event $event, Participant $participant)
    {
        // pastikan participant milik event ini
        if ($participant->event_id !== $event->id) {
            abort(404);
        }

        $data = $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email',
            'phone' => 'nullable|string',
        ]);

        $participant->update($data);

        return response()->json($participant);
    }

    public function destroy(Event $event, Participant $participant)
    {
        // pastikan participant milik event ini
        if ($participant->event_id !== $event->id) {
            abort(404);
        }

        $participant->delete();

        return response()->json([
            'message' => 'Participant berhasil dihapus'
        ]);
    }

    public function export(string $event)
    {
        $event = Event::withTrashed()->findOrFail($event);

        return Excel::download(
            new ParticipantsExport($event->id),
            'participants-' . $event->id . '.xlsx'
        );
    }
}
