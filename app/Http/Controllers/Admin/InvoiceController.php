<?php

namespace App\Http\Controllers\Admin;

use App\Models\StudentInvoice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class InvoiceController extends BaseCrudController
{
    protected string $model = StudentInvoice::class;

    protected string $route = 'admin.invoices';

    protected string $view = 'admin.modules.invoices';

    protected string $resourceLabelKey = 'admin.modules.student_invoices';

    protected bool $branchScoped = true;

    protected function dataTableQuery(): Builder
    {
        return StudentInvoice::query()->with('student')->forCurrentBranch();
    }

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'invoice_no' => ['required', 'string', 'max:50', Rule::unique('student_invoices', 'invoice_no')->ignore($id)->whereNull('deleted_at')],
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'balance' => ['nullable', 'numeric'],
            'status' => ['required', 'in:draft,sent,partial,paid,cancelled'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'invoice_no', 'label' => 'Invoice No', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'student_id', 'label' => __('admin.modules.students'), 'type' => 'select', 'required' => true,
                'ajax' => route('admin.lookup.students'), 'col' => 'col-md-3'],
            ['name' => 'invoice_date', 'label' => 'Invoice Date', 'type' => 'date', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'due_date', 'label' => 'Due Date', 'type' => 'date', 'col' => 'col-md-3'],
            ['name' => 'total_amount', 'label' => 'Total', 'type' => 'number', 'step' => '0.01', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'discount_amount', 'label' => 'Discount', 'type' => 'number', 'step' => '0.01', 'col' => 'col-md-3'],
            ['name' => 'paid_amount', 'label' => 'Paid', 'type' => 'number', 'step' => '0.01', 'col' => 'col-md-3'],
            ['name' => 'status', 'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['draft' => 'Draft', 'sent' => 'Sent', 'partial' => 'Partial', 'paid' => 'Paid', 'cancelled' => 'Cancelled'],
                'col' => 'col-md-3'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'invoice_no', 'title' => 'No'],
            ['data' => 'student.khmer_name', 'title' => 'Student', 'name' => 'student.khmer_name'],
            ['data' => 'invoice_date', 'title' => 'Date'],
            ['data' => 'total_amount', 'title' => 'Total'],
            ['data' => 'paid_amount', 'title' => 'Paid'],
            ['data' => 'balance', 'title' => 'Balance'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function beforeStore(array $data, Request $request): array
    {
        $data['created_by'] = Auth::id();
        $data['balance'] = ($data['total_amount'] ?? 0) - ($data['paid_amount'] ?? 0) - ($data['discount_amount'] ?? 0);

        return $data;
    }

    protected function beforeUpdate(array $data, Model $record, Request $request): array
    {
        $data['balance'] = ($data['total_amount'] ?? 0) - ($data['paid_amount'] ?? 0) - ($data['discount_amount'] ?? 0);
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
