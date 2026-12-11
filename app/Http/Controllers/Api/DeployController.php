<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deploy\TriggerDeployRequest;
use App\Services\DeployService;
use Illuminate\Http\JsonResponse;

class DeployController extends Controller
{
    public function bitbucketWebhook(TriggerDeployRequest $request, DeployService $service): JsonResponse
    {
        $service->triggerDeploy();

        return response()->json([
            'message' => 'Deploy triggered',
        ], 202);
    }
}
