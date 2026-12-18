<?php

namespace Tests\Feature;

use Tests\TestCase;

class ShipmentFlowTest extends TestCase
{
    public function test_shipment_confirmation_orders_and_profile_pages_render(): void
    {
        $this->get(route('shipments.create'))
            ->assertOk()
            ->assertSee('Form Pengiriman Barang');

        $this->get(route('orders.index'))
            ->assertOk()
            ->assertSee('SND-20261216-014');

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Fauzan Pratama');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pilih Layanan Pengiriman');
    }

    public function test_confirmation_redirects_to_the_form_when_no_shipment_is_in_progress(): void
    {
        $this->get(route('shipments.confirmation'))
            ->assertRedirectToRoute('shipments.create');

        $this->post(route('shipments.store'))
            ->assertRedirectToRoute('shipments.create');
    }

    public function test_incomplete_shipment_submission_returns_validation_errors(): void
    {
        $this->from(route('shipments.create'))
            ->post(route('shipments.confirm'))
            ->assertRedirectToRoute('shipments.create')
            ->assertSessionHasErrors([
                'origin_city' => 'Kolom kota asal wajib diisi.',
                'sender_name' => 'Kolom nama pengirim wajib diisi.',
                'destination_city' => 'Kolom kota tujuan wajib diisi.',
                'recipient_name' => 'Kolom nama penerima wajib diisi.',
                'item_weight' => 'Kolom berat barang wajib diisi.',
                'vehicle' => 'Kolom kendaraan wajib diisi.',
            ]);
    }

    public function test_motor_shipment_can_be_confirmed_and_added_to_order_history(): void
    {
        $this->post(route('shipments.confirm'), $this->validShipment())
            ->assertRedirectToRoute('shipments.confirmation');

        $this->get(route('shipments.confirmation'))
            ->assertOk()
            ->assertSee('Nadia Kusuma')
            ->assertSee('Rp78.000');

        $this->post(route('shipments.store'))
            ->assertRedirectToRoute('orders.index');

        $this->get(route('orders.index'))
            ->assertOk()
            ->assertSee('Jakarta Selatan')
            ->assertSee('Bandung')
            ->assertSee('Rp78.000');
    }

    public function test_motor_shipment_rejects_a_package_over_its_weight_limit(): void
    {
        $this->from(route('shipments.create'))
            ->post(route('shipments.confirm'), $this->validShipment(['item_weight' => '20.1']))
            ->assertRedirectToRoute('shipments.create')
            ->assertSessionHasErrors([
                'item_weight' => 'Berat barang maksimal 20 kg untuk kendaraan yang dipilih.',
            ]);
    }

    public function test_car_shipment_can_carry_a_heavier_package_and_shows_its_estimate(): void
    {
        $this->post(route('shipments.confirm'), $this->validShipment([
            'item_weight' => '400',
            'vehicle' => 'mobil',
        ]))
            ->assertRedirectToRoute('shipments.confirmation');

        $this->get(route('shipments.confirmation'))
            ->assertOk()
            ->assertSee('400 kg')
            ->assertSee('Rp158.000');
    }

    public function test_editing_a_shipment_keeps_the_submitted_draft(): void
    {
        $this->post(route('shipments.confirm'), $this->validShipment([
            'origin_city' => 'Tangerang',
            'destination_city' => 'Semarang',
            'recipient_name' => 'Nadia Kusuma',
            'vehicle' => 'mobil',
        ]))
            ->assertRedirectToRoute('shipments.confirmation');

        $this->get(route('shipments.create'))
            ->assertOk()
            ->assertSee('value="Tangerang" selected', false)
            ->assertSee('value="Semarang" selected', false)
            ->assertSee('value="Nadia Kusuma"', false)
            ->assertSee('value="mobil" data-vehicle-max="500" checked', false);
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function validShipment(array $overrides = []): array
    {
        return array_merge([
            'origin_city' => 'Jakarta Selatan',
            'sender_name' => 'Fauzan Pratama',
            'sender_address' => 'Jl. Kemang Raya No. 48, Jakarta Selatan',
            'sender_phone' => '0812-3456-7890',
            'destination_city' => 'Bandung',
            'recipient_name' => 'Nadia Kusuma',
            'recipient_address' => 'Jl. Djago Pakar Barat No. 12, Bandung',
            'recipient_phone' => '0813-9876-5432',
            'item_type' => 'Elektronik',
            'item_weight' => '8',
            'item_dimensions' => '35 x 25 x 20 cm',
            'item_description' => 'Monitor dibungkus bubble wrap',
            'vehicle' => 'motor',
        ], $overrides);
    }
}
