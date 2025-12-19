<?php

namespace App\Exports;

use App\Models\Participant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;


class ParticipantsExport implements FromCollection
{
    protected string $eventId;

    public function __construct(string $eventId)
    {
        $this->eventId = $eventId;
    }

    public function collection()
    {
        return Participant::where('event_id', $this->eventId)
            ->select('name', 'email', 'phone', 'registered_at')
            ->get();
    }

    public function headings(): array
    {
        return ['Name', 'Email', 'Phone', 'Registered At'];
    }
}
