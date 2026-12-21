<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The services of the old site, without prices. The workshop changes them on the admin page.
     */
    public function up(): void
    {
        foreach (['Engine oil change', 'Gearbox oil change', 'Brake pads change', 'Puncture repair', 'Tyre change'] as $position => $name) {
            DB::table('services')->insert(['name' => $name, 'position' => $position, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        }

        DB::table('settings')->insert([['name' => 'days', 'value' => '6,0'], ['name' => 'per_time', 'value' => '3']]);
    }

    public function down(): void
    {
        DB::table('settings')->whereIn('name', ['days', 'per_time'])->delete();
    }
};
