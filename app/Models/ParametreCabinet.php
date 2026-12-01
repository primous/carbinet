<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

class ParametreCabinet extends Model
{
    use HasFactory;

    public const CACHE_KEY = 'cabinet.parametres.map';

    protected $table = 'parametres_cabinet';

    protected $fillable = [
        'cle',
        'valeur',
        'groupe',
    ];

    public static function getValue(string $cle, ?string $default = null): ?string
    {
        try {
            $map = self::allMap();

            return $map[$cle] ?? $default;
        } catch (Throwable) {
            return $default;
        }
    }

    /**
     * @return array<string, ?string>
     */
    public static function allMap(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function (): array {
            return self::query()->pluck('valeur', 'cle')->all();
        });
    }
}
