<?php

namespace App\Http\Controllers\Admin;

use App\Models\StudentCard;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StudentCardController extends BaseCrudController
{
    protected string $model = StudentCard::class;

    protected string $route = 'admin.student-cards';

    protected string $view = 'admin.modules.student-cards';

    protected string $resourceLabelKey = 'admin.modules.student_cards';

    protected function dataTableQuery(): Builder
    {
        return StudentCard::query()->with(['student', 'template']);
    }

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'template_id' => ['nullable', 'integer', 'exists:print_templates,id'],
            'card_no' => ['required', 'string', 'max:50', Rule::unique('student_cards', 'card_no')->ignore($id)->whereNull('deleted_at')],
            'issue_date' => ['nullable', 'date'],
            'expire_date' => ['nullable', 'date'],
            'qr_code' => ['nullable', 'string'],
            'barcode' => ['nullable', 'string'],
            'status' => ['required', 'in:active,expired,lost,returned'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'student_id', 'label' => __('admin.modules.students'), 'type' => 'select', 'required' => true,
                'ajax' => route('admin.lookup.students'), 'col' => 'col-md-4'],
            ['name' => 'template_id', 'label' => __('admin.modules.print_templates'), 'type' => 'select',
                'ajax' => route('admin.lookup.print_templates'), 'col' => 'col-md-4'],
            ['name' => 'card_no', 'label' => 'Card No', 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'issue_date', 'label' => 'Issue Date', 'type' => 'date', 'col' => 'col-md-3'],
            ['name' => 'expire_date', 'label' => 'Expire Date', 'type' => 'date', 'col' => 'col-md-3'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'expired' => 'Expired', 'lost' => 'Lost', 'returned' => 'Returned'],
                'col' => 'col-md-3'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'card_no', 'title' => 'Card No'],
            ['data' => 'student.khmer_name', 'title' => 'Student', 'name' => 'student.khmer_name'],
            ['data' => 'issue_date', 'title' => 'Issue'],
            ['data' => 'expire_date', 'title' => 'Expire'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function beforeStore(array $data, Request $request): array
    {
        $data['created_by'] = Auth::id();

        return $data;
    }
}
