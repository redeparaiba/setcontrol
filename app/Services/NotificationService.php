<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Log;
use App\Models\Reservation;
use App\Models\IssueReport;
use App\Jobs\SendMailJob;
use App\Models\Setting;
use App\Enums\RoleSlug;
use App\Models\User;
use App\Models\Kit;

class NotificationService
{
    private string $siteName;

    public function __construct()
    {
        $this->siteName = config('app.name');
    }

    public function notifyReservationCreated(Reservation $reservation): void
    {
        if (!Setting::get('notify_on_reservation', false)) {
            return;
        }

        $reservation->load([
            'user',
            'items.equipment',
            'reservable' => fn (MorphTo $m) => $m->morphWith([Kit::class => ['equipments']]),
        ]);

        $adminEmails = $this->getAdminEmails();
        if (empty($adminEmails)) {
            return;
        }

        $emails = explode(';', $adminEmails);
        $to = trim($emails[0]);
        $bcc = count($emails) > 1
            ? implode(';', array_slice($emails, 1))
            : '';

        $itemName = $reservation->reservable->name ?? 'Item';

        $this->dispatchMail([
            'to' => $to,
            'cco' => $bcc,
            'title' => "[{$this->siteName}] Nova Reserva - {$itemName}",
            'name' => 'Administrador',
            'message' => view('emails.reservation-created', [
                'reservation' => $reservation,
                'user' => $reservation->user,
            ])->render(),
        ]);
    }

    public function notifyReservationCancelled(Reservation $reservation): void
    {
        if (!Setting::get('notify_on_reservation', false)) {
            return;
        }

        $reservation->load([
            'user',
            'cancelledByUser',
            'items.equipment',
            'reservable' => fn (MorphTo $m) => $m->morphWith([Kit::class => ['equipments']]),
        ]);

        $ownerEmail = $reservation->user->email ?? null;
        if (empty($ownerEmail)) {
            Log::channel('mail')->warning('Notificação de cancelamento ignorada: usuário sem email.', [
                'reservation_id' => $reservation->id,
            ]);
            return;
        }

        $cancelledBy = $reservation->cancelledByUser;
        $itemName = $reservation->reservable->name ?? 'Item';

        $this->dispatchMail([
            'to' => $ownerEmail,
            'title' => "[{$this->siteName}] Reserva Cancelada - {$itemName}",
            'name' => $reservation->user->name ?? 'Usuário',
            'message' => view('emails.reservation-cancelled', [
                'reservation' => $reservation,
                'cancelledBy' => $cancelledBy,
            ])->render(),
        ]);
    }

    public function notifyReservationConfirmed(Reservation $reservation): void
    {
        if (!Setting::get('notify_on_reservation', false)) {
            return;
        }

        $reservation->load([
            'user',
            'items.equipment',
            'reservable' => fn (MorphTo $m) => $m->morphWith([Kit::class => ['equipments']]),
        ]);

        $ownerEmail = $reservation->user->email ?? null;
        if (empty($ownerEmail)) {
            Log::channel('mail')->warning('Notificação de confirmação ignorada: usuário sem email.', [
                'reservation_id' => $reservation->id,
            ]);
            return;
        }

        $itemName = $reservation->reservable->name ?? 'Item';

        $this->dispatchMail([
            'to' => $ownerEmail,
            'title' => "[{$this->siteName}] Reserva Confirmada - {$itemName}",
            'name' => $reservation->user->name ?? 'Usuário',
            'message' => view('emails.reservation-confirmed', [
                'reservation' => $reservation,
            ])->render(),
        ]);
    }

    public function notifyReservationCheckout(Reservation $reservation): void
    {
        if (!Setting::get('notify_on_reservation', false)) {
            return;
        }

        $reservation->load([
            'user',
            'items.equipment',
            'reservable' => fn (MorphTo $m) => $m->morphWith([Kit::class => ['equipments']]),
        ]);

        $ownerEmail = $reservation->user->email ?? null;
        if (empty($ownerEmail)) {
            Log::channel('mail')->warning('Notificação de checkout ignorada: usuário sem email.', [
                'reservation_id' => $reservation->id,
            ]);
            return;
        }

        $adminEmails = $this->getAdminEmails();
        $itemName = $reservation->reservable->name ?? 'Item';

        $this->dispatchMail([
            'to' => $ownerEmail,
            'cco' => $adminEmails,
            'title' => "[{$this->siteName}] Equipamento Retirado - {$itemName}",
            'name' => $reservation->user->name ?? 'Usuário',
            'message' => view('emails.reservation-checkout', [
                'reservation' => $reservation,
                'user' => $reservation->user,
            ])->render(),
        ]);
    }

    public function notifyReservationCheckin(Reservation $reservation): void
    {
        if (!Setting::get('notify_on_reservation', false)) {
            return;
        }

        $reservation->load([
            'user',
            'items.equipment',
            'reservable' => fn (MorphTo $m) => $m->morphWith([Kit::class => ['equipments']]),
        ]);

        $ownerEmail = $reservation->user->email ?? null;
        if (empty($ownerEmail)) {
            Log::channel('mail')->warning('Notificação de checkin ignorada: usuário sem email.', [
                'reservation_id' => $reservation->id,
            ]);
            return;
        }

        $adminEmails = $this->getAdminEmails();
        $itemName = $reservation->reservable->name ?? 'Item';

        $this->dispatchMail([
            'to' => $ownerEmail,
            'cco' => $adminEmails,
            'title' => "[{$this->siteName}] Equipamento Devolvido - {$itemName}",
            'name' => $reservation->user->name ?? 'Usuário',
            'message' => view('emails.reservation-checkin', [
                'reservation' => $reservation,
                'user' => $reservation->user,
            ])->render(),
        ]);
    }

