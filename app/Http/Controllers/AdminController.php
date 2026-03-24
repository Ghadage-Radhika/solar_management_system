<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Show Login Page
    public function showLogin()
    {
        return view('admin.login');
    }

    // Login Process
    public function login(Request $request)
    {
        return redirect()->route('admin.dashboard');
    }

    // Logout
    public function logout()
    {
        return redirect()->route('admin.login');
    }

    // Dashboard
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    // ================= USERS MANAGEMENT =================

    public function users()
    {
        return view('admin.users.index');
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        return redirect()->route('admin.users')
            ->with('success', 'User added successfully');
    }

    public function editUser($id)
    {
        return view('admin.users.edit', compact('id'));
    }

    public function updateUser(Request $request, $id)
    {
        return redirect()->route('admin.users')
            ->with('success', 'User updated successfully');
    }

    public function deleteUser($id)
    {
        return redirect()->route('admin.users')
            ->with('success', 'User deleted successfully');
    }
}