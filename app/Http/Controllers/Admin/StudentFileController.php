<?php

namespace App\Http\Controllers\Admin;

use App\Models\StudentFile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentFileController extends BaseCrudController
{
    protected string $model = StudentFile::class;

    protected string $route = 'admin.student-files';

    protected string $view = 'admin.modules.student-files';

    protected string $resourceLabelKey = 'admin.modules.student_files';

    protected array $uploadFields = ['file_path' => 'public'];

    protected function dataTableQuery(): Builder
    {
        return StudentFile::query()->with('student');
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'file_type' => ['required', 'string', 'max:255'],
            'file_path' => [$record ? 'nullable' : 'required', 'file', 'max:10240'],
            'is_primary' => ['nullable', 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'student_id', 'label' => __('admin.modules.students'), 'type' => 'select', 'required' => true,
                'ajax' => route('admin.lookup.students'), 'col' => 'col-md-4'],
            ['name' => 'file_type', 'label' => 'File Type', 'type' => 'select', 'required' => true,
                'options' => [
                    'photo' => 'Photo',
                    'id_card' => 'ID Card',
                    'birth_cert' => 'Birth Certificate',
                    'transcript' => 'Transcript',
                    'recommendation' => 'Recommendation',
                    'other' => 'Other',
                ], 'col' => 'col-md-4'],
            ['name' => 'is_primary', 'label' => 'Primary', 'type' => 'checkbox', 'col' => 'col-md-4'],
            ['name' => 'file_path', 'label' => 'File', 'type' => 'file', 'col' => 'col-md-12'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'student.khmer_name', 'title' => 'Student', 'name' => 'student.khmer_name'],
            ['data' => 'file_type', 'title' => 'Type'],
            ['data' => 'original_name', 'title' => 'File'],
            ['data' => 'is_primary', 'title' => 'Primary'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function beforeStore(array $data, Request $request): array
    {
        if ($request->hasFile('file_path')) {
            $f = $request->file('file_path');
            $data['original_name'] = $f->getClientOriginalName();
            $data['mime_type'] = $f->getMimeType();
            $data['size'] = $f->getSize();
        }
        $data['uploaded_by'] = Auth::id();

        return $data;
    }
}
