<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

/**
 * Generic base controller for Yajra-powered CRUD modules.
 *
 * Subclasses provide:
 *   - $model        FQCN
 *   - $route        prefix (e.g. "admin.students")
 *   - $view         blade path prefix (e.g. "admin.modules.students")
 *   - $resourceLabelKey  translation key (e.g. "admin.modules.students")
 *   - rules() / fields() / dataTableColumns() / mapActions() helpers
 *
 * All flash messages go through PHPFlasher's sweet-alert factory.
 */
abstract class BaseCrudController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    protected string $route;

    protected string $view;

    protected string $resourceLabelKey;

    /** Should the listing be branch-scoped via `forCurrentBranch()`? */
    protected bool $branchScoped = false;

    /** Allow file uploads? Subclasses may override. */
    protected array $uploadFields = [];

    abstract protected function rules(?Model $record = null): array;

    /** Fields displayed in form (for context). */
    abstract protected function fields(): array;

    /**
     * Columns shown in DataTable: [['data' => 'id', 'title' => '#'], …]
     */
    abstract protected function dataTableColumns(): array;

    /**
     * Build the Yajra query.  Override to add eager-loading, joins, etc.
     */
    protected function dataTableQuery(): Builder
    {
        $query = $this->model::query();

        if ($this->branchScoped && method_exists($this->model, 'scopeForCurrentBranch')) {
            $query = $query->forCurrentBranch();
        }

        return $query;
    }

    public function index(): View
    {
        return view($this->resolveView('index'), [
            'columns' => $this->dataTableColumns(),
            'route' => $this->route,
            'resourceLabel' => __($this->resourceLabelKey),
        ]);
    }

    public function datatable(Request $request): JsonResponse
    {
        return DataTables::eloquent($this->dataTableQuery())
            ->addColumn('action', function ($row) {
                return view($this->resolveView('_actions'), [
                    'row' => $row,
                    'route' => $this->route,
                ])->render();
            })
            ->editColumn('created_at', fn ($row) => optional($row->created_at)->format('Y-m-d H:i'))
            ->editColumn('updated_at', fn ($row) => optional($row->updated_at)->format('Y-m-d H:i'))
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create(): View
    {
        return view($this->resolveView('create'), [
            'route' => $this->route,
            'resourceLabel' => __($this->resourceLabelKey),
            'fields' => $this->fields(),
            'mode' => 'create',
        ]);
    }

    /**
     * Look up a per-module view (e.g. admin.modules.students.index) and fall
     * back to the shared default (admin.modules._shared.index) when missing.
     */
    protected function resolveView(string $suffix): string
    {
        $perModule = $this->view.'.'.$suffix;

        if (view()->exists($perModule)) {
            return $perModule;
        }

        return 'admin.modules._shared.'.$suffix;
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $data = $this->processUploads($request, $data);
        $data = $this->dropEmptyOptionalValues($data, $request);

        $record = $this->model::create($this->beforeStore($data, $request));

        $this->afterStore($record, $request);

        sweetalert()->success(__('admin.flash.created', ['resource' => __($this->resourceLabelKey)]));

        return redirect()->route($this->route.'.index');
    }

    public function edit(string $id): View
    {
        $record = $this->model::findOrFail($id);

        return view($this->resolveView('edit'), [
            'route' => $this->route,
            'resourceLabel' => __($this->resourceLabelKey),
            'fields' => $this->fields(),
            'record' => $record,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $record = $this->model::findOrFail($id);
        $data = $request->validate($this->rules($record));
        $data = $this->processUploads($request, $data, $record);
        $data = $this->dropEmptyOptionalValues($data, $request);

        $record->update($this->beforeUpdate($data, $record, $request));
        $this->afterUpdate($record, $request);

        sweetalert()->success(__('admin.flash.updated', ['resource' => __($this->resourceLabelKey)]));

        return redirect()->route($this->route.'.index');
    }

    public function destroy(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $record = $this->model::findOrFail($id);
        $this->beforeDestroy($record, $request);
        $record->delete();

        $message = __('admin.flash.deleted', ['resource' => __($this->resourceLabelKey)]);

        if ($request->ajax() || $request->expectsJson()) {
            sweetalert()->success($message);

            return response()->json([
                'ok' => true,
                'message' => $message,
                'envelopes' => app('flasher')->render('json'),
            ]);
        }

        sweetalert()->success($message);

        return redirect()->route($this->route.'.index');
    }

    /**
     * Process uploads listed in $this->uploadFields.
     *
     * @param  array<string,mixed>  $data
     */
    protected function processUploads(Request $request, array $data, ?Model $record = null): array
    {
        foreach ($this->uploadFields as $field => $disk) {
            if ($request->hasFile($field)) {
                $path = $request->file($field)->store($this->uploadFolderForField($field), $disk ?: 'public');
                $data[$field] = $path;
            } else {
                unset($data[$field]);
            }
        }

        return $data;
    }

    protected function uploadFolderForField(string $field): string
    {
        return Str::of($this->view)->after('admin.modules.')->replace('-', '_')->toString().'/'.$field;
    }

    /**
     * Strip null/empty values for fields whose validation rules do not require them,
     * so the database column default applies instead of an explicit NULL insert
     * (which fails on NOT NULL columns like genders.sort_order).
     */
    protected function dropEmptyOptionalValues(array $data, Request $request): array
    {
        $rules = $this->rules();

        foreach ($data as $key => $value) {
            if ($value !== null && $value !== '') {
                continue;
            }

            $fieldRules = $rules[$key] ?? [];
            if (is_string($fieldRules)) {
                $fieldRules = explode('|', $fieldRules);
            }

            $isRequired = collect($fieldRules)->contains(fn ($rule) => is_string($rule) && (
                $rule === 'required' || str_starts_with($rule, 'required_')
            ));

            if (! $isRequired) {
                unset($data[$key]);
            }
        }

        return $data;
    }

    protected function beforeStore(array $data, Request $request): array
    {
        return $data;
    }

    protected function afterStore(Model $record, Request $request): void {}

    protected function beforeUpdate(array $data, Model $record, Request $request): array
    {
        return $data;
    }

    protected function afterUpdate(Model $record, Request $request): void {}

    protected function beforeDestroy(Model $record, Request $request): void {}
}
