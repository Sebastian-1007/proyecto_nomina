<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    use HasFactory;

    protected $table = 'horarios';
    
    protected $fillable = [
        'periodo_id', 
        'maestro_id', 
        'materia_nombre', // ✅ CAMPO AGREGADO
        'grupo', 
        'aula',
        'dia', 
        'horario',
        'total_horas_semana'
    ];
    
    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($horario) {
            // Calcular total de horas por semana para este maestro y periodo
            if ($horario->maestro_id && $horario->periodo_id) {
                $totalHorasSemana = self::where('maestro_id', $horario->maestro_id)
                    ->where('periodo_id', $horario->periodo_id)
                    ->count(); // Cada registro es 1 hora
                $horario->total_horas_semana = $totalHorasSemana + 1;
            }
        });
        
        // Actualizar total_horas_semana cuando se elimina un horario
        static::deleted(function ($horario) {
            $totalHorasSemana = self::where('maestro_id', $horario->maestro_id)
                ->where('periodo_id', $horario->periodo_id)
                ->count();
                
            // Actualizar todos los registros del mismo maestro y periodo
            self::where('maestro_id', $horario->maestro_id)
                ->where('periodo_id', $horario->periodo_id)
                ->update(['total_horas_semana' => $totalHorasSemana]);
        });
    }
    
    public function periodo()
    {
        return $this->belongsTo(Periodo::class);
    }
    
    public function maestro()
    {
        return $this->belongsTo(Maestro::class);
    }
    
    // Método para obtener el total de horas por semana
    public function getTotalHorasSemanaAttribute()
    {
        return self::where('maestro_id', $this->maestro_id)
            ->where('periodo_id', $this->periodo_id)
            ->count();
    }
    
    // Método para obtener la hora de inicio desde el campo horario
    public function getHoraInicioAttribute()
    {
        return explode('-', $this->horario)[0] . ':00';
    }
    
    // Método para obtener la hora de fin desde el campo horario
    public function getHoraFinAttribute()
    {
        return explode('-', $this->horario)[1] . ':00';
    }
    
    // ✅ NUEVO: Método para obtener las horas por día
    public function getHorasPorDiaAttribute()
    {
        return self::where('maestro_id', $this->maestro_id)
            ->where('periodo_id', $this->periodo_id)
            ->selectRaw('dia, COUNT(*) as horas')
            ->groupBy('dia')
            ->pluck('horas', 'dia')
            ->toArray();
    }
}