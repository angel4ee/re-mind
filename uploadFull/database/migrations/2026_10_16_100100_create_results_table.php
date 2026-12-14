<?php

use App\Models\Result;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('description')->nullable();
            $table->string('image')->nullable();
            $table->json('link')->nullable();
            $table->string('file')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        // First result: the completed Mindful Museum Blueprint, in every locale.
        $result = new Result(['sort_order' => 0, 'is_published' => true, 'image' => 'images/resultsIcon/Mindful Museums Model.png']);

        foreach (array_keys(config('locales')) as $locale) {
            $result->setTranslation('title', $locale, mb_convert_case(trans('blueprint.title', [], $locale), MB_CASE_TITLE));
            $result->setTranslation('description', $locale, trans('blueprint.intro', [], $locale)[0]);
            $result->setTranslation('link', $locale, '/'.$locale.'/results/mindful-museum-blueprint');
        }

        $result->save();
    }

    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};
