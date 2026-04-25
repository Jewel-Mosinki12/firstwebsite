<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\User;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    /**
     * Display a listing of the modules on the Welcome/Landing page.
     */
    public function index()
    {
        // 1. Get all modules from the DB
        // We use 'all()' to get the list needed for the landing page table
        $modules = Module::all(); 

        // 2. Return the welcome (landing) page with the variable
        // This fixes the "Undefined variable $modules" error
        return view('welcome', compact('modules'));
    }

    /**
     * Show the form for creating a new module.
     */
    public function create()
    {
        // Fetch all users so we can pick a TA/Demonstrator in the dropdown
        $users = User::all(); 
        return view('modules.create', compact('users'));
    }

    /**
     * Store a newly created module in the database.
     */
    public function store(Request $request)
    {
        // Validating the incoming data ensures the database stays healthy
        $request->validate([
            'module_name' => 'required|string|max:255',
            'module_code' => 'required|string|unique:modules,module_code',
            'user_id'     => 'required|exists:users,id',
        ]);

        Module::create([
            'module_name' => $request->module_name,
            'module_code' => $request->module_code,
            'user_id'     => $request->user_id,
        ]);

        // Redirecting back to landing so you can see the new module in the table
        return redirect()->route('landing')->with('success', 'Module added successfully!');
    }
}