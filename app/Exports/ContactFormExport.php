<?php

namespace App\Exports;

use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ContactFormExport implements FromCollection, WithHeadings
{
    protected $records;

    public function __construct($records)
    {
        $this->records = $records;
    }

    public function collection()
    {
        return $this->records->map(function ($record) {
            return [
                'Name' => $record->student_name,
                'Email' => $record->email,
                'Phone' => $record->contact_number,
                'Course' => $record->course_interested == 'other' ? $record->other_course : optional($record->course)->title,
                'Message' => $record->message,
                'Status' => $record->status,
                'Created At' => $record->created_at,
            ];
        });
    }

    public function headings(): array
    {
        return ['Name', 'Email', 'Phone', 'Course', 'Message', 'Status', 'Created At'];
    }
}
