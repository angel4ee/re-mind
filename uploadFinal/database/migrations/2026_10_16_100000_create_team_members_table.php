<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('partner')->index();
            $table->string('name');
            $table->string('photo')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Seeded from the collage photos that used to be read from disk.
        // Dr Milica Solarević leads MEI (sort_order 0), ahead of Ivana Manevska.
        $folders = [
            'algebra' => ['Algebra University', ['Jovana Kepčija Pavlović']],
            'adm' => ['Archivio della Memoria (AdM)', ['Chiara Maiullari', 'Milena Iaffaldano', 'Sergio Pelliccioni']],
            'bmn' => ['Balkan Museum Network (BMN)', ['Aida Sarac Berbic', 'Aida Vezic', 'Azra Becevic Sarenkapa', 'Mia Babic']],
            'brainster' => ['Brainster', ['Aida Salketic', 'Marjan Icoski', 'Stefani Gievska']],
            'cwep' => ['CWEP', ['Group 35', 'Group 36', 'Group 37']],
            'mei' => ['Minds Europe (MEI)', ['Milica Solarevic', 'Ivana Manevska', 'Miroslav Vujicic', 'Sanja Kovacic', 'Tatjana Pivac', 'Ugljesa Stankov', 'Vanja Pavlukovic']],
            'mov' => ['Museum of Vojvodina (MoV)', ['Aleksandra Stefanov', 'Biljana Juribasic', 'Carna Milinkovic', 'Sladjana Velendecic', 'Tatjana Ljubojevic', 'Tatjana Milosavljevic', 'Zlatka Vislavski Munkaci']],
            'nimb' => ['National Institution Institute and Museum Bitola (NIMB)', ['Evgenij Litovski', 'Irena Ruzin', 'Jove Pargovski']],
            'spac' => ['SPAC-Scuola nazionale del patrimonio  e delle attività culturali', ['Daniela Talamo', 'Flavia Parisi', 'Marta Samek Lodovici', 'Marzia Piccininno']],
            'tmnt' => ['TMNT', ['Dominik Grimm', 'Katarina Ivanisin Kardum', 'Kosjenka Laszlo Klemar', 'Markita Franulic']],
            'koda' => ['ZAVOD KODA', ['Filip Soln', 'Zia Perko Rogelj']],
        ];

        $now = now();
        $rows = [];

        foreach ($folders as $partner => [$folder, $files]) {
            foreach ($files as $i => $file) {
                $rows[] = [
                    'partner' => $partner,
                    'name' => $file === 'Milica Solarevic' ? 'Milica Solarević' : $file,
                    'photo' => 'images/CollageSponsorPhotos/Collage Photos/'.$folder.'/'.$file.'.png',
                    'sort_order' => $i,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('team_members')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
