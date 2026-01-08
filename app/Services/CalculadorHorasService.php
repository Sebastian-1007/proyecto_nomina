<?php

namespace App\Services;

use App\Models\Horario;
use App\Models\Maestro;

class CalculadorHorasService
{
    public function calcularHorasMaestro($maestroId, $periodoId)
    {
        $horarios = Horario::where('maestro_id', $maestroId)
            ->where('periodo_id', $periodoId)
            ->get();

        $resultado = [
            'Lunes' => ['horas' => 0, 'clases' => []],
            'Martes' => ['horas' => 0, 'clases' => []],
            'Miercoles' => ['horas' => 0, 'clases' => []],
            'Jueves' => ['horas' => 0, 'clases' => []],
            'Viernes' => ['horas' => 0, 'clases' => []],
            'total_horas_semanales' => 0,
        ];

        foreach ($horarios as $horario) {
            $dia = $horario->dia;
            // Cada horario cuenta como 1 hora
            $resultado[$dia]['horas'] += 1;
            $resultado[$dia]['clases'][] = [
                'materia' => $horario->materia_nombre, // ✅ USAR materia_nombre
                'horario' => $horario->horario, // Ejemplo: "9-10"
                'aula' => $horario->aula,
                'grupo' => $horario->grupo,
                'duracion' => 1 // Cada clase es de 1 hora
            ];
            
            $resultado['total_horas_semanales'] += 1;
        }

        return $resultado;
    }

    public function obtenerHorarioCompleto($maestroId, $periodoId)
    {
        return Horario::with(['periodo'])
            ->where('maestro_id', $maestroId)
            ->where('periodo_id', $periodoId)
            ->orderByRaw("FIELD(dia, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes')")
            ->orderBy('horario')
            ->get()
            ->groupBy('dia');
    }

    // ✅ NUEVO MÉTODO: Para obtener estadísticas detalladas
    public function obtenerEstadisticasMaestro($maestroId, $periodoId)
    {
        $horarios = Horario::where('maestro_id', $maestroId)
            ->where('periodo_id', $periodoId)
            ->get();

        $estadisticas = [
            'total_horas' => $horarios->count(), // Cada registro es 1 hora
            'total_clases' => $horarios->count(),
            'materias_dictadas' => $horarios->groupBy('materia_nombre')->count(), // ✅ USAR materia_nombre
            'horas_por_dia' => $horarios->groupBy('dia')->map->count(),
            'horas_por_materia' => $horarios->groupBy('materia_nombre')->map->count() // ✅ USAR materia_nombre
        ];

        return $estadisticas;
    }

    // ✅ MÉTODO ACTUALIZADO: Para calcular resumen simple de horas
    public function calcularResumenHoras($maestroId, $periodoId)
    {
        $horarios = Horario::where('maestro_id', $maestroId)
            ->where('periodo_id', $periodoId)
            ->get();

        $horasPorDia = [
            'Lunes' => 0,
            'Martes' => 0,
            'Miercoles' => 0,
            'Jueves' => 0,
            'Viernes' => 0
        ];

        foreach ($horarios as $horario) {
            $horasPorDia[$horario->dia]++;
        }

        return [
            'total_horas' => $horarios->count(),
            'horas_por_dia' => $horasPorDia,
            'total_materias' => $horarios->groupBy('materia_nombre')->count() // ✅ USAR materia_nombre
        ];
    }
}