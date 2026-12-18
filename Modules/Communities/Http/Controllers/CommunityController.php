<?php

namespace Modules\Communities\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\Communities\Models\Community;
use Modules\Communities\Services\CommunityService;

class CommunityController extends Controller
{
    public function __construct(private CommunityService $communities) {}

    public function index(): View
    {
        return view('communities::index', [
            'communities' => $this->communities->paginate(),
        ]);
    }

    public function show(Community $community): View
    {
        return view('communities::show', [
            'community' => $this->communities->page($community),
        ]);
    }
}
