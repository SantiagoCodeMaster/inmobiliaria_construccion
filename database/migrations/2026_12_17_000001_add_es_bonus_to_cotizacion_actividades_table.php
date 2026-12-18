<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Marca los ítems de bono de bienvenida dentro de las personalizaciones
     * para poder recalcularlos y conservarlos automáticamente.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('cotizacion_actividades', 'es_bonus')) {
            Schema::table('cotizacion_actividades', function (Blueprint $table) {
                $table->boolean('es_bonus')->default(false)->after('es_adicional');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('cotizacion_actividades', 'es_bonus')) {
            Schema::table('cotizacion_actividades', function (Blueprint $table) {
                $table->dropColumn('es_bonus');
            });
        }
    }
};
