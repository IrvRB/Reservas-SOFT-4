<?php

namespace Database\Seeders;

use App\Models\Resource;
use App\Services\ArchivoService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ResourceSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the reservable resources and upload their images to the configured disk.
     */
    public function run(ArchivoService $archivos): void
    {
        $resources = [
            [
                'name' => 'Sala de asesorías',
                'description' => 'Espacio para asesorías individuales con capacidad para cuatro personas.',
                'label' => 'Sala de asesorías',
                'color' => '#2563eb',
            ],
            [
                'name' => 'Laboratorio de cómputo',
                'description' => 'Aula con diez estaciones de trabajo para prácticas y talleres.',
                'label' => 'Laboratorio de cómputo',
                'color' => '#0f766e',
            ],
        ];

        foreach ($resources as $data) {
            $slug = Str::slug($data['name']);
            $imageKey = 'imagenes/'.$slug.'.svg';

            $archivos->put($imageKey, $this->buildImage($data['label'], $data['color']), 'image/svg+xml');

            Resource::firstOrCreate(
                ['name' => $data['name']],
                [
                    'description' => $data['description'],
                    'image_key' => $imageKey,
                    'active' => true,
                ],
            );
        }
    }

    private function buildImage(string $label, string $color): string
    {
        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="800" height="420" viewBox="0 0 800 420">
          <rect width="800" height="420" fill="{$color}"/>
          <rect x="60" y="60" width="680" height="300" rx="24" fill="#ffffff" opacity="0.12"/>
          <text x="400" y="215" text-anchor="middle" font-family="Arial, sans-serif" font-size="42" fill="#ffffff">{$label}</text>
          <text x="400" y="270" text-anchor="middle" font-family="Arial, sans-serif" font-size="22" fill="#ffffff" opacity="0.85">SOFT-04 · Recurso reservable</text>
        </svg>
        SVG;
    }
}
