<?php

namespace App\Services;

use App\Models\Equipment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EquipmentService
{
    public function create(array $data): Equipment
    {
        return DB::transaction(function () use ($data) {
            if (isset($data['photo']) && $data['photo']) {
                $data['photo'] = $this->storePhoto($data['photo']);
            }

            return Equipment::create($data);
        });
    }

    public function update(Equipment $equipment, array $data): Equipment
    {
        return DB::transaction(function () use ($equipment, $data) {
            if (isset($data['photo']) && $data['photo']) {
                if ($equipment->photo) {
                    Storage::disk('public')->delete($equipment->photo);
                }
                $data['photo'] = $this->storePhoto($data['photo']);
            }

            $equipment->update($data);
            return $equipment->fresh();
        });
    }

    public function delete(Equipment $equipment): bool
    {
        return DB::transaction(function () use ($equipment) {
            if ($equipment->photo) {
                Storage::disk('public')->delete($equipment->photo);
            }
            return $equipment->delete();
        });
    }

    public function restore(Equipment $equipment): bool
    {
        return $equipment->restore();
    }

    public function forceDelete(Equipment $equipment): bool
    {
        return DB::transaction(function () use ($equipment) {
            if ($equipment->photo) {
                Storage::disk('public')->delete($equipment->photo);
            }
            return $equipment->forceDelete();
        });
    }

    public function updateStatus(Equipment $equipment, string $status): Equipment
    {
        $equipment->update(['status' => $status]);
        return $equipment->fresh();
    }

    protected function storePhoto($photo): string
    {
        return $photo->store('equipments', 'public');
    }
}
