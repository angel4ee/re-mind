<?php

return [
    'title' => 'Politika kolačića',
    'last_updated' => 'Zadnje ažuriranje: 14. listopada 2026.',
    'intro' => '',

    'sections' => [
        'introduction' => [
            'title' => '1. Uvod',
            'blocks' => [
                'Projekt RE-MIND posvećen je pružanju transparentnog, sigurnog i korisnicima prilagođenog online iskustva. Ova Politika kolačića objašnjava što su kolačići, kako se mogu upotrebljavati na našoj web-stranici (https://remind-project.com) i kako posjetitelji mogu upravljati svojim postavkama.',
                'Web-stranicom upravlja Brainster CBC Collective DOO Skopje u ime konzorcija projekta RE-MIND.',
            ],
        ],
        'what_are' => [
            'title' => '2. Što su kolačići?',
            'blocks' => [
                'Kolačići su male tekstualne datoteke koje se pohranjuju na vašem uređaju prilikom posjeta web-stranici. Pomažu web-stranicama da ispravno funkcioniraju, pamte određene postavke i, prema potrebi, pružaju informacije o tome kako posjetitelji komuniciraju s online sadržajem.',
                'Neki su kolačići privremeni i nestaju kada zatvorite preglednik, dok drugi ostaju na vašem uređaju tijekom određenog razdoblja.',
            ],
        ],
        'types' => [
            'title' => '3. Vrste kolačića',
            'blocks' => [
                'Ovisno o uslugama omogućenima na web-stranici RE-MIND, mogu se upotrebljavati sljedeće kategorije kolačića:',
                ['heading' => 'Nužni kolačići'],
                'Ovi kolačići podupiru ključne funkcije web-stranice, kao što su navigacija, sigurnost i pamćenje postavki privatnosti. Ne zahtijevaju privolu ako su nužni za pružanje usluge koju je posjetitelj zatražio.',
                ['heading' => 'Analitički kolačići'],
                'Analitički alati mogu se upotrebljavati kako bi se razumjelo kako posjetitelji koriste web-stranicu, uključujući koje se stranice posjećuju i kako se pristupa sadržaju. Te informacije pomažu nam procijeniti doseg aktivnosti projekta RE-MIND i poboljšati web-stranicu.',
                'Ako analitički kolačići ili slične tehnologije zahtijevaju privolu, aktivirat će se tek nakon što posjetitelj da dopuštenje.',
                ['heading' => 'Funkcionalni kolačići'],
                'Funkcionalni kolačići mogu pamtiti postavke, kao što je odabir jezika, ili podupirati dodatne značajke web-stranice.',
                ['heading' => 'Kolačići trećih strana'],
                'Neke stranice mogu sadržavati ugrađeni sadržaj ili poveznice na vanjske platforme, uključujući YouTube i društvene mreže. Ti pružatelji usluga mogu upotrebljavati vlastite kolačiće ili slične tehnologije, u skladu sa svojim politikama privatnosti.',
                'Nenužne tehnologije trećih strana koje zahtijevaju privolu ne bi se smjele aktivirati prije nego što se privola dobije.',
            ],
        ],
        'manage' => [
            'title' => '4. Upravljanje postavkama kolačića',
            'blocks' => [
                'Posjetitelji mogu upravljati kolačićima ili ih brisati putem postavki svog preglednika. Većina preglednika omogućuje korisnicima blokiranje određenih kolačića, brisanje pohranjenih kolačića ili primanje obavijesti kada se kolačići upotrebljavaju.',
                'Ako je na web-stranici dostupan alat za privolu za kolačiće, posjetitelji ga mogu upotrijebiti i za prihvaćanje, odbijanje ili promjenu svojih postavki u pogledu nenužnih kolačića.',
                'Onemogućavanje određenih kolačića može utjecati na neke značajke web-stranice, no ključni sadržaj trebao bi ostati dostupan.',
            ],
        ],
        'personal_data' => [
            'title' => '5. Osobni podaci i privatnost',
            'blocks' => [
                'Ako kolačići ili srodne tehnologije uključuju obradu osobnih podataka, takva se obrada provodi u skladu s primjenjivim propisima o zaštiti podataka, uključujući Opću uredbu o zaštiti podataka (EU) 2016/679 (GDPR), ako je primjenjiva.',
                'Dodatne informacije o obradi osobnih podataka potražite u našoj Politici privatnosti.',
            ],
        ],
        'changes' => [
            'title' => '6. Izmjene ove politike',
            'blocks' => [
                'Ova Politika kolačića može se ažurirati kako bi odražavala promjene u funkcionalnosti web-stranice, tehnologijama ili primjenjivim pravnim zahtjevima.',
                'Sva ažuriranja bit će objavljena na ovoj stranici, zajedno s datumom posljednje revizije.',
            ],
        ],
        'contact' => [
            'title' => '7. Kontakt',
            'blocks' => [
                'Za pitanja o ovoj Politici kolačića ili upotrebi kolačića na web-stranici RE-MIND obratite se projektnom timu putem kontaktnih podataka navedenih na web-stranici.',
                'Projekt RE-MIND',
                'Broj projekta: 101255799',
                'Web-stranica: https://remind-project.com',
            ],
        ],
    ],

    'table' => [
        'title' => 'Kolačići i slične tehnologije koji se koriste na ovoj web-stranici',
        'intro' => 'Tablica u nastavku navodi svaki kolačić i stavku pohrane u pregledniku koju web-stranica RE-MIND postavlja ili čita. Dva retka o analitici vrijede samo dok je Google Analytics uključen na stranici i tek nakon što prihvatite.',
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
            'Google Fonts (fonts.googleapis.com, fonts.gstatic.com) isporučuje fontove web-stranice, a Font Awesome (cdnjs.cloudflare.com) ikone. Vaš preglednik ove datoteke traži izravno od pružatelja, koji primaju vašu IP adresu; u tu svrhu ne postavljaju kolačiće.',
            'Videozapisi na stranici Media Kit ugrađeni su s youtube-nocookie.com u načinu pojačane privatnosti. YouTube može pohraniti kolačiće ili slične podatke na vaš uređaj nakon što pokrenete reprodukciju, u skladu s Googleovom politikom privatnosti.',
            'Web-stranica ne koristi oglasne kolačiće niti kolačiće za praćenje društvenih mreža i ne pohranjuje kolačić jezika: jezik se preuzima iz web-adrese.',
        ],
    ],
];
