<?php

namespace Modules\Communities\Http\Controllers;

use App\Http\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Modules\Communities\Contracts\CommunityServiceInterface;
use Modules\Communities\Http\Requests\StoreCommunityRequest;
use Modules\Communities\Http\Requests\UpdateCommunityRequest;
use Modules\Communities\Http\Resources\CommunityResource;
use Modules\Communities\Models\Community;

class CommunityController extends Controller
{
    use ApiResponse;

    public function __construct(
        private CommunityServiceInterface $communityService
    ) {}

    public function index(): JsonResponse
    {
        $communities = Community::with('creator')
            ->latest()
            ->paginate(10);

        return $this->success(
            'Communities retrieved successfully.',
            CommunityResource::collection($communities)
        );
    }

    public function store(StoreCommunityRequest $request): JsonResponse
    {
        $community = $this->communityService->create(
            $request->validated(),
            $request->user()
        );

        $community->load('creator');

        return $this->success(
            'Community created successfully.',
            new CommunityResource($community),
            201
        );
    }

    public function show(Community $community): JsonResponse
    {
        $community->load('creator');

        return $this->success(
            'Community retrieved successfully.',
            new CommunityResource($community)
        );
    }

    public function update(UpdateCommunityRequest $request, Community $community): JsonResponse
    {
        Gate::authorize('manage', $community);

        $community = $this->communityService->update($community, $request->validated());
        $community->load('creator');

        return $this->success(
            'Community updated successfully.',
            new CommunityResource($community)
        );
    }

    public function destroy(Community $community): JsonResponse
    {
        Gate::authorize('manage', $community);

        $this->communityService->delete($community);

        return $this->deleted('Community deleted successfully.');
    }
}
