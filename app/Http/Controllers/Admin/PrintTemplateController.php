<?php

namespace App\Http\Controllers\Admin;

use App\Models\PrintTemplate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrintTemplateController extends BaseCrudController
{
    protected string $model = PrintTemplate::class;

    protected string $route = 'admin.print-templates';

    protected string $view = 'admin.modules.print-templates';

    protected string $resourceLabelKey = 'admin.modules.print_templates';

    protected bool $branchScoped = true;

    protected function dataTableQuery(): Builder
    {
        return PrintTemplate::query()->forCurrentBranch();
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'template_type' => ['required', 'in:card,certificate,diploma,invoice,report,other'],
            'paper_size' => ['nullable', 'string', 'max:50'],
            'orientation' => ['nullable', 'in:portrait,landscape'],
            'html_template' => ['nullable', 'string'],
            'css_template' => ['nullable', 'string'],
            'is_default' => ['nullable', 'boolean'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => __('admin.common.name'), 'required' => true, 'col' => 'col-md-4'],
            ['name' => 'template_type', 'label' => 'Type', 'type' => 'select', 'required' => true,
                'options' => [
                    'card' => 'Card', 'certificate' => 'Certificate', 'diploma' => 'Diploma',
                    'invoice' => 'Invoice', 'report' => 'Report', 'other' => 'Other',
                ], 'col' => 'col-md-3'],
            ['name' => 'paper_size', 'label' => 'Paper Size', 'col' => 'col-md-2'],
            ['name' => 'orientation', 'label' => 'Orientation', 'type' => 'select',
                'options' => ['portrait' => 'Portrait', 'landscape' => 'Landscape'], 'col' => 'col-md-2'],
            ['name' => 'is_default', 'label' => 'Default', 'type' => 'checkbox', 'col' => 'col-md-1'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'inactive' => 'Inactive'], 'col' => 'col-md-3'],
            ['name' => 'html_template', 'label' => 'HTML Template', 'type' => 'textarea', 'col' => 'col-12', 'rows' => 8],
            ['name' => 'css_template', 'label' => 'CSS Template', 'type' => 'textarea', 'col' => 'col-12', 'rows' => 5],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'name', 'title' => 'Name'],
            ['data' => 'template_type', 'title' => 'Type'],
            ['data' => 'paper_size', 'title' => 'Paper'],
            ['data' => 'is_default', 'title' => 'Default'],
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
