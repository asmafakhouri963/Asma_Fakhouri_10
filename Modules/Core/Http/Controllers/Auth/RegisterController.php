<?php

namespace Modules\Core\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Modules\Core\Http\Requests\RegisterRequest;
use Modules\Core\Services\AuthService;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('core::auth.register');
    }

    public function store(RegisterRequest $request, AuthService $auth): RedirectResponse
    {
        $user = $auth->register($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with('success', 'تم إنشاء حسابك بنجاح.');
    }
}
