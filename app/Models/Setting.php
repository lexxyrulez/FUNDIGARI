<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'value'])]
class Setting extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'name';

    protected $keyType = 'string';

    public static function read(string $name): ?string
    {
        return self::query()->find($name)?->value;
    }

    public static function write(string $name, ?string $value): void
    {
        self::query()->updateOrCreate(['name' => $name], ['value' => $value]);
    }
}
