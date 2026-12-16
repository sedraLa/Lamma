<?php

namespace Modules\Communities\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Modules\Communities\Contracts\CommunityServiceInterface;
use Modules\Communities\Http\Requests\StoreCommunityRequest;
use Modules\Communities\Http\Requests\UpdateCommunityRequest;
use Modules\Communities\Models\Community;

class CommunityController extends Controller
{
    public function __construct(
        private CommunityServiceInterface $communityService
    ) {}

    public function index(): JsonResponse
    {
        $communities = Community::with('creator')
            ->latest()
            ->paginate(10);

        return response()->json([
            'message' => 'Communities retrieved successfully.',
            'data' => $communities,
        ]);
    }

    public function store(StoreCommunityRequest $request): JsonResponse
    {
        $community = $this->communityService->create(
            $request->validated(),
            $request->user()
        );

        return response()->json([
            'message' => 'Community created successfully.',
            'data' => $community,
        ], 201);
    }

    public function show(Community $community): JsonResponse
    {
        return response()->json([
            'data' => $community->load('creator'),
        ]);
    }

    public function update(
        UpdateCommunityRequest $request,
        Community $community
    ): JsonResponse {
        Gate::authorize('manage', $community);

        $community = $this->communityService->update(
            $community,
            $request->validated()
        );

        return response()->json([
            'message' => 'Community updated successfully.',
            'data' => $community,
        ]);
    }

    public function destroy(Community $community): JsonResponse
    {
        Gate::authorize('manage', $community);

        $this->communityService->delete($community);

        return response()->json([
            'message' => 'Community deleted successfully.',
        ]);
    }
}