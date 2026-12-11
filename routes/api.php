<?php

use App\Http\Controllers\Api\DeployController;
use Illuminate\Support\Facades\Route;

Route::post('/deploy/webhook', [DeployController::class, 'bitbucketWebhook'])
    ->middleware('throttle:deploy-webhook');
