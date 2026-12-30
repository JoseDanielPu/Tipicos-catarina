<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Envio extends Model
{
    use HasFactory;

    protected $fillable = ['venta_id', 'no_guia', 'estado', 'fecha'];

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    // ¿Lo guardado es un link (empieza con http:// o https://)?
    public function getEsLinkAttribute(): bool
    {
        return (bool) preg_match('#^https?://#i', (string) $this->no_guia);
    }

    // Número que se muestra en pantalla (el final del link, o el número tal cual)
    public function getGuiaCortaAttribute(): ?string
    {
        if (!$this->no_guia) {
            return null;
        }

        if (!$this->es_link) {
            return $this->no_guia;
        }

        $partes = parse_url($this->no_guia);

        // Si el número viene como parámetro (?guia=XXXX), toma el último
        if (!empty($partes['query'])) {
            parse_str($partes['query'], $params);
            $ultimo = end($params);
            if (is_string($ultimo) && $ultimo !== '') {
                return $ultimo;
            }
        }

        // Si no, toma el último tramo de la dirección (/rastreo/XXXX)
        $ruta = trim($partes['path'] ?? '', '/');

        return $ruta !== '' ? basename($ruta) : $this->no_guia;
    }
}