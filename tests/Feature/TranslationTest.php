<?php

namespace Tests\Feature;

use App\Support\Totals;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class TranslationTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * Swahili is the first language, so no English sentence may be left over.
     */
    public function test_every_text_has_a_swahili_translation(): void
    {
        $swahili = json_decode(File::get(lang_path('sw.json')), true, flags: JSON_THROW_ON_ERROR);
        $texts = collect([config('site.tagline'), config('site.description'), config('site.organisation'), 'People'])
            ->merge(config('site.perks'))
            ->merge(collect(config('site.nav'))->pluck(3))
            ->merge(collect(config('site.words'))->flatten())
            ->merge(array_keys(Totals::all()));

        foreach ([...File::allFiles(app_path()), ...File::allFiles(resource_path('views'))] as $file) {
            preg_match_all("/(?:__|trans_choice)\\('((?:[^'\\\\]|\\\\.)*)'/", $file->getContents(), $found);
            $texts = $texts->merge(array_map(fn (string $text) => str_replace("\\'", "'", $text), $found[1]));
        }

        $missing = $texts->filter()->unique()->reject(fn (string $text) => array_key_exists($text, $swahili))->values()->all();

        $this->assertSame([], $missing);
    }
}
