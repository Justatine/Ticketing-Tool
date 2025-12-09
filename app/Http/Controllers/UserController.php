<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use App\Services\UserService;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', User::class);

        return Inertia::render('Users/Index',[
            'users' => $this->userService->getPaginatedUsers(10),
            'user_details' => $this->userService->getUserFormOptions(),
            'user_card_data' => $this->userService->getUserCardData()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('viewAny', User::class);

        // return Inertia::render('Users/Create');
        return Inertia::render('Users/Create', [
            'departments' => $this->userService->getDepartments(),
            'teams' => $this->userService->getTeams(),
            'regions' => $this->userService->getRegions(),
            'roles' => $this->userService->getRoles(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        Gate::authorize('viewAny', User::class);

        $this->userService->store($request->validated());

        return redirect()->route('users.index')
            ->with('flash', ['status' => 'User created successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
        Gate::authorize('viewAny', User::class);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        Gate::authorize('viewAny', User::class);

        return Inertia::render('Users/Edit',[
            'user' => $user,
            'departments' => $this->userService->getDepartments(),
            'teams' => $this->userService->getTeams(),
            'regions' => $this->userService->getRegions(),
            'roles' => $this->userService->getRoles(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        Gate::authorize('viewAny', User::class);

        $this->userService->update($user, $request->validated());

        return redirect()->route('users.index')
            ->with('flash', ['status' => 'User updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        Gate::authorize('viewAny', User::class);

        $this->userService->destroy($user);

        return redirect()->route('users.index')->with('flash', [
            'status' => 'User deleted successfully'
        ]);
    }
}
