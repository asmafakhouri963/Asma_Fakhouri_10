<?php

namespace Modules\Communities\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Communities\Services\CommunityService;

class DashboardController extends Controller
{
    public function __invoke(Request $request, CommunityService $communities): View
    {
        return view('communities::organizer.home', [
            'communities' => $communities->organizedBy($request->user()),
        ]);
    }
}
