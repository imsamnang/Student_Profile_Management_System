<?php

namespace App\Http\Controllers\Admin;

use App\Models\StudentRoomAssignment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class StudentRoomAssignmentController extends BaseCrudController
{
    protected string $model = StudentRoomAssignment::class;

    protected string $route = 'admin.student-room-assignments';

    protected string $view = 'admin.modules.student-room-assignments';

    protected string $resourceLabelKey = 'admin.modules.student_room_assignments';

    protected function dataTableQuery(): Builder
    {
        return StudentRoomAssignment::query()->with(['student', 'room.building']);
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'check_in_date' => ['nullable', 'date'],
            'check_out_date' => ['nullable', 'date'],
            'status' => ['required', 'in:active,checked_out,cancelled'],
            'note' => ['nullable', 'string'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'student_id', 'label' => __('admin.modules.students'), 'type' => 'select', 'required' => true,
                'ajax' => route('admin.lookup.students'), 'col' => 'col-md-4'],
            ['name' => 'room_id', 'label' => __('admin.modules.rooms'), 'type' => 'select', 'required' => true,
                'ajax' => route('admin.lookup.rooms'), 'col' => 'col-md-4'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'checked_out' => 'Checked Out', 'cancelled' => 'Cancelled'], 'col' => 'col-md-4'],
            ['name' => 'check_in_date', 'label' => 'Check-in Date', 'type' => 'date', 'col' => 'col-md-3'],
            ['name' => 'check_out_date', 'label' => 'Check-out Date', 'type' => 'date', 'col' => 'col-md-3'],
            ['name' => 'note', 'label' => __('admin.common.note'), 'type' => 'textarea', 'col' => 'col-12'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'student.khmer_name', 'title' => 'Student', 'name' => 'student.khmer_name'],
            ['data' => 'room.room_no', 'title' => 'Room', 'name' => 'room.room_no'],
            ['data' => 'check_in_date', 'title' => 'Check-in'],
            ['data' => 'check_out_date', 'title' => 'Check-out'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
