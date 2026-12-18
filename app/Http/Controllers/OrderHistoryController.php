<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $orders = auth()->user()
            ->shipments()
            ->latest()
            ->get()
            ->map(function ($shipment) {
                $statusLabels = [
                    'pending' => 'Menunggu',
                    'processing' => 'Diproses',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                ];

                return [
                    'id' => 'SND-' . $shipment->created_at->format('Ymd') . '-' . str_pad($shipment->id, 3, '0', STR_PAD_LEFT),
                    'database_id' => $shipment->id,
                    'status' => $statusLabels[$shipment->status] ?? ucfirst($shipment->status),
                    'status_key' => match ($shipment->status) {
                        'pending' => 'menunggu',
                        'processing' => 'diproses',
                        'completed' => 'selesai',
                        'cancelled' => 'dibatalkan',
                        default => 'menunggu',
                    },
                    'origin_city' => $shipment->origin_city,
                    'destination_city' => $shipment->destination_city,
                    'vehicle' => $shipment->vehicle_type === 'motor' ? 'Motor' : 'Mobil',
                    'date' => $shipment->created_at->format('d M Y'),
                    'price' => $shipment->estimated_price,
                ];
            })
            ->toArray();

        return view('orders.index', [
            'activeTab' => 'orders',
            'orders' => $orders,
        ]);
    }

    public function profile(Request $request): View
    {
        $user = auth()->user();

        return view('orders.index', [
            'activeTab' => 'profile',
            'orders' => [],
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => '-',
                'city' => '-',
                'member_since' => $user->created_at->translatedFormat('F Y'),
                'balance' => 250000,
            ],
        ]);
    }
}