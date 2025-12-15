<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Data contoh untuk dashboard
        $data = [
            'title' => 'Dashboard Admin',
            'pageTitle' => 'Dashboard',
            'stats' => [
                'users' => 1250,
                'orders' => 543,
                'revenue' => 'Rp 45.2 Juta',
                'growth' => '+12.5%'
            ],
            'recentActivities' => [
                'User baru mendaftar',
                'Pesanan #1234 diterima',
                'Pembaruan sistem selesai'
            ]
        ];

        return view('dashboard', $data);
    }
}
