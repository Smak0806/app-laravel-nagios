<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SalesData;
use Illuminate\Support\Facades\Storage;

class SalesDataSeeder extends Seeder
{
    public function run()
    {
        // Leer el archivo CSV
        $csvPath = database_path('seeders/datos.csv');
        
        if (!file_exists($csvPath)) {
            $this->command->error("Archivo CSV no encontrado en: {$csvPath}");
            return;
        }

        // Leer archivo línea por línea y parsear manualmente
        $csvContent = file_get_contents($csvPath);
        $lines = explode("\n", $csvContent);
        
        // Remover header
        array_shift($lines);
        
        $imported = 0;
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            
            // Separar por punto y coma
            $data = explode(';', $line);
            
            if (count($data) >= 4) {
                try {
                    SalesData::create([
                        'hora' => (int)trim($data[0]),
                        'pedidos_minimos' => (float)trim($data[1]),
                        'store_id' => (int)trim($data[2]),
                        'app' => (int)trim($data[3]),
                    ]);
                    $imported++;
                } catch (\Exception $e) {
                    $this->command->error("Error importando línea: $line - " . $e->getMessage());
                }
            }
        }

        $this->command->info("Datos del CSV importados exitosamente: $imported registros");
    }
}