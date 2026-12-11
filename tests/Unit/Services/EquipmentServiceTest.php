<?php

namespace Tests\Unit\Services;

use App\Enums\EquipmentStatus;
use App\Models\Category;
use App\Models\Equipment;
use App\Services\EquipmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EquipmentServiceTest extends TestCase
{
    use RefreshDatabase;

    protected EquipmentService $equipmentService;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->equipmentService = new EquipmentService();
        
        $this->category = Category::create([
            'name' => 'Câmeras',
            'slug' => 'cameras',
            'active' => true,
        ]);

        Storage::fake('public');
    }

    public function test_can_create_equipment(): void
    {
        $data = [
            'category_id' => $this->category->id,
            'name' => 'Canon EOS R5',
            'brand' => 'Canon',
            'model' => 'EOS R5',
            'status' => 'available',
            'quantity' => 1,
        ];

        $equipment = $this->equipmentService->create($data);

        $this->assertInstanceOf(Equipment::class, $equipment);
        $this->assertEquals('Canon EOS R5', $equipment->name);
        $this->assertEquals(EquipmentStatus::Available, $equipment->status);
        $this->assertDatabaseHas('equipments', ['name' => 'Canon EOS R5']);
    }

    public function test_can_create_equipment_with_photo(): void
    {
        $photo = UploadedFile::fake()->image('camera.jpg');

        $data = [
            'category_id' => $this->category->id,
            'name' => 'Canon EOS R5',
            'status' => 'available',
            'quantity' => 1,
            'photo' => $photo,
        ];

        $equipment = $this->equipmentService->create($data);

        $this->assertNotNull($equipment->photo);
        Storage::disk('public')->assertExists($equipment->photo);
    }

    public function test_can_update_equipment(): void
    {
        $equipment = Equipment::factory()->create([
            'category_id' => $this->category->id,
            'name' => 'Old Name',
        ]);

        $updatedEquipment = $this->equipmentService->update($equipment, [
            'name' => 'New Name',
        ]);

        $this->assertEquals('New Name', $updatedEquipment->name);
    }

    public function test_update_equipment_replaces_photo(): void
    {
        $oldPhoto = UploadedFile::fake()->image('old.jpg');
        $newPhoto = UploadedFile::fake()->image('new.jpg');

        $equipment = Equipment::factory()->create([
            'category_id' => $this->category->id,
        ]);
        
        $equipment = $this->equipmentService->update($equipment, ['photo' => $oldPhoto]);
        $oldPhotoPath = $equipment->photo;
        
        $equipment = $this->equipmentService->update($equipment, ['photo' => $newPhoto]);

        Storage::disk('public')->assertMissing($oldPhotoPath);
        Storage::disk('public')->assertExists($equipment->photo);
    }

    public function test_can_delete_equipment(): void
    {
        $equipment = Equipment::factory()->create([
            'category_id' => $this->category->id,
        ]);

        $result = $this->equipmentService->delete($equipment);

        $this->assertTrue($result);
        $this->assertSoftDeleted('equipments', ['id' => $equipment->id]);
    }

    public function test_delete_removes_photo(): void
    {
        $photo = UploadedFile::fake()->image('camera.jpg');
        
        $equipment = Equipment::factory()->create([
            'category_id' => $this->category->id,
        ]);
        
        $equipment = $this->equipmentService->update($equipment, ['photo' => $photo]);
        $photoPath = $equipment->photo;

        $this->equipmentService->delete($equipment);

        Storage::disk('public')->assertMissing($photoPath);
    }

    public function test_can_update_status(): void
    {
        $equipment = Equipment::factory()->create([
            'category_id' => $this->category->id,
            'status' => 'available',
        ]);

        $updatedEquipment = $this->equipmentService->updateStatus($equipment, 'maintenance');

        $this->assertEquals(EquipmentStatus::Maintenance, $updatedEquipment->status);
    }

    public function test_can_restore_equipment(): void
    {
        $equipment = Equipment::factory()->create([
            'category_id' => $this->category->id,
        ]);
        $equipment->delete();

        $result = $this->equipmentService->restore($equipment);

        $this->assertTrue($result);
        $this->assertDatabaseHas('equipments', [
            'id' => $equipment->id,
            'deleted_at' => null,
        ]);
    }
}
