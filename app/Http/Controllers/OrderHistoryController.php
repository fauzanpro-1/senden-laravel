<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderHistoryController extends Controller
{
    public function index(Request $request): View
    {
        return view('orders.index', [
            'activeTab' => 'orders',
            'orders' => $request->session()->get('senden_orders', $this->sampleOrders()),
        ]);
    }

    public function profile(Request $request): View
    {
        return view('orders.index', [
            'activeTab' => 'profile',
            'orders' => $request->session()->get('senden_orders', $this->sampleOrders()),
            'profile' => [
                'name' => 'Fauzan Pratama',
                'email' => 'fauzan.pratama@gmail.com',
                'phone' => '0812-3456-7890',
                'city' => 'Bandung',
                'member_since' => 'Desember 2026',
                'balance' => 250000,
            ],
        ]);
    }

    /**
     * @return list<array{id: string, status: string, status_key: string, origin_city: string, destination_city: string, vehicle: string, date: string, price: int}>
     */
    private function sampleOrders(): array
    {
        return [
            [
                'id' => 'SND-20261216-014',
                'status' => 'Menunggu',
                'status_key' => 'menunggu',
                'origin_city' => 'Jakarta Selatan',
                'destination_city' => 'Bandung',
                'vehicle' => 'Motor',
                'date' => '16 Des 2026',
                'price' => 78000,
            ],
            [
                'id' => 'SND-20261215-009',
                'status' => 'Diproses',
                'status_key' => 'diproses',
                'origin_city' => 'Tangerang',
                'destination_city' => 'Semarang',
                'vehicle' => 'Mobil',
                'date' => '15 Des 2026',
                'price' => 340000,
            ],
            [
                'id' => 'SND-20261212-003',
                'status' => 'Selesai',
                'status_key' => 'selesai',
                'origin_city' => 'Jakarta Pusat',
                'destination_city' => 'Bogor',
                'vehicle' => 'Motor',
                'date' => '12 Des 2026',
                'price' => 52000,
            ],
            [
                'id' => 'SND-20261210-001',
                'status' => 'Dibatalkan',
                'status_key' => 'dibatalkan',
                'origin_city' => 'Bekasi',
                'destination_city' => 'Cirebon',
                'vehicle' => 'Mobil',
                'date' => '10 Des 2026',
                'price' => 215000,
            ],
        ];
    }
}
