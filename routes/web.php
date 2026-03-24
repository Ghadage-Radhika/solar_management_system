<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Plant;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::view('/', 'welcome');

Route::get('/register', fn() => view('auth.register'))->name('register');
Route::get('/login', fn() => view('auth.login'))->name('login');


/*
|--------------------------------------------------------------------------
| REGISTER (Only ONE Admin Allowed)
|--------------------------------------------------------------------------
*/

Route::post('/register', function (Request $request) {

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'role' => 'required|in:admin,accountant,user',
        'password' => 'required|string|confirmed|min:6',
    ]);

    // Allow only ONE admin
    if ($request->role === 'admin') {
        if (User::where('role','admin')->exists()) {
            return back()->withErrors([
                'role' => 'Admin already exists. Only one admin allowed.'
            ])->withInput();
        }
    }

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role,
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('login')
        ->with('success','Registration successful!');
});


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::post('/login', function (Request $request) {

    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    if (Auth::attempt($request->only('email','password'))) {

        $request->session()->regenerate();

        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'accountant' => redirect()->route('accountant.dashboard'),
            default => redirect()->route('user.dashboard'),
        };
    }

    return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

   /*
    |--------------------------------------------------------------------------
    | USER ROUTES
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {

        // Show dashboard
        Route::get('/dashboard', function () {
            $plants = Plant::where('user_id', Auth::id())->latest()->get();
            return view('user.dashboard', compact('plants'));
        })->name('dashboard');

        // Add new plant
        Route::post('/plants', function (Request $request) {
            $request->validate([
                'plant_name' => 'required|string',
                'location' => 'required|string',
                'capacity' => 'required|integer',
                'installation_date' => 'required|date',
                'energy_daily' => 'required|numeric|min:0',
                'energy_monthly' => 'required|numeric|min:0',
                'maintenance_status' => 'required|in:active,under maintenance,offline',
                'description' => 'nullable|string',
            ]);

            Plant::create([
                'plant_name' => $request->plant_name,
                'location' => $request->location,
                'capacity' => $request->capacity,
                'installation_date' => $request->installation_date,
                'energy_daily' => $request->energy_daily,
                'energy_monthly' => $request->energy_monthly,
                'maintenance_status' => $request->maintenance_status,
                'description' => $request->description,
                'user_id' => Auth::id(),
            ]);

            return back()->with('success', 'Plant added successfully!');
        })->name('plants.store');

    });

    /*
    |--------------------------------------------------------------------------
    | ACCOUNTANT ROUTES
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:accountant')
    ->prefix('accountant')
    ->name('accountant.')
    ->group(function () {

    /*
    |--------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------
    */
    Route::get('/dashboard', function (Request $request) {

        $plants = Plant::query();

        if ($request->filled('site_name')) {
            $plants->where('plant_name', 'like', '%' . $request->site_name . '%');
        }

        if ($request->filled('maintenance_status')) {
            $plants->where('maintenance_status', $request->maintenance_status);
        }
        
        if ($request->filled('from_date')) {
            $plants->whereDate('installation_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $plants->whereDate('installation_date', '<=', $request->to_date);
        }
        $plants = $plants->latest()->get();

        return view('accountant.dashboard', compact('plants'));

    })->name('dashboard');


    /*
    |--------------------------------------------------
    | EXPORT CSV
    |--------------------------------------------------
    */
    Route::get('/dashboard/export', function (Request $request) {

        $plants = Plant::query();

        if ($request->filled('site_name')) {
            $plants->where('plant_name', 'like', '%' . $request->site_name . '%');
        }

        if ($request->filled('maintenance_status')) {
            $plants->where('maintenance_status', $request->maintenance_status);
        }

        $plants = $plants->get();

        $response = new StreamedResponse(function () use ($plants) {

            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Plant Name',
                'Location',
                'Capacity (kW)',
                'Energy Monthly (kWh)',
                'Maintenance Status'
            ]);

            foreach ($plants as $plant) {
                fputcsv($handle, [
                    $plant->plant_name,
                    $plant->location,
                    $plant->capacity,
                    $plant->energy_monthly,
                    $plant->maintenance_status
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set(
            'Content-Disposition',
            'attachment; filename="report.csv"'
        );

        return $response;

    })->name('dashboard.export');


    /*
    |--------------------------------------------------
    | PRINT VIEW
    |--------------------------------------------------
    */
    Route::get('/dashboard/print', function (Request $request) {

        $plants = Plant::query();

        if ($request->filled('site_name')) {
            $plants->where('plant_name', 'like', '%' . $request->site_name . '%');
        }

        if ($request->filled('maintenance_status')) {
            $plants->where('maintenance_status', $request->maintenance_status);
        }

        $plants = $plants->latest()->get();

        return view('accountant.print', compact('plants'));

    })->name('dashboard.print');

});
    /*
    |--------------------------------------------------------------------------
    | ADMIN ROUTES
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', function () {

            $plants = Plant::with('user')->latest()->get();
            $users  = User::latest()->get();

            $chartLabels = $plants->pluck('plant_name');
            $chartData   = $plants->pluck('energy_monthly');

            $totalUsers = User::where('role','user')->count();
            $totalAccountants = User::where('role','accountant')->count();
            $totalAdmins = User::where('role','admin')->count();

            return view('admin.dashboard', compact(
                'plants',
                'users',
                'chartLabels',
                'chartData',
                'totalUsers',
                'totalAccountants',
                'totalAdmins'
            ));

        })->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | ADMIN REPORTS (NEW FUNCTIONALITY)
        |--------------------------------------------------------------------------
        */

        Route::get('/reports', function (Request $request) {

            $query = Plant::with('user');

            // Filter by status
            if ($request->filled('status')) {
                $query->where('maintenance_status', $request->status);
            }

            // Filter by user
            if ($request->filled('user')) {
                $query->where('user_id', $request->user);
            }

            $plants = $query->latest()->get();
            $users  = User::where('role','user')->get();

            return view('admin.reports', compact('plants','users'));

        })->name('reports');


        /*
        |--------------------------------------------------------------------------
        | EXPORT REPORT CSV (NEW FUNCTIONALITY)
        |--------------------------------------------------------------------------
        */

        Route::get('/reports/export', function () {

            $plants = Plant::with('user')->get();

            $response = new StreamedResponse(function () use ($plants) {

                $handle = fopen('php://output', 'w');

                // CSV Header
                fputcsv($handle, [
                    'Plant Name',
                    'User',
                    'Capacity (kW)',
                    'Energy Monthly (kWh)',
                    'Status'
                ]);

                // CSV Data
                foreach ($plants as $plant) {
                    fputcsv($handle, [
                        $plant->plant_name,
                        $plant->user->name ?? '-',
                        $plant->capacity,
                        $plant->energy_monthly,
                        $plant->maintenance_status
                    ]);
                }

                fclose($handle);
            });

            $response->headers->set('Content-Type', 'text/csv');
            $response->headers->set(
                'Content-Disposition',
                'attachment; filename="solar_report.csv"'
            );

            return $response;

        })->name('reports.export');


        /*
        |--------------------------------------------------------------------------
        | PLANT MANAGEMENT
        |--------------------------------------------------------------------------
        */

        // STORE PLANT
        Route::post('/plants/store', function (Request $request) {

            $request->validate([
                'plant_name' => 'required|string',
                'location' => 'required|string',
                'capacity' => 'required|integer',
                'energy_monthly' => 'required|numeric',
                'maintenance_status' => 'required',
                'user_id' => 'nullable|exists:users,id'
            ]);

            Plant::create([
                'plant_name' => $request->plant_name,
                'location' => $request->location,
                'capacity' => $request->capacity,
                'energy_monthly' => $request->energy_monthly,
                'maintenance_status' => $request->maintenance_status,
                'user_id' => $request->user_id,
            ]);

            return back()->with('success','Plant added successfully!');

        })->name('plants.store');


        // EDIT
        Route::get('/plants/edit/{id}', function ($id) {
            $plant = Plant::findOrFail($id);
            return view('admin.edit-plant', compact('plant'));
        })->name('plants.edit');


        // UPDATE
        Route::post('/plants/update/{id}', function (Request $request, $id) {

            $plant = Plant::findOrFail($id);

            $request->validate([
                'plant_name' => 'required|string',
                'location' => 'required|string',
                'capacity' => 'required|integer',
                'energy_monthly' => 'required|numeric',
                'maintenance_status' => 'required'
            ]);

            $plant->update([
                'plant_name' => $request->plant_name,
                'location' => $request->location,
                'capacity' => $request->capacity,
                'energy_monthly' => $request->energy_monthly,
                'maintenance_status' => $request->maintenance_status,
            ]);

            return redirect()->route('admin.dashboard')
                ->with('success','Plant updated successfully!');

        })->name('plants.update');


        // DELETE
        Route::delete('/plants/delete/{id}', function ($id) {

            Plant::findOrFail($id)->delete();

            return back()->with('success','Plant deleted successfully!');

        })->name('plants.destroy');


        /*
        |--------------------------------------------------------------------------
        | USER MANAGEMENT
        |--------------------------------------------------------------------------
        */

        // STORE USER
        Route::post('/users/store', function (Request $request) {

            $request->validate([
                'name' => 'required|string',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
                'role' => 'required|in:accountant,user'
            ]);

            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role
            ]);

            return back()->with('success','User added successfully!');

        })->name('users.store');


        // EDIT
        Route::get('/users/edit/{id}', function ($id) {
            $user = User::findOrFail($id);
            return view('admin.edit-user', compact('user'));
        })->name('users.edit');


        // UPDATE
        Route::post('/users/update/{id}', function (Request $request, $id) {

            $user = User::findOrFail($id);

            $request->validate([
                'name' => 'required|string',
                'email' => 'required|email',
                'role' => 'required|in:admin,accountant,user'
            ]);

            $user->update($request->only('name','email','role'));

            return redirect()->route('admin.dashboard')
                ->with('success','User updated successfully!');

        })->name('users.update');


        // DELETE (ADMIN PROTECTED)
        Route::delete('/users/delete/{id}', function ($id) {

            $user = User::findOrFail($id);

            if ($user->role === 'admin') {
                return back()->with('error','Admin cannot be deleted.');
            }

            $user->delete();

            return back()->with('success','User deleted successfully!');

        })->name('users.destroy');

    });

});