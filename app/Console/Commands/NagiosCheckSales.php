<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SalesData;
use App\Models\StoreWebsite;

class NagiosCheckSales extends Command
{
    protected $signature = 'nagios:check-sales';
    protected $description = 'Comando para verificar las ventas por horas para Nagios';

    public function handle()
    {
        try {
            $violations = [];

            // Obtener todos los registros únicos que no sean store_id = 1 (Península y Baleares)
            $salesData = SalesData::where('store_id', '!=', 1)
                ->select('hora', 'pedidos_minimos', 'store_id', 'app')
                ->groupBy('hora', 'pedidos_minimos', 'store_id', 'app')
                ->get();

            foreach ($salesData as $sale) {
                // Obtener el valor de referencia de Península (store_id = 1) para la MISMA HORA y MISMO APP
                $referenceValue = SalesData::where('store_id', 1)
                    ->where('app', $sale->app)      // Mismo app
                    ->where('hora', $sale->hora)    // Misma hora
                    ->first();

                if (!$referenceValue) {
                    continue; // Si no hay valor de referencia para esta combinación, saltarlo
                }

                $referenceThreshold = $referenceValue->pedidos_minimos / 2;

                // Solo mostrar los que están IGUALES o MAYORES al threshold (que NO cumplen la condición)
                if ($sale->pedidos_minimos >= $referenceThreshold) {
                    // Mapear store_id a código de store manualmente
                    $storeMapping = [
                        1 => 'es',
                        2 => 'pt', 
                        3 => 'it',
                        4 => 'fr',
                        5 => 'ea',
                        6 => 'ic',
                        7 => 'fr',  
                        9 => 'it',  
                        11 => 'ea' 
                    ];
                    
                    $storeCode = $storeMapping[$sale->store_id] ?? 'unknown';
                    $appText = $sale->app == 0 ? 'app=0' : 'app=1';
                    
                    $violations[] = "store {$storeCode}, {$appText}, hora = {$sale->hora}, valor = {$sale->pedidos_minimos}";
                }
            }

            if (empty($violations)) {
                $this->info("OK - No hay incidencias en ventas por horas");
                return 0; // OK
            }

            // Construir la salida para Nagios
            $output = "WARNING - Incidencia ventas horas | " . implode(' | ', $violations);
            
            $this->info($output);
            return 1; // WARNING

        } catch (\Exception $e) {
            $this->error("UNKNOWN - Error en el proceso: " . $e->getMessage());
            return 3; // UNKNOWN
        }
    }
}