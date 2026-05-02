<?php

namespace App\Http\Controllers\Admin;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PaymentController extends BaseCrudController
{
    protected string $model = Payment::class;

    protected string $route = 'admin.payments';

    protected string $view = 'admin.modules.payments';

    protected string $resourceLabelKey = 'admin.modules.payments';

    protected bool $branchScoped = true;

    protected function dataTableQuery(): Builder
    {
        return Payment::query()->with(['student', 'invoice'])->forCurrentBranch();
    }

    protected function rules(?Model $record = null): array
    {
        $id = $record?->getKey();

        return [
            'payment_no' => ['required', 'string', 'max:50', Rule::unique('payments', 'payment_no')->ignore($id)->whereNull('deleted_at')],
            'invoice_id' => ['nullable', 'integer', 'exists:student_invoices,id'],
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,bank,credit_card,mobile,other'],
            'note' => ['nullable', 'string'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'payment_no', 'label' => 'Payment No', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'student_id', 'label' => __('admin.modules.students'), 'type' => 'select', 'required' => true,
                'ajax' => route('admin.lookup.students'), 'col' => 'col-md-3'],
            ['name' => 'invoice_id', 'label' => __('admin.modules.student_invoices'), 'type' => 'select',
                'ajax' => route('admin.lookup.invoices'), 'col' => 'col-md-3'],
            ['name' => 'payment_date', 'label' => 'Date', 'type' => 'date', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'amount', 'label' => 'Amount', 'type' => 'number', 'step' => '0.01', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'payment_method', 'label' => 'Method', 'type' => 'select', 'required' => true,
                'options' => ['cash' => 'Cash', 'bank' => 'Bank', 'credit_card' => 'Credit Card', 'mobile' => 'Mobile', 'other' => 'Other'],
                'col' => 'col-md-3'],
            ['name' => 'note', 'label' => __('admin.common.note'), 'type' => 'textarea', 'col' => 'col-12'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'payment_no', 'title' => 'No'],
            ['data' => 'student.khmer_name', 'title' => 'Student', 'name' => 'student.khmer_name'],
            ['data' => 'invoice.invoice_no', 'title' => 'Invoice', 'name' => 'invoice.invoice_no'],
            ['data' => 'payment_date', 'title' => 'Date'],
            ['data' => 'amount', 'title' => 'Amount'],
            ['data' => 'payment_method', 'title' => 'Method'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function beforeStore(array $data, Request $request): array
    {
        $data['received_by'] = Auth::id();

        return $data;
    }
}
