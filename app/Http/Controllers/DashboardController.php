<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Mock data for demo
        $stats = [
            'users' => 57,
            'active' => 42,
            'orders' => 128,
            'revenue' => 15420
        ];
        
        $recentUsers = collect([
            (object)['id' => 1, 'name' => 'Carlos Brito', 'email' => 'carlos@test.com', 'role' => 'Admin'],
            (object)['id' => 2, 'name' => 'Juan Pérez', 'email' => 'juan@test.com', 'role' => 'Editor'],
            (object)['id' => 3, 'name' => 'María García', 'email' => 'maria@test.com', 'role' => 'Usuario'],
            (object)['id' => 4, 'name' => 'Pedro López', 'email' => 'pedro@test.com', 'role' => 'Usuario'],
            (object)['id' => 5, 'name' => 'Ana Martínez', 'email' => 'ana@test.com', 'role' => 'Editor'],
        ]);
        
        return view('dashboard', compact('stats', 'recentUsers'));
    }
}