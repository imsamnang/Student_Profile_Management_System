<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Address;
use App\Models\Branch;
use App\Models\Building;
use App\Models\Commune;
use App\Models\Course;
use App\Models\District;
use App\Models\FeeType;
use App\Models\Gender;
use App\Models\Guardian;
use App\Models\Level;
use App\Models\PrintTemplate;
use App\Models\Province;
use App\Models\Role;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Models\Shift;
use App\Models\Staff;
use App\Models\Student;
use App\Models\StudentInvoice;
use App\Models\User;
use App\Models\Village;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * JSON endpoints used by Tom Select ajax loads.
 *
 * Each method returns an array shaped like { results: [{id, text}, …] }.
 * They are NOT branch-scoped at the lookup level on purpose so that admin
 * forms can select records across branches when needed.
 */
class LookupController extends Controller
{
    public function provinces(Request $request): JsonResponse
    {
        return $this->respond(
            Province::query(),
            $request,
            ['name_kh', 'name_en', 'code'],
            fn ($r) => "{$r->name_en} ({$r->name_kh})",
        );
    }

    public function districts(Request $request): JsonResponse
    {
        return $this->respond(
            District::query()->when($request->province_id, fn ($q, $id) => $q->where('province_id', $id)),
            $request,
            ['name_kh', 'name_en', 'code'],
            fn ($r) => "{$r->name_en} ({$r->name_kh})",
        );
    }

    public function communes(Request $request): JsonResponse
    {
        return $this->respond(
            Commune::query()
                ->when($request->district_id, fn ($q, $id) => $q->where('district_id', $id))
                ->when($request->province_id, fn ($q, $id) => $q->where('province_id', $id)),
            $request,
            ['name_kh', 'name_en', 'code'],
            fn ($r) => "{$r->name_en} ({$r->name_kh})",
        );
    }

    public function villages(Request $request): JsonResponse
    {
        return $this->respond(
            Village::query()->when($request->commune_id, fn ($q, $id) => $q->where('commune_id', $id)),
            $request,
            ['name_kh', 'name_en', 'code'],
            fn ($r) => "{$r->name_en} ({$r->name_kh})",
        );
    }

    public function students(Request $request): JsonResponse
    {
        return $this->respond(
            Student::query(),
            $request,
            ['student_code', 'khmer_name', 'latin_name', 'phone'],
            fn ($r) => "[{$r->student_code}] {$r->khmer_name}".($r->latin_name ? " — {$r->latin_name}" : ''),
        );
    }

    public function staff(Request $request): JsonResponse
    {
        return $this->respond(
            Staff::query(),
            $request,
            ['staff_code', 'name_kh', 'name_en', 'phone'],
            fn ($r) => "[{$r->staff_code}] {$r->name_kh}".($r->name_en ? " — {$r->name_en}" : ''),
        );
    }

    public function users(Request $request): JsonResponse
    {
        return $this->respond(User::query(), $request, ['name', 'email', 'phone'], fn ($r) => "{$r->name}".($r->email ? " ({$r->email})" : ''));
    }

    public function roles(Request $request): JsonResponse
    {
        return $this->respond(Role::query(), $request, ['name', 'display_name'], fn ($r) => $r->display_name ?? $r->name);
    }

    public function courses(Request $request): JsonResponse
    {
        return $this->respond(Course::query(), $request, ['name'], fn ($r) => $r->name);
    }

    public function levels(Request $request): JsonResponse
    {
        return $this->respond(
            Level::query()->when($request->course_id, fn ($q, $id) => $q->where('course_id', $id)),
            $request,
            ['name'],
            fn ($r) => $r->name,
        );
    }

    public function shifts(Request $request): JsonResponse
    {
        return $this->respond(Shift::query(), $request, ['name'], fn ($r) => $r->name);
    }

    public function rooms(Request $request): JsonResponse
    {
        return $this->respond(
            Room::query()->when($request->building_id, fn ($q, $id) => $q->where('building_id', $id)),
            $request,
            ['room_no'],
            fn ($r) => $r->room_no,
        );
    }

    public function buildings(Request $request): JsonResponse
    {
        return $this->respond(Building::query(), $request, ['name'], fn ($r) => $r->name);
    }

    public function classes(Request $request): JsonResponse
    {
        return $this->respond(SchoolClass::query(), $request, ['class_code'], fn ($r) => $r->class_code);
    }

    public function academicYears(Request $request): JsonResponse
    {
        return $this->respond(AcademicYear::query(), $request, ['name'], fn ($r) => $r->name);
    }

    public function genders(Request $request): JsonResponse
    {
        return $this->respond(Gender::query(), $request, ['name_kh', 'name_en'], fn ($r) => "{$r->name_en} ({$r->name_kh})");
    }

    public function addresses(Request $request): JsonResponse
    {
        return $this->respond(Address::query(), $request, ['street', 'house_no', 'full_address'], fn ($r) => $r->display ?? "Address #{$r->id}");
    }

    public function guardians(Request $request): JsonResponse
    {
        return $this->respond(Guardian::query(), $request, ['name_kh', 'name_en', 'phone'], fn ($r) => "{$r->name_kh}".($r->phone ? " — {$r->phone}" : ''));
    }

    public function feeTypes(Request $request): JsonResponse
    {
        return $this->respond(FeeType::query(), $request, ['name'], fn ($r) => "{$r->name} (".number_format((float) $r->amount, 2).')');
    }

    public function printTemplates(Request $request): JsonResponse
    {
        return $this->respond(PrintTemplate::query(), $request, ['name'], fn ($r) => "{$r->name} [{$r->template_type}]");
    }

    public function invoices(Request $request): JsonResponse
    {
        return $this->respond(StudentInvoice::query(), $request, ['invoice_no'], fn ($r) => $r->invoice_no);
    }

    public function branches(Request $request): JsonResponse
    {
        return $this->respond(Branch::query(), $request, ['code', 'name_kh', 'name_en'], fn ($r) => "[{$r->code}] {$r->name_en}");
    }

    /**
     * Generic search + paginate helper for Tom Select.
     */
    protected function respond(Builder $query, Request $request, array $searchFields, callable $textFn): JsonResponse
    {
        $q = trim((string) $request->get('q', ''));
        if ($q !== '') {
            $query->where(function (Builder $sub) use ($searchFields, $q) {
                foreach ($searchFields as $field) {
                    $sub->orWhere($field, 'like', "%{$q}%");
                }
            });
        }

        $records = $query->limit((int) $request->get('limit', 50))->get();

        return response()->json([
            'results' => $records->map(fn ($r) => [
                'id' => $r->getKey(),
                'text' => $textFn($r),
            ])->values(),
        ]);
    }
}
