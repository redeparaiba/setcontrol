<?php

namespace App\Http\Requests\Deploy;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class TriggerDeployRequest extends FormRequest
{
    public function authorize(): bool
    {
        $secret = config('services.bitbucket.webhook_secret');

        if ($secret === null || $secret === '') {
            return false;
        }

        $signature = $this->header('X-Hub-Signature');

        if (! is_string($signature) || ! str_starts_with($signature, 'sha256=')) {
            return false;
        }

        $receivedHex = substr($signature, strlen('sha256='));

        if (strlen($receivedHex) !== 64 || ! ctype_xdigit($receivedHex)) {
            return false;
        }

        $raw = $this->getContent();
        $expectedHex = hash_hmac('sha256', $raw, $secret);

        return hash_equals($expectedHex, $receivedHex);
    }

    public function rules(): array
    {
        return [];
    }

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(
            response()->json(['message' => 'Unauthorized'], 401)
        );
    }
}
