<?php

namespace Modules\Communities\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Modules\Communities\Contracts\CommunityServiceInterface;
use Modules\Communities\Http\Requests\StoreCommunityRequest;
use Modules\Communities\Http\Requests\UpdateCommunityRequest;
use Modules\Communities\Models\Community;

class CommunitiesController extends Controller
{
    public function __construct(
        private CommunityServiceInterface $communityService
    ) {}

    public function index()
    {
        $communities = Community::latest()->paginate(10);

        return view('communities::index', compact('communities'));
    }

    public function create()
    {
        return view('communities::create');
    }

    public function store(StoreCommunityRequest $request)
    {
        $community = $this->communityService->create(
            $request->validated(),
            $request->user()
        );

        return redirect()
            ->route('communities.show', $community)
            ->with('success', 'Community created successfully.');
    }

    public function show(Community $community)
    {
        $community->load(['comments.user']);

        return view('communities::show', compact('community'));
    }

    public function edit(Community $community)
    {
        Gate::authorize('manage', $community);

        return view('communities::edit', compact('community'));
    }

    public function update(
        UpdateCommunityRequest $request,
        Community $community
    ) {
        Gate::authorize('manage', $community);

        $this->communityService->update(
            $community,
            $request->validated()
        );

        return redirect()
            ->route('communities.show', $community)
            ->with('success', 'Community updated successfully.');
    }

    public function destroy(Community $community)
    {
        Gate::authorize('manage', $community);

        $this->communityService->delete($community);

        return redirect()
            ->route('communities.index')
            ->with('success', 'Community deleted successfully.');
    }
}