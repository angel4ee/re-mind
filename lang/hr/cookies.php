<?php

return [
    'title' => 'Politika kolačića',
    'last_updated' => 'Posljednje ažuriranje: 14. listopada 2026.',
    'intro' => '',

    'sections' => [
        'introduction' => [
            'title' => '1. Uvod',
            'blocks' => [
                'Projekt RE-MIND predan je pružanju transparentnog, sigurnog i korisnicima prilagođenog mrežnog iskustva. Ova Politika kolačića objašnjava što su kolačići, kako se mogu upotrebljavati na našoj mrežnoj stranici (https://remind-project.com) te kako posjetitelji mogu upravljati svojim postavkama.',
                'Mrežnom stranicom upravlja Brainster CBC Collective DOO Skoplje, u ime konzorcija projekta RE-MIND.',
            ],
        ],
        'what_are' => [
            'title' => '2. Što su kolačići?',
            'blocks' => [
                'Kolačići su male tekstualne datoteke koje se pohranjuju na vaš uređaj kada posjetite mrežnu stranicu. Oni pomažu mrežnim stranicama da ispravno funkcioniraju, pamte određene postavke i, gdje je primjenjivo, pružaju informacije o načinu na koji posjetitelji stupaju u interakciju s mrežnim sadržajem.',
                'Neki su kolačići privremeni i nestaju kada zatvorite preglednik, dok drugi ostaju na vašem uređaju određeno vrijeme.',
            ],
        ],
        'types' => [
            'title' => '3. Vrste kolačića',
            'blocks' => [
                'Ovisno o uslugama omogućenima na mrežnoj stranici projekta RE-MIND, mogu se upotrebljavati sljedeće kategorije kolačića:',
                ['heading' => 'Nužni kolačići'],
                'Ovi kolačići podupiru osnovne funkcije mrežne stranice, kao što su navigacija, sigurnost i pamćenje postavki privatnosti. Za njih nije potrebna privola kada su strogo nužni za pružanje usluge koju je zatražio posjetitelj.',
                ['heading' => 'Analitički kolačići'],
                'Analitički alati mogu se upotrebljavati za razumijevanje načina na koji posjetitelji koriste mrežnu stranicu, uključujući koje se stranice posjećuju i kako se pristupa sadržaju stranice. Te nam informacije pomažu procijeniti doseg aktivnosti projekta RE-MIND i poboljšati mrežnu stranicu.',
                'Kada analitički kolačići ili slične tehnologije zahtijevaju privolu, aktivirat će se tek nakon što posjetitelj da dopuštenje.',
                ['heading' => 'Funkcionalni kolačići'],
                'Funkcionalni kolačići mogu pamtiti postavke, poput odabira jezika, ili podupirati dodatne značajke mrežne stranice.',
                ['heading' => 'Kolačići trećih strana'],
                'Neke stranice mogu sadržavati ugrađeni sadržaj ili poveznice na vanjske platforme, uključujući YouTube i usluge društvenih mreža. Ti pružatelji usluga mogu upotrebljavati vlastite kolačiće ili slične tehnologije, u skladu sa svojim politikama privatnosti.',
                'Neobvezne tehnologije trećih strana koje zahtijevaju privolu ne smiju se aktivirati prije nego što se ta privola pribavi.',
            ],
        ],
        'manage' => [
            'title' => '4. Upravljanje postavkama kolačića',
            'blocks' => [
                'Posjetitelji mogu upravljati kolačićima ili ih izbrisati putem postavki svojeg preglednika. Većina preglednika korisnicima omogućuje blokiranje određenih kolačića, brisanje pohranjenih kolačića ili primanje obavijesti kada se kolačići upotrebljavaju.',
                'Kada je na mrežnoj stranici dostupan alat za upravljanje privolom za kolačiće, posjetitelji ga također mogu upotrijebiti za prihvaćanje, odbijanje ili promjenu svojih postavki u vezi s neobveznim kolačićima.',
                'Onemogućavanje određenih kolačića može utjecati na pojedine značajke mrežne stranice, no osnovni sadržaj trebao bi ostati dostupan.',
            ],
        ],
        'personal_data' => [
            'title' => '5. Osobni podaci i privatnost',
            'blocks' => [
                'Kada kolačići ili povezane tehnologije uključuju obradu osobnih podataka, takva se obrada provodi u skladu s mjerodavnim zakonodavstvom o zaštiti podataka, uključujući Opću uredbu o zaštiti podataka (EU) 2016/679 (GDPR), gdje je to primjenjivo.',
                'Dodatne informacije o obradi osobnih podataka potražite u našoj Politici privatnosti.',
            ],
        ],
        'changes' => [
            'title' => '6. Izmjene ove Politike',
            'blocks' => [
                'Ova se Politika kolačića može ažurirati radi usklađivanja s promjenama u funkcionalnosti mrežne stranice, tehnologijama ili mjerodavnim zakonskim zahtjevima.',
                'Sva će ažuriranja biti objavljena na ovoj stranici zajedno s datumom posljednje revizije.',
            ],
        ],
        'contact' => [
            'title' => '7. Kontakt',
            'blocks' => [
                'Za pitanja o ovoj Politici kolačića ili uporabi kolačića na mrežnoj stranici projekta RE-MIND obratite se projektnom timu putem podataka za kontakt navedenih na mrežnoj stranici.',
                'Projekt RE-MIND',
                'Broj projekta: 101255799',
                'Mrežna stranica: https://remind-project.com',
            ],
        ],
    ],

    'table' => [
        'title' => 'Kolačići i slične tehnologije koje se upotrebljavaju na ovoj mrežnoj stranici',
        'intro' => 'Tablica u nastavku navodi svaki kolačić i stavku pohrane preglednika koju mrežna stranica projekta RE-MIND postavlja ili očitava. Dva analitička retka primjenjuju se samo dok je na stranici uključen Google Analytics i tek nakon što ih prihvatite.',
        'columns' => ['name' => 'Naziv', 'provider' => 'Pružatelj', 'purpose' => 'Svrha', 'duration' => 'Trajanje', 'category' => 'Kategorija'],
        'first_party' => 'Prva strana',
        'third_party' => 'Treća strana',
        'cat_necessary' => 'Strogo nužni',
        'cat_preferences' => 'Postavke',
        'cat_analytics' => 'Analitika',
        'session' => [
            'purpose' => 'Održava vaš posjet povezanim s poslužiteljem, na primjer kako bi obrasci i prijava administratora radili sigurno.',
            'duration' => ':minutes minuta neaktivnosti',
        ],
        'xsrf' => [
            'purpose' => 'Štiti obrasce, poput prijave na newsletter, od krivotvorenja zahtjeva s drugih stranica (CSRF).',
            'duration' => ':minutes minuta',
        ],
        'consent' => [
            'purpose' => 'Pamti jeste li prihvatili ili odbili analitiku. Pohranjuje se u lokalnoj pohrani vašeg preglednika, ne kao kolačić, i koristi se samo kada je analitika uključena.',
            'duration' => 'Dok ne izbrišete podatke preglednika',
        ],
        'ga' => [
            'provider' => 'Google Analytics (Google LLC)',
            'purpose' => 'Razlikuje posjetitelje kako bismo mogli brojati posjete i vidjeti koje se stranice čitaju. IP adrese su anonimizirane.',
            'duration' => '2 godine',
        ],
        'ga_id' => [
            'purpose' => 'Održava stanje analitičke sesije.',
            'duration' => '2 godine',
        ],
        'external_title' => 'Vanjske usluge koje ne postavljaju vlastite kolačiće',
        'external' => [
            'Google Fonts (fonts.googleapis.com, fonts.gstatic.com) isporučuje fontove mrežne stranice, a Font Awesome (cdnjs.cloudflare.com) isporučuje ikone. Vaš preglednik izravno zahtijeva te datoteke od pružatelja usluga, koji primaju vašu IP adresu; oni u tu svrhu ne postavljaju kolačiće.',
            'Videozapisi na stranici Medijski paket ugrađeni su s adrese youtube-nocookie.com u načinu rada s poboljšanom privatnošću. YouTube može pohraniti kolačiće ili slične podatke na vaš uređaj nakon što pritisnete gumb za reprodukciju, u skladu s Googleovom politikom privatnosti.',
            'Mrežna stranica ne upotrebljava oglašivačke kolačiće ni kolačiće za praćenje na društvenim mrežama te ne pohranjuje jezični kolačić: jezik se preuzima iz mrežne adrese.',
        ],
    ],
];
