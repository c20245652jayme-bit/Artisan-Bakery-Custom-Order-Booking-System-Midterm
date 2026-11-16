<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            [
                'label' => 'Orders Today',
                'value' => '24',
                'change' => '+12% from yesterday',
                'trend' => 'up',
                'icon' => '🧁',
                'accent' => 'bg-pink-100 text-pink-700',
            ],
            [
                'label' => 'Revenue',
                'value' => '₱18,420',
                'change' => '+8.4% this week',
                'trend' => 'up',
                'icon' => '💰',
                'accent' => 'bg-emerald-100 text-emerald-700',
            ],
            [
                'label' => 'Pending Orders',
                'value' => '9',
                'change' => '3 need confirmation',
                'trend' => 'neutral',
                'icon' => '⏳',
                'accent' => 'bg-amber-100 text-amber-700',
            ],
            [
                'label' => 'Upcoming Pickups',
                'value' => '16',
                'change' => '6 today',
                'trend' => 'up',
                'icon' => '📦',
                'accent' => 'bg-violet-100 text-violet-700',
            ],
        ];

        $recentOrders = [
            ['customer' => 'Ariana Gomez', 'cake' => 'Floral Birthday Cake', 'pickup' => 'Today, 4:00 PM', 'status' => 'Confirmed', 'amount' => '₱4,800'],
            ['customer' => 'Jannice Cruz', 'cake' => 'Classic Wedding Cake', 'pickup' => 'Tomorrow, 11:30 AM', 'status' => 'Pending', 'amount' => '₱8,250'],
            ['customer' => 'Marcus Lee', 'cake' => 'Chocolate Drip Cake', 'pickup' => 'Thu, 2:15 PM', 'status' => 'In Progress', 'amount' => '₱3,960'],
            ['customer' => 'Sofia Reyes', 'cake' => 'Minimalist Anniversary Cake', 'pickup' => 'Fri, 1:00 PM', 'status' => 'Confirmed', 'amount' => '₱5,200'],
        ];

        $upcomingPickups = [
            ['time' => '09:00 AM', 'customer' => 'Luna Ramos', 'cake' => 'Strawberry Shortcake', 'type' => 'Pickup'],
            ['time' => '11:30 AM', 'customer' => 'Nico Valeza', 'cake' => 'Royal Butter Cake', 'type' => 'Pickup'],
            ['time' => '02:15 PM', 'customer' => 'Ella Santos', 'cake' => 'Custom Birthday Cake', 'type' => 'Delivery'],
            ['time' => '05:10 PM', 'customer' => 'Mika Tan', 'cake' => 'Mini Dessert Box', 'type' => 'Pickup'],
        ];

        $bestSellers = [
            ['name' => 'Classic Chocolate Cake', 'sales' => 42, 'share' => '38%'],
            ['name' => 'Strawberry Cheesecake', 'sales' => 31, 'share' => '29%'],
            ['name' => 'Vanilla Buttercream', 'sales' => 24, 'share' => '21%'],
        ];

        return view('dashboard', compact('stats', 'recentOrders', 'upcomingPickups', 'bestSellers'));
    }
}
