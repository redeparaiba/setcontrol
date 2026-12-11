<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\IssueReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IssueReportControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected Category $category;

    protected Equipment $equipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();

        $this->category = Category::create([
            'name' => 'Cameras',
            'slug' => 'cameras',
            'active' => true,
        ]);

        $this->equipment = Equipment::factory()->create([
            'category_id' => $this->category->id,
        ]);
    }

    public function test_admin_can_view_issue_reports_index(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.issue-reports.index'));

        $response->assertOk();
        $response->assertViewHas('reports');
    }

    public function test_admin_can_view_issue_report_show(): void
    {
        $reporter = User::factory()->create();

        $report = IssueReport::create([
            'user_id' => $reporter->id,
            'reportable_type' => Equipment::class,
            'reportable_id' => $this->equipment->id,
            'title' => 'Falha de teste',
            'description' => 'Descricao detalhada do problema para o teste automatizado.',
            'severity' => 'medium',
            'status' => 'open',
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.issue-reports.show', $report));

        $response->assertOk();
        $response->assertViewHas('issueReport');
    }
}
