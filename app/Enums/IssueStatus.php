<?php

namespace App\Enums;

enum IssueStatus: string
{
    case Open = 'open';
    case InAnalysis = 'in_analysis';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Aberto',
            self::InAnalysis => 'Em Análise',
            self::InProgress => 'Em Andamento',
            self::Resolved => 'Resolvido',
            self::Closed => 'Fechado',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Open => 'danger',
            self::InAnalysis => 'warning',
            self::InProgress => 'info',
            self::Resolved => 'success',
            self::Closed => 'secondary',
        };
    }

    /**
     * Status que representam problemas nao resolvidos.
     */
    public function isOpen(): bool
    {
        return in_array($this, [self::Open, self::InAnalysis, self::InProgress], true);
    }

    public function isResolved(): bool
    {
        return in_array($this, [self::Resolved, self::Closed], true);
    }
}
