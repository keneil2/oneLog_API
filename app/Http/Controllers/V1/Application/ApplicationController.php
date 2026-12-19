<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1\Application;

use App\Actions\StoreLogoAction;
use App\Helpers\ApiResponseHandler;
use App\Http\Controllers\Controller;
use App\Http\Requests\ApplicationRequest;
use App\Models\Application;
use App\Models\Organization;
use Illuminate\Http\JsonResponse;

class ApplicationController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(ApplicationRequest $request, StoreLogoAction $action): JsonResponse
    {
        $organization = Organization::where('owner_id', auth()->user()->id)->first();

        $file = $action->handle($request);

        Application::create([
            ...$request->only(['name', 'env_name', 'env_color', 'env_url']),
            'logo' => $file,
            'organization_id' => $organization->id,
        ]);

        return ApiResponseHandler::success(message: 'Application Created Successfully!', status: ApiResponseHandler::HTTP_CREATED);
    }
}
