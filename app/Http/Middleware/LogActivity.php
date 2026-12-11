<?php

namespace App\Http\Middleware;

use App\Jobs\LogActivityJob;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->user() && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $this->logActivity($request, $response);
        }

        return $response;
    }

    protected function logActivity(Request $request, Response $response): void
    {
        if (!$response->isSuccessful() && !$response->isRedirection()) {
            return;
        }

        $routeName = $request->route()?->getName() ?? '';
        $action = $this->resolveAction($routeName, $request->method());
        $subject = $this->resolveSubject($request);
        $description = $this->buildDescription($action, $subject, $request);

        LogActivityJob::dispatch([
            'user_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject?->getKey(),
            'description' => $description,
            'old_values' => null,
            'new_values' => $this->extractNewValues($request),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ])->afterResponse();
    }

    protected function resolveAction(string $routeName, string $method): string
    {
        if ($routeName) {
            $parts = explode('.', $routeName);
            $lastPart = end($parts);

            $resource = count($parts) >= 2 ? $parts[count($parts) - 2] : '';
            $resourceSingular = rtrim($resource, 's');

            $actionMap = [
                'store' => "{$resourceSingular}.create",
                'update' => "{$resourceSingular}.update",
                'destroy' => "{$resourceSingular}.delete",
                'activate' => "{$resourceSingular}.activate",
                'deactivate' => "{$resourceSingular}.deactivate",
                'change-role' => "user.change-role",
                'unlock' => "user.unlock",
                'update-status' => "{$resourceSingular}.update-status",
                'confirm' => "{$resourceSingular}.confirm",
                'cancel' => "{$resourceSingular}.cancel",
                'checkout' => "{$resourceSingular}.checkout",
                'checkin' => "{$resourceSingular}.checkin",
                'accept' => "{$resourceSingular}.accept",
                'reject' => "{$resourceSingular}.reject",
                'resolve' => "{$resourceSingular}.resolve",
                'close' => "{$resourceSingular}.close",
                'reopen' => "{$resourceSingular}.reopen",
            ];

            if (isset($actionMap[$lastPart])) {
                return $actionMap[$lastPart];
            }

            return $routeName;
        }

        return match ($method) {
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => 'unknown',
        };
    }

    protected function resolveSubject(Request $request): ?Model
    {
        $route = $request->route();
        if (!$route) {
            return null;
        }

        $parameters = $route->parameters();

        foreach (array_reverse($parameters) as $param) {
            if ($param instanceof Model) {
                return $param;
            }
        }

        return null;
    }

    protected function buildDescription(string $action, ?Model $subject, Request $request): string
    {
        $actionLabels = [
            'create' => 'Criou',
            'update' => 'Atualizou',
            'delete' => 'Removeu',
            'activate' => 'Ativou',
            'deactivate' => 'Desativou',
            'change-role' => 'Alterou papel de',
            'unlock' => 'Desbloqueou',
            'update-status' => 'Alterou status de',
            'confirm' => 'Confirmou',
            'cancel' => 'Cancelou',
            'checkout' => 'Registrou retirada de',
            'checkin' => 'Registrou devolução de',
            'accept' => 'Aceitou',
            'reject' => 'Rejeitou',
            'resolve' => 'Resolveu',
            'close' => 'Fechou',
            'reopen' => 'Reabriu',
        ];

        $parts = explode('.', $action);
        $verb = end($parts);
        $label = $actionLabels[$verb] ?? ucfirst($verb);

        if ($subject) {
            $subjectName = class_basename($subject);
            $identifier = $subject->getAttribute('name') ?? $subject->getAttribute('title') ?? "#{$subject->getKey()}";

            return "{$label} {$subjectName} \"{$identifier}\"";
        }

        return "{$label} em {$request->path()}";
    }

    protected function extractNewValues(Request $request): ?array
    {
        $sensitiveFields = ['password', 'password_confirmation', 'current_password', '_token', '_method'];
        $data = $request->except($sensitiveFields);
        $data = $this->stripUploadedFilesFromLogData($data);

        if (empty($data)) {
            return null;
        }

        return $data;
    }

    /**
     * Uploads não entram no log (não serializam no job e não devem ser persistidos).
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function stripUploadedFilesFromLogData(array $data): array
    {
        $out = [];
        foreach ($data as $key => $value) {
            if ($value instanceof UploadedFile) {
                continue;
            }
            if (is_array($value)) {
                $nested = $this->stripUploadedFilesFromLogData($value);
                if ($nested === [] && $value !== []) {
                    continue;
                }
                $out[$key] = $nested;
            } else {
                $out[$key] = $value;
            }
        }

        return $out;
    }
}
