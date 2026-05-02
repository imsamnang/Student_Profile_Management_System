<?php

namespace App\Http\Controllers\Admin;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RoomController extends BaseCrudController
{
    protected string $model = Room::class;

    protected string $route = 'admin.rooms';

    protected string $view = 'admin.modules.rooms';

    protected string $resourceLabelKey = 'admin.modules.rooms';

    protected function dataTableQuery(): Builder
    {
        return Room::query()->with('building');
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'building_id' => ['required', 'integer', 'exists:buildings,id'],
            'room_no' => ['required', 'string', 'max:50'],
            'room_type' => ['nullable', 'string', 'max:50'],
            'capacity' => ['nullable', 'integer'],
            'monthly_price' => ['nullable', 'numeric'],
            'status' => ['required', 'in:active,inactive,reserved,occupied'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'building_id', 'label' => __('admin.modules.buildings'), 'type' => 'select', 'required' => true,
                'options' => Building::query()->pluck('name', 'id')->toArray(), 'col' => 'col-md-3'],
            ['name' => 'room_no',     'label' => 'Room #', 'required' => true, 'col' => 'col-md-3'],
            ['name' => 'room_type',   'label' => 'Type', 'col' => 'col-md-3'],
            ['name' => 'capacity',    'label' => 'Capacity', 'type' => 'number', 'col' => 'col-md-3'],
            ['name' => 'monthly_price', 'label' => 'Monthly Price', 'type' => 'number', 'step' => '0.01', 'col' => 'col-md-3'],
            ['name' => 'status',      'label' => __('admin.common.status'), 'type' => 'select', 'required' => true,
                'options' => ['active' => 'Active', 'inactive' => 'Inactive', 'reserved' => 'Reserved', 'occupied' => 'Occupied'], 'col' => 'col-md-3'],
        ];
    }

    protected function dataTableColumns(): array
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'building.name', 'title' => 'Building', 'name' => 'building.name'],
            ['data' => 'room_no', 'title' => 'Room #'],
            ['data' => 'room_type', 'title' => 'Type'],
            ['data' => 'capacity', 'title' => 'Capacity'],
            ['data' => 'monthly_price', 'title' => 'Monthly'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'action', 'title' => 'Actions', 'orderable' => false, 'searchable' => false],
        ];
    }
}
