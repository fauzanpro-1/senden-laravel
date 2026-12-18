<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ShipmentController extends Controller
{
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

    public function confirm(Request $request): RedirectResponse
    {
        $shipment = $this->validateShipment($request);

        $shipment['pricing'] = $this->pricingFor($shipment['vehicle']);

        $request->session()->put('senden_pending_shipment', $shipment);

        return redirect()->route('shipments.confirmation');
    }

    public function showConfirmation(Request $request): View|RedirectResponse
    {
        $shipment = $request->session()->get('senden_pending_shipment');

        if (!is_array($shipment)) {
            return redirect()
                ->route('shipments.create')
                ->with('status', 'Lengkapi formulir pengiriman terlebih dahulu.');
        }

        return view('shipments.confirmation', [
            'shipment' => $shipment,
        ]);
    }

    // CREATE: Simpan pesanan ke Supabase
    public function store(Request $request): RedirectResponse
    {
        $shipment = $request->session()->get('senden_pending_shipment');

        if (!is_array($shipment)) {
            return redirect()
                ->route('shipments.create')
                ->with('status', 'Tidak ada pesanan yang menunggu konfirmasi.');
        }

        $pricing = $this->pricingFor($shipment['vehicle']);

        auth()->user()->shipments()->create([
            'sender_name' => $shipment['sender_name'],
            'sender_phone' => $shipment['sender_phone'],
            'origin_city' => $shipment['origin_city'],
            'pickup_address' => $shipment['sender_address'],

            'recipient_name' => $shipment['recipient_name'],
            'recipient_phone' => $shipment['recipient_phone'],
            'destination_city' => $shipment['destination_city'],
            'destination_address' => $shipment['recipient_address'],

            'item_type' => $shipment['item_type'],
            'item_weight' => $shipment['item_weight'],
            'item_dimensions' => $shipment['item_dimensions'],
            'item_description' => $shipment['item_description'],

            'vehicle_type' => $shipment['vehicle'],
            'estimated_price' => $pricing['total'],
            'status' => 'pending',
        ]);

        $request->session()->forget('senden_pending_shipment');

        return redirect()
            ->route('orders.index')
            ->with('status', 'Pesanan berhasil dibuat dan disimpan!');
    }

    // UPDATE: Tampilkan halaman edit
    public function edit(int $id): View
    {
        $shipment = auth()->user()
            ->shipments()
            ->where('status', 'pending')
            ->findOrFail($id);

        return view('shipments.edit', [
            'shipment' => $shipment,
        ]);
    }

    // UPDATE: Simpan perubahan pesanan
    public function update(Request $request, int $id): RedirectResponse
    {
        $shipment = auth()->user()
            ->shipments()
            ->where('status', 'pending')
            ->findOrFail($id);

        $data = $this->validateShipment($request);
        $pricing = $this->pricingFor($data['vehicle']);

        $shipment->update([
            'sender_name' => $data['sender_name'],
            'sender_phone' => $data['sender_phone'],
            'origin_city' => $data['origin_city'],
            'pickup_address' => $data['sender_address'],

            'recipient_name' => $data['recipient_name'],
            'recipient_phone' => $data['recipient_phone'],
            'destination_city' => $data['destination_city'],
            'destination_address' => $data['recipient_address'],

            'item_type' => $data['item_type'],
            'item_weight' => $data['item_weight'],
            'item_dimensions' => $data['item_dimensions'],
            'item_description' => $data['item_description'],

            'vehicle_type' => $data['vehicle'],
            'estimated_price' => $pricing['total'],
        ]);

        return redirect()
            ->route('orders.index')
            ->with('status', 'Pesanan berhasil diperbarui!');
    }

    // DELETE: Hapus pesanan
    public function destroy(int $id): RedirectResponse
    {
        $shipment = auth()->user()
            ->shipments()
            ->where('status', 'pending')
            ->findOrFail($id);

        $shipment->delete();

        return redirect()
            ->route('orders.index')
            ->with('status', 'Pesanan berhasil dihapus.');
    }

    // Validasi data pengiriman
    private function validateShipment(Request $request): array
    {
        $vehicle = $request->input('vehicle');
        $maximumWeight = $vehicle === 'motor' ? 20 : 500;

        return $request->validate([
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
        ]);
    }

    // Perhitungan harga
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