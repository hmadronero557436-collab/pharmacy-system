<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\MedicineStock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $medicines = [
            [
                'name' => 'Amoxicillin',
                'brand' => 'Augmentin',
                'category' => 'Antibiotic',
                'quantity' => 100,
                'expiry_date' => '2026-12-31',
            ],
            [
                'name' => 'Ibuprofen',
                'brand' => 'Advil',
                'category' => 'Painkiller',
                'quantity' => 150,
                'expiry_date' => '2027-06-30',
            ],
            [
                'name' => 'Paracetamol',
                'brand' => 'Tylenol',
                'category' => 'Painkiller',
                'quantity' => 120,
                'expiry_date' => '2027-09-15',
            ],
            [
                'name' => 'Vitamin C',
                'brand' => 'Centrum',
                'category' => 'Vitamin',
                'quantity' => 200,
                'expiry_date' => '2028-03-20',
            ],
            [
                'name' => 'Vitamin D3',
                'brand' => 'Nature Made',
                'category' => 'Vitamin',
                'quantity' => 180,
                'expiry_date' => '2028-01-10',
            ],
            [
                'name' => 'Cough Syrup',
                'brand' => 'Robitussin',
                'category' => 'Cold & Flu',
                'quantity' => 75,
                'expiry_date' => '2026-11-05',
            ],
            [
                'name' => 'Antihistamine',
                'brand' => 'Allegra',
                'category' => 'Allergy',
                'quantity' => 90,
                'expiry_date' => '2027-07-22',
            ],
            [
                'name' => 'Omeprazole',
                'brand' => 'Prilosec',
                'category' => 'Digestion',
                'quantity' => 110,
                'expiry_date' => '2027-05-14',
            ],
            [
                'name' => 'Metformin',
                'brand' => 'Glucophage',
                'category' => 'Diabetes',
                'quantity' => 140,
                'expiry_date' => '2027-08-28',
            ],
            [
                'name' => 'Lisinopril',
                'brand' => 'Prinivil',
                'category' => 'Blood Pressure',
                'quantity' => 95,
                'expiry_date' => '2027-04-10',
            ],
            [
                'name' => 'Aspirin',
                'brand' => 'Bayer',
                'category' => 'Painkiller',
                'quantity' => 160,
                'expiry_date' => '2028-02-17',
            ],
            [
                'name' => 'Probiotic',
                'brand' => 'Culturelle',
                'category' => 'Digestion',
                'quantity' => 125,
                'expiry_date' => '2027-12-03',
            ],
        ];

        foreach ($medicines as $medicineData) {
            $quantity = $medicineData['quantity'];
            $expiryDate = $medicineData['expiry_date'];
            unset($medicineData['quantity'], $medicineData['expiry_date']);

            $medicine = Medicine::create($medicineData);

            // Create stock for this medicine
            MedicineStock::create([
                'medicine_id' => $medicine->id,
                'quantity' => $quantity,
                'expiry_date' => $expiryDate,
            ]);
        }
    }
}