    public function notifyIssueReportCreated(IssueReport $report): void
    {
        if (!Setting::get('notify_on_issue', false)) {
            return;
        }

        $report->loadMissing(['reportable', 'user']);

        $adminEmails = $this->getAdminEmails();
        if (empty($adminEmails)) {
            return;
        }

        $emails = explode(';', $adminEmails);
        $to = trim($emails[0]);
        $bcc = count($emails) > 1
            ? implode(';', array_slice($emails, 1))
            : '';

        $this->dispatchMail([
            'to' => $to,
            'cco' => $bcc,
            'title' => "[{$this->siteName}] Novo Problema Relatado - {$report->title}",
            'name' => 'Administrador',
            'message' => view('emails.issue-report-created', [
                'issueReport' => $report,
                'user' => $report->user,
            ])->render(),
        ]);
    }

    public function notifyIssueReportAccepted(IssueReport $report): void
    {
        if (!Setting::get('notify_on_issue', false)) {
            return;
        }

        $report->loadMissing(['reportable', 'user']);

        $reporterEmail = $report->user->email ?? null;
        if (empty($reporterEmail)) {
            Log::channel('mail')->warning('Notificação de problema aceito ignorada: usuário sem email.', [
                'issue_report_id' => $report->id,
            ]);
            return;
        }

        $this->dispatchMail([
            'to' => $reporterEmail,
            'title' => "[{$this->siteName}] Problema Aceito - {$report->title}",
            'name' => $report->user->name ?? 'Usuário',
            'message' => view('emails.issue-report-accepted', [
                'issueReport' => $report,
            ])->render(),
        ]);
    }

    public function notifyIssueReportRejected(IssueReport $report): void
    {
        if (!Setting::get('notify_on_issue', false)) {
            return;
        }

        $report->loadMissing(['reportable', 'user']);

        $reporterEmail = $report->user->email ?? null;
        if (empty($reporterEmail)) {
            Log::channel('mail')->warning('Notificação de problema recusado ignorada: usuário sem email.', [
                'issue_report_id' => $report->id,
            ]);
            return;
        }

        $this->dispatchMail([
            'to' => $reporterEmail,
            'title' => "[{$this->siteName}] Problema Recusado - {$report->title}",
            'name' => $report->user->name ?? 'Usuário',
            'message' => view('emails.issue-report-rejected', [
                'issueReport' => $report,
            ])->render(),
        ]);
    }

    public function notifyIssueReportResolved(IssueReport $report): void
    {
        if (!Setting::get('notify_on_issue', false)) {
            return;
        }

        $report->loadMissing(['reportable', 'user']);

        $reporterEmail = $report->user->email ?? null;
        if (empty($reporterEmail)) {
            Log::channel('mail')->warning('Notificação de problema resolvido ignorada: usuário sem email.', [
                'issue_report_id' => $report->id,
            ]);
            return;
        }

        $this->dispatchMail([
            'to' => $reporterEmail,
            'title' => "[{$this->siteName}] Problema Resolvido - {$report->title}",
            'name' => $report->user->name ?? 'Usuário',
            'message' => view('emails.issue-report-resolved', [
                'issueReport' => $report,
                'resolution' => $report->resolution ?? '',
            ])->render(),
        ]);
    }

    public function notifyUserRegistered(User $user): void
    {
        $rootEmails = $this->getRootEmails();
        if (empty($rootEmails)) {
            return;
        }

        $user->loadMissing('role');

        $this->dispatchMail([
            'to' => $rootEmails,
            'title' => "[{$this->siteName}] Novo Usuário Cadastrado - {$user->name}",
            'name' => 'Administrador Root',
            'message' => view('emails.user-registered', [
                'newUser' => $user,
            ])->render(),
        ]);
    }

    private function getAdminEmails(): string
    {
        $emails = User::whereHas('role', fn($q) => $q->whereIn('slug', [
                RoleSlug::Admin->value,
                RoleSlug::Gestor->value,
            ]))
            ->active()
            ->pluck('email')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        return implode(';', $emails);
    }

    private function getRootEmails(): string
    {
        $emails = User::whereHas('role', fn($q) => $q->where('slug', RoleSlug::Root->value))
            ->active()
            ->pluck('email')
            ->filter()
            ->values()
            ->toArray();

        return implode(';', $emails);
    }

    private function dispatchMail(array $params): void
    {
        if (!Setting::get('email_notifications', false)) {
            Log::channel('mail')->info('Notificação suprimida: email_notifications desativado.', [
                'title' => $params['title'] ?? 'N/A',
            ]);
            return;
        }

        if (empty($params['to']) || empty($params['message'])) {
            Log::channel('mail')->warning('Notificação ignorada: destinatário ou mensagem vazia.', [
                'title' => $params['title'] ?? 'N/A',
            ]);
            return;
        }

        SendMailJob::dispatch($params);
    }
}
