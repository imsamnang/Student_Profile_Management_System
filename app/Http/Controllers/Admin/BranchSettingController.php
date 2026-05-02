<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\BranchSetting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class BranchSettingController extends BaseCrudController
{
    protected string $model = BranchSetting::class;

    protected string $route = 'admin.branch-settings';

    protected string $view = 'admin.modules.branch-settings';

    protected string $resourceLabelKey = 'admin.modules.branch_settings';

    protected array $uploadFields = [
        'school_logo_path' => 'public',
        'school_stamp_path' => 'public',
        'school_signature_path' => 'public',
    ];

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'branch_id' => ['required', 'integer', 'exists:branches,id', Rule::unique('branch_settings', 'branch_id')->ignore($id)],
            'school_name_kh' => ['nullable', 'string', 'max:255'],
            'school_name_en' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'ministry_registration_no' => ['nullable', 'string', 'max:255'],
            'facebook_page' => ['nullable', 'string', 'max:255'],
            'school_logo_path' => ['nullable', 'image', 'max:2048'],
            'school_stamp_path' => ['nullable', 'image', 'max:2048'],
            'school_signature_path' => ['nullable', 'image', 'max:2048'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'branch_id', 'label' => __('admin.modules.branches'), 'type' => 'select', 'required' => true,
                'options' => Branch::query()->orderBy('name_en')->pluck('name_en', 'id')->toArray()],
            ['name' => 'school_name_kh', 'label' => 'School Name (KH)'],
            ['name' => 'school_name_en', 'label' => 'School Name (EN)'],
            ['name' => 'phone',          'label' => __('admin.common.phone')],
            ['name' => 'email',          'label' => __('admin.common.email'), 'type' => 'email'],
            ['name' => 'website',        'label' => 'Website'],
            ['name' => 'ministry_registration_no', 'label' => 'Ministry Reg. No', 'col' => 'col-md-6'],
            ['name' => 'facebook_page',  'label' => 'Facebook Page', 'col' => 'col-md-6'],
            ['name' => 'address',        'label' => __('admin.common.address'), 'type' => 'textarea', 'col' => 'col-12', 'rows' => 2],
            ['name' => 'school_logo_path',      'label' => 'Logo',      'type' => 'file', 'accept' => 'image/*', 'col' => 'col-md-4'],
            ['name' => 'school_stamp_path',     'label' => 'Stamp',     'type' => 'file', 'accept' => 'image/*', 'col' => 'col-md-4'],
            ['name' => 'school_signature_path', 'label' => 'Signature', 'type' => 'file', 'accept' => 'image/*', 'col' => 'col-md-4'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id',                       'title' => '#'],
            ['data' => 'branch_id',                'title' => 'Branch'],
            ['data' => 'school_name_en',           'title' => 'School (EN)'],
            ['data' => 'school_name_kh',           'title' => 'School (KH)'],
            ['data' => 'phone',                    'title' => 'Phone'],
            ['data' => 'email',                    'title' => 'Email'],
            ['data' => 'created_at',               'title' => 'Created'],
            ['data' => 'action',                   'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
