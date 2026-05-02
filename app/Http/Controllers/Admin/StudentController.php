<?php

namespace App\Http\Controllers\Admin;

use App\Models\Gender;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StudentController extends BaseCrudController
{
    protected string $model = Student::class;

    protected string $route = 'admin.students';

    protected string $view = 'admin.modules.students';

    protected string $resourceLabelKey = 'admin.modules.students';

    protected bool $branchScoped = true;

    protected array $uploadFields = ['photo_path' => 'public'];

    protected function dataTableQuery(): Builder
    {
        return Student::query()->with(['gender'])->forCurrentBranch();
    }

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'student_code' => ['required', 'string', 'max:50', Rule::unique('students', 'student_code')->ignore($id)->whereNull('deleted_at')],
            'khmer_name' => ['required', 'string', 'max:255'],
            'latin_name' => ['nullable', 'string', 'max:255'],
            'gender_id' => ['nullable', 'integer', 'exists:genders,id'],
            'date_of_birth' => ['nullable', 'date'],
            'birth_place_id' => ['nullable', 'integer', 'exists:addresses,id'],
            'current_address_id' => ['nullable', 'integer', 'exists:addresses,id'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'photo_path' => ['nullable', 'image', 'max:4096'],
            'status' => ['required', 'in:active,inactive,graduated,transferred'],
            'note' => ['nullable', 'string'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'student_code', 'label' => 'Student Code', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'khmer_name',   'label' => 'Khmer Name', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'latin_name',   'label' => 'Latin Name', 'col' => 'col-md-3'],
            ['name' => 'gender_id',    'label' => __('admin.modules.genders'), 'type' => 'select',
                'options' => Gender::query()->pluck('name_en', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'date_of_birth', 'label' => 'Date of Birth', 'type' => 'date', 'col' => 'col-md-3'],
            ['name' => 'phone',         'label' => __('admin.common.phone'), 'col' => 'col-md-3'],
            ['name' => 'email',         'label' => __('admin.common.email'), 'type' => 'email', 'col' => 'col-md-3'],
            ['name' => 'birth_place_id', 'label' => 'Birth Place', 'type' => 'select',
                'ajax' => route('admin.lookup.addresses'), 'col' => 'col-md-3'],
            ['name' => 'current_address_id', 'label' => 'Current Address', 'type' => 'select',
                'ajax' => route('admin.lookup.addresses'), 'col' => 'col-md-3'],
            ['name' => 'status',        'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'inactive' => 'Inactive', 'graduated' => 'Graduated', 'transferred' => 'Transferred'],
                'col' => 'col-md-3'],
            ['name' => 'photo_path', 'label' => 'Photo', 'type' => 'file', 'accept' => 'image/*', 'col' => 'col-md-6'],
            ['name' => 'note', 'label' => __('admin.common.note'), 'type' => 'textarea', 'col' => 'col-12', 'rows' => 2],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'student_code', 'title' => 'Code'],
            ['data' => 'khmer_name', 'title' => 'Khmer Name'],
            ['data' => 'latin_name', 'title' => 'Latin Name'],
            ['data' => 'gender.name_en', 'title' => 'Gender', 'name' => 'gender.name_en'],
            ['data' => 'date_of_birth', 'title' => 'DOB'],
            ['data' => 'phone', 'title' => 'Phone'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function beforeStore(array $data, Request $request): array
    {
        $data['created_by'] = Auth::id();

        return $data;
    }

    protected function beforeUpdate(array $data, Model $record, Request $request): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
