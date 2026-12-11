<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Kit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentModelTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->category = Category::create([
            'name' => 'Câmeras',
            'slug' => 'cameras',
            'active' => true,
        ]);
    }

    public function test_equipment_belongs_to_category(): void
    {
        $equipment = Equipment::factory()->create(['category_id' => $this->category->id]);

        $this->assertInstanceOf(Category::class, $equipment->category);
        $this->assertEquals('Câmeras', $equipment->category->name);
    }

    public function test_equipment_can_belong_to_many_kits(): void
    {
        $equipment = Equipment::factory()->create(['category_id' => $this->category->id]);
        
        $kit1 = Kit::create(['name' => 'Kit 1', 'status' => 'available']);
        $kit2 = Kit::create(['name' => 'Kit 2', 'status' => 'available']);
        
        $equipment->kits()->attach([$kit1->id, $kit2->id]);

        $this->assertCount(2, $equipment->kits);
    }

    public function test_scope_available_filters_available_equipment(): void
    {
        Equipment::factory()->create(['category_id' => $this->category->id, 'status' => 'available']);
        Equipment::factory()->create(['category_id' => $this->category->id, 'status' => 'available']);
        Equipment::factory()->create(['category_id' => $this->category->id, 'status' => 'maintenance']);

        $availableCount = Equipment::available()->count();

        $this->assertEquals(2, $availableCount);
    }

    public function test_scope_by_category_filters_by_category(): void
    {
        $otherCategory = Category::create(['name' => 'Iluminação', 'slug' => 'iluminacao', 'active' => true]);
        
        Equipment::factory()->create(['category_id' => $this->category->id]);
        Equipment::factory()->create(['category_id' => $this->category->id]);
        Equipment::factory()->create(['category_id' => $otherCategory->id]);

        $count = Equipment::byCategory($this->category->id)->count();

        $this->assertEquals(2, $count);
    }

    public function test_scope_search_finds_by_name(): void
    {
        Equipment::factory()->create(['category_id' => $this->category->id, 'name' => 'Canon EOS R5']);
        Equipment::factory()->create(['category_id' => $this->category->id, 'name' => 'Sony A7III']);

        $results = Equipment::search('Canon EOS')->get();

        $this->assertTrue($results->contains('name', 'Canon EOS R5'));
    }

    public function test_is_available_returns_true_for_available_status(): void
    {
        $equipment = Equipment::factory()->create([
            'category_id' => $this->category->id,
            'status' => 'available',
        ]);

        $this->assertTrue($equipment->isAvailable());
    }

    public function test_is_in_maintenance_returns_true_for_maintenance_status(): void
    {
        $equipment = Equipment::factory()->create([
            'category_id' => $this->category->id,
            'status' => 'maintenance',
        ]);

        $this->assertTrue($equipment->isInMaintenance());
    }

    public function test_get_status_label_returns_correct_translation(): void
    {
        $equipment = Equipment::factory()->create([
            'category_id' => $this->category->id,
            'status' => 'available',
        ]);

        $this->assertEquals('Disponível', $equipment->status_label);
    }

    public function test_get_status_color_returns_correct_color(): void
    {
        $equipment = Equipment::factory()->create([
            'category_id' => $this->category->id,
            'status' => 'available',
        ]);

        $this->assertEquals('success', $equipment->status_color);

        $equipment->status = 'maintenance';
        $this->assertEquals('danger', $equipment->status_color);
    }
}
