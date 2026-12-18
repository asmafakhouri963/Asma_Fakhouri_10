<?php

namespace Modules\Communities\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Communities\Models\Community;
use Modules\Communities\Services\CommunityService;

class MembershipController extends Controller
{
    public function store(Request $request, Community $community, CommunityService $communities): RedirectResponse
    {
        $this->authorize('join', $community);

        $communities->join($community, $request->user());

        return redirect()
            ->route('communities.show', $community)
            ->with('success', "أهلاً بك في {$community->name}!");
    }
}
