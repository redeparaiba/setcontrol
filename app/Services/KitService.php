<?php

namespace App\Services;

use App\Models\Kit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KitService
{
    public function create(array $data): Kit
    {
        return DB::transaction(function () use ($data) {
            if (isset($data['photo']) && $data['photo']) {
                $data['photo'] = $this->storePhoto($data['photo']);
            }

            $items = $data['items'] ?? [];
            unset($data['items']);

            $kit = Kit::create($data);

            if (!empty($items)) {
                $this->syncItems($kit, $items);
            }

            return $kit->load('equipments');
        });
    }

    public function update(Kit $kit, array $data): Kit
    {
        return DB::transaction(function () use ($kit, $data) {
            if (isset($data['photo']) && $data['photo']) {
                if ($kit->photo) {
                    Storage::disk('public')->delete($kit->photo);
                }
                $data['photo'] = $this->storePhoto($data['photo']);
            }

            $items = $data['items'] ?? null;
            unset($data['items']);

            $kit->update($data);

            if ($items !== null) {
                $this->syncItems($kit, $items);
            }

            return $kit->fresh()->load('equipments');
        });
    }

    public function delete(Kit $kit): bool
    {
        return DB::transaction(function () use ($kit) {
            if ($kit->photo) {
                Storage::disk('public')->delete($kit->photo);
            }
            $kit->items()->delete();
            return $kit->delete();
        });
    }

    public function syncItems(Kit $kit, array $items): void
    {
        $syncData = [];
        foreach ($items as $item) {
            $syncData[$item['equipment_id']] = [
                'quantity' => $item['quantity'] ?? 1,
                'is_optional' => $item['is_optional'] ?? false,
                'options' => isset($item['options']) ? json_encode($item['options']) : null,
                'notes' => $item['notes'] ?? null,
            ];
        }
        $kit->equipments()->sync($syncData);
    }

    public function updateStatus(Kit $kit, string $status): Kit
    {
        $kit->update(['status' => $status]);
        return $kit->fresh();
    }

    protected function storePhoto($photo): string
    {
        return $photo->store('kits', 'public');
    }
}
