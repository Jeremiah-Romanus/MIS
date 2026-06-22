<?php

namespace Database\Seeders;

use App\Models\Distribution;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $medicines = [
            ['name' => 'Paracetamol', 'generic_name' => 'Acetaminophen', 'category' => 'Analgesic', 'dosage_form' => 'Tablet', 'strength' => '500mg', 'unit' => 'tablets', 'batch_number' => 'PCM-0426', 'quantity' => 420, 'reorder_level' => 80, 'expiry_date' => now()->addMonths(10), 'supplier' => 'Medical Stores Department', 'storage_location' => 'Shelf A1'],
            ['name' => 'Amoxicillin', 'generic_name' => 'Amoxicillin', 'category' => 'Antibiotic', 'dosage_form' => 'Capsule', 'strength' => '250mg', 'unit' => 'capsules', 'batch_number' => 'AMX-1126', 'quantity' => 65, 'reorder_level' => 100, 'expiry_date' => now()->addMonths(3), 'supplier' => 'Roche Tanzania', 'storage_location' => 'Shelf B2'],
            ['name' => 'ORS Sachets', 'generic_name' => 'Oral Rehydration Salts', 'category' => 'Electrolyte', 'dosage_form' => 'Sachet', 'strength' => '20.5g', 'unit' => 'sachets', 'batch_number' => 'ORS-0826', 'quantity' => 140, 'reorder_level' => 50, 'expiry_date' => now()->addMonths(14), 'supplier' => 'Medical Stores Department', 'storage_location' => 'Shelf C1'],
            ['name' => 'Ibuprofen', 'generic_name' => 'Ibuprofen', 'category' => 'Anti-inflammatory', 'dosage_form' => 'Tablet', 'strength' => '400mg', 'unit' => 'tablets', 'batch_number' => 'IBU-0226', 'quantity' => 25, 'reorder_level' => 60, 'expiry_date' => now()->addDays(45), 'supplier' => 'Zenufa Laboratories', 'storage_location' => 'Shelf A3'],
            ['name' => 'Cetirizine', 'generic_name' => 'Cetirizine Hydrochloride', 'category' => 'Antihistamine', 'dosage_form' => 'Tablet', 'strength' => '10mg', 'unit' => 'tablets', 'batch_number' => 'CTZ-0126', 'quantity' => 0, 'reorder_level' => 40, 'expiry_date' => now()->subDays(20), 'supplier' => 'Shelys Pharmaceuticals', 'storage_location' => 'Shelf D4'],
        ];

        foreach ($medicines as $payload) {
            Medicine::updateOrCreate(
                ['name' => $payload['name'], 'batch_number' => $payload['batch_number']],
                $payload + ['created_by' => $admin?->id, 'status' => 'active']
            );
        }

        $pharmacist = User::where('role', 'pharmacist')->first() ?? $admin;
        $paracetamol = Medicine::where('name', 'Paracetamol')->first();
        $ors = Medicine::where('name', 'ORS Sachets')->first();

        if ($pharmacist && $paracetamol) {
            Distribution::firstOrCreate(
                ['medicine_id' => $paracetamol->id, 'recipient_unit' => 'Outpatient Pharmacy', 'distributed_on' => now()->subDays(5)->toDateString()],
                ['distributed_by' => $pharmacist->id, 'quantity' => 35, 'notes' => 'Routine daily dispensing']
            );
        }

        if ($pharmacist && $ors) {
            Distribution::firstOrCreate(
                ['medicine_id' => $ors->id, 'recipient_unit' => 'Emergency Room', 'distributed_on' => now()->subDays(2)->toDateString()],
                ['distributed_by' => $pharmacist->id, 'quantity' => 20, 'notes' => 'Emergency room replenishment']
            );
        }
    }
}
