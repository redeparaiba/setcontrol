<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\IssueReport;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationLinkTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $root;

    protected User $gestor;

    protected User $owner;

    protected User $regularUser;

    protected Reservation $reservation;

    protected IssueReport $issueReport;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->root = User::factory()->root()->create();
        $this->owner = User::factory()->create();
        $this->regularUser = User::factory()->create();
        $this->gestor = User::factory()->create([
            'role_id' => Role::where('slug', 'gestor')->value('id'),
        ]);

        $category = Category::create([
            'name' => 'Cameras',
            'slug' => 'cameras',
            'active' => true,
        ]);

        $equipment = Equipment::factory()->create([
            'category_id' => $category->id,
            'status' => 'available',
        ]);

        $this->reservation = Reservation::create([
            'user_id' => $this->owner->id,
            'reservable_type' => Reservation::RESERVABLE_EQUIPMENT,
            'reservable_id' => $equipment->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'purpose' => 'Gravação',
            'status' => 'pending',
        ]);

        $this->issueReport = IssueReport::create([
            'user_id' => $this->owner->id,
            'reportable_type' => Equipment::class,
            'reportable_id' => $equipment->id,
            'title' => 'Falha no equipamento',
            'description' => 'O equipamento não liga durante a reserva.',
            'severity' => 'medium',
            'status' => 'open',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('notifications.reservations.show', $this->reservation))
            ->assertRedirect(route('login'));

        $this->get(route('notifications.issue-reports.show', $this->issueReport))
            ->assertRedirect(route('login'));

        $this->get(route('notifications.issue-reports.index'))
            ->assertRedirect(route('login'));
    }

    public function test_open_routes_land_each_role_only_in_its_own_area(): void
    {
        $links = [
            [
                'open' => route('notifications.reservations.show', $this->reservation),
                'admin' => route('admin.reservations.show', $this->reservation),
                'admin_view' => 'admin.reservations.show',
                'gestor' => route('user.reservations.show', $this->reservation),
                'gestor_view' => 'user.reservations.show',
            ],
            [
                'open' => route('notifications.issue-reports.show', $this->issueReport),
                'admin' => route('admin.issue-reports.show', $this->issueReport),
                'admin_view' => 'admin.issue-reports.show',
                'gestor' => route('user.issue-reports.show', $this->issueReport),
                'gestor_view' => 'user.issue-reports.show',
            ],
            [
                'open' => route('notifications.issue-reports.index'),
                'admin' => route('admin.issue-reports.index'),
                'admin_view' => 'admin.issue-reports.index',
                'gestor' => route('user.issue-reports.index'),
                'gestor_view' => 'user.issue-reports.index',
            ],
        ];

        $roles = [
            [$this->root, 'admin', 'gestor'],
            [$this->admin, 'admin', 'gestor'],
            [$this->gestor, 'gestor', 'admin'],
        ];

        foreach ($roles as [$user, $own, $other]) {
            foreach ($links as $link) {
                $this->actingAs($user)
                    ->get($link['open'])
                    ->assertRedirect($link[$own]);

                $this->actingAs($user)
                    ->followingRedirects()
                    ->get($link['open'])
                    ->assertOk()
                    ->assertViewIs($link[$own.'_view']);

                $this->actingAs($user)
                    ->get($link[$other])
                    ->assertForbidden();
            }
        }
    }

    public function test_user_can_open_own_records_and_is_denied_for_others(): void
    {
        $this->actingAs($this->owner)
            ->get(route('notifications.reservations.show', $this->reservation))
            ->assertRedirect(route('user.reservations.show', $this->reservation));

        $this->actingAs($this->regularUser)
            ->get(route('notifications.reservations.show', $this->reservation))
            ->assertForbidden();

        $this->actingAs($this->owner)
            ->get(route('notifications.issue-reports.show', $this->issueReport))
            ->assertRedirect(route('user.issue-reports.show', $this->issueReport));

        $this->actingAs($this->regularUser)
            ->get(route('notifications.issue-reports.show', $this->issueReport))
            ->assertForbidden();

        $this->actingAs($this->regularUser)
            ->get(route('notifications.issue-reports.index'))
            ->assertForbidden();
    }

    public function test_staff_notification_emails_use_neutral_links(): void
    {
        $reservationHtml = view('emails.reservation-created', [
            'reservation' => $this->reservation,
            'user' => $this->owner,
        ])->render();

        $this->assertStringContainsString(
            route('notifications.reservations.show', $this->reservation),
            $reservationHtml
        );
        $this->assertStringNotContainsString(
            route('admin.reservations.show', $this->reservation),
            $reservationHtml
        );

        $issueHtml = view('emails.issue-report-created', [
            'issueReport' => $this->issueReport->load('reportable'),
            'user' => $this->owner,
        ])->render();

        $this->assertStringContainsString(
            route('notifications.issue-reports.show', $this->issueReport),
            $issueHtml
        );
        $this->assertStringContainsString(
            route('notifications.issue-reports.index'),
            $issueHtml
        );
        $this->assertStringNotContainsString(
            route('admin.issue-reports.show', $this->issueReport),
            $issueHtml
        );
        $this->assertStringNotContainsString(
            route('admin.issue-reports.index'),
            $issueHtml
        );
    }
}
