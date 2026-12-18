<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    /**
     * Show the shipment form.
     */
    public function create(Request $request): View
    {
        $shipmentDraft = $request->session()->get('senden_pending_shipment', []);
        $requestedVehicle = $request->query('vehicle');

        return view('shipments.create', [
            'selectedVehicle' => in_array($requestedVehicle, ['motor', 'mobil'], true)
                ? $requestedVehicle
                : ($shipmentDraft['vehicle'] ?? 'motor'),
            'shipmentDraft' => $shipmentDraft,
        ]);
    }

    /**
     * Validate the form and keep its summary in the session for confirmation.
     */
    public function confirm(Request $request): RedirectResponse
    {
        $maximumWeight = $request->input('vehicle') === 'motor' ? 20 : 500;

        $shipment = $request->validate([
            'origin_city' => ['required', 'string', 'in:Jakarta Selatan,Jakarta Pusat,Tangerang,Bandung,Semarang,Bogor,Bekasi,Cirebon'],
            'sender_name' => ['required', 'string', 'max:100'],
            'sender_address' => ['required', 'string', 'max:500'],
            'sender_phone' => ['required', 'string', 'max:20'],
            'destination_city' => ['required', 'string', 'in:Jakarta Selatan,Jakarta Pusat,Tangerang,Bandung,Semarang,Bogor,Bekasi,Cirebon'],
            'recipient_name' => ['required', 'string', 'max:100'],
            'recipient_address' => ['required', 'string', 'max:500'],
            'recipient_phone' => ['required', 'string', 'max:20'],
            'item_type' => ['required', 'string', 'max:80'],
            'item_weight' => ['required', 'numeric', 'min:0.1', 'max:'.$maximumWeight],
            'item_dimensions' => ['required', 'string', 'max:80'],
            'item_description' => ['required', 'string', 'max:500'],
            'vehicle' => ['required', 'string', 'in:motor,mobil'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'in' => 'Pilihan :attribute tidak valid.',
            'numeric' => 'Kolom :attribute harus berupa angka.',
            'item_weight.min' => 'Berat barang minimal :min kg.',
            'item_weight.max' => 'Berat barang maksimal :max kg untuk kendaraan yang dipilih.',
            'max.string' => 'Kolom :attribute maksimal :max karakter.',
        ], [
            'origin_city' => 'kota asal',
            'sender_name' => 'nama pengirim',
            'sender_address' => 'alamat penjemputan',
            'sender_phone' => 'nomor HP pengirim',
            'destination_city' => 'kota tujuan',
            'recipient_name' => 'nama penerima',
            'recipient_address' => 'alamat tujuan',
            'recipient_phone' => 'nomor HP penerima',
            'item_type' => 'jenis barang',
            'item_weight' => 'berat barang',
            'item_dimensions' => 'ukuran barang',
            'item_description' => 'deskripsi barang',
            'vehicle' => 'kendaraan',
        ]);

        $shipment['pricing'] = $this->pricingFor($shipment['vehicle']);
        $request->session()->put('senden_pending_shipment', $shipment);

        return redirect()->route('shipments.confirmation');
    }

    /**
     * Show the shipment summary before the order is submitted.
     */
    public function showConfirmation(Request $request): View|RedirectResponse
    {
        $shipment = $request->session()->get('senden_pending_shipment');

        if (! is_array($shipment)) {
            return redirect()
                ->route('shipments.create')
                ->with('status', 'Lengkapi formulir pengiriman sebelum melihat konfirmasi.');
        }

        return view('shipments.confirmation', ['shipment' => $shipment]);
    }

    /**
     * Add the confirmed shipment to the session-backed demo order history.
     */
    public function store(Request $request): RedirectResponse
    {
        $shipment = $request->session()->get('senden_pending_shipment');

        if (! is_array($shipment)) {
            return redirect()
                ->route('shipments.create')
                ->with('status', 'Tidak ada pengiriman yang menunggu konfirmasi.');
        }

        $orders = $request->session()->get('senden_orders', []);
        $sequence = count($orders) + 1;
        $orderDate = now();

        $orders[] = [
            'id' => sprintf('SND-%s-%03d', $orderDate->format('Ymd'), $sequence),
            'status' => 'Menunggu',
            'status_key' => 'menunggu',
            'origin_city' => $shipment['origin_city'],
            'destination_city' => $shipment['destination_city'],
            'vehicle' => $shipment['vehicle'] === 'motor' ? 'Motor' : 'Mobil',
            'date' => $orderDate->translatedFormat('d M Y'),
            'price' => $shipment['pricing']['total'],
        ];

        $request->session()->put('senden_orders', $orders);
        $request->session()->forget('senden_pending_shipment');

        return redirect()
            ->route('orders.index')
            ->with('status', 'Pesanan berhasil dibuat. Rincian pengiriman tersimpan di riwayat pesanan.');
    }

    /**
     * @return array{base_fare: int, intercity_fee: int, protection_fee: int, service_fee: int, total: int}
     */
    private function pricingFor(string $vehicle): array
    {
        $baseFare = $vehicle === 'motor' ? 45000 : 125000;
        $intercityFee = 24000;
        $protectionFee = 5000;
        $serviceFee = 4000;

        return [
            'base_fare' => $baseFare,
            'intercity_fee' => $intercityFee,
            'protection_fee' => $protectionFee,
            'service_fee' => $serviceFee,
            'total' => $baseFare + $intercityFee + $protectionFee + $serviceFee,
        ];
    }
}
