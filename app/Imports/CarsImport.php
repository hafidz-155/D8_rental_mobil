<?php

namespace App\Imports;

use App\Models\Car;
use App\Models\Brand;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow; // Agar baris 1 dianggap Judul
use Illuminate\Support\Str;

class CarsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        
        $brand = Brand::where('name', $row['brand'])->first();
        
       
        if (!$brand) {
            return null; 
        }

        return new Car([
            'name'          => $row['name'],
            'brand_id'      => $brand->id,
            'slug'          => Str::slug($row['name']) . '-' . Str::random(5),
            'price_per_day' => $row['price'],
            'license_plate' => $row['plate'],
            'status'        => 'available', 
            'image'         => null, 
        ]);
    }
}