<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    // Login Page
    public function showLogin()
    {
        return view('user.login');
    }

    // Login
    public function login(Request $request)
    {
        return redirect()->route('user.dashboard');
    }

    // Logout
    public function logout()
    {
        return redirect()->route('user.login');
    }

    // Dashboard
    public function dashboard()
    {
        return view('user.dashboard');
    }

    // ================= PLANTS MANAGEMENT =================

    public function plants()
    {
        return view('user.plants.index');
    }

    public function createPlant()
    {
        return view('user.plants.create');
    }

    public function storePlant(Request $request)
    {
        return redirect()->route('user.plants')
            ->with('success', 'Plant added successfully');
    }

    public function editPlant($id)
    {
        return view('user.plants.edit', compact('id'));
    }

    public function updatePlant(Request $request, $id)
    {
        return redirect()->route('user.plants')
            ->with('success', 'Plant updated successfully');
    }

    public function deletePlant($id)
    {
        return redirect()->route('user.plants')
            ->with('success', 'Plant deleted successfully');
    }
}