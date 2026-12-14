<?php

return [
    'title' => 'Politika kolačića',
    'last_updated' => 'Posljednje ažuriranje: 14. oktobra 2026.',
    'intro' => '',

    'sections' => [
        'introduction' => [
            'title' => '1. Uvod',
            'blocks' => [
                'Projekt RE-MIND posvećen je pružanju transparentnog, sigurnog i korisniku prilagođenog online iskustva. Ova Politika kolačića objašnjava šta su kolačići, kako se mogu koristiti na našoj web-stranici (https://remind-project.com) i kako posjetioci mogu upravljati svojim postavkama.',
                'Web-stranicom upravlja Brainster CBC Collective DOO Skopje, u ime konzorcija projekta RE-MIND.',
            ],
        ],
        'what_are' => [
            'title' => '2. Šta su kolačići?',
            'blocks' => [
                'Kolačići su male tekstualne datoteke koje se pohranjuju na vašem uređaju kada posjetite web-stranicu. Pomažu web-stranicama da ispravno funkcionišu, pamte određene postavke i, gdje je primjenjivo, pružaju informacije o tome kako posjetioci komuniciraju s online sadržajem.',
                'Neki kolačići su privremeni i nestaju kada zatvorite preglednik, dok drugi ostaju na vašem uređaju tokom određenog perioda.',
            ],
        ],
        'types' => [
            'title' => '3. Vrste kolačića',
            'blocks' => [
                'Ovisno o uslugama omogućenim na web-stranici RE-MIND, mogu se koristiti sljedeće kategorije kolačića:',
                ['heading' => 'Strogo neophodni kolačići'],
                'Ovi kolačići podržavaju osnovne funkcije web-stranice, kao što su navigacija, sigurnost i pamćenje postavki privatnosti. Ne zahtijevaju saglasnost kada su strogo neophodni za pružanje usluge koju je posjetilac zatražio.',
                ['heading' => 'Analitički kolačići'],
                'Analitički alati mogu se koristiti za razumijevanje načina na koji posjetioci komuniciraju s web-stranicom, uključujući koje stranice posjećuju i kako pristupaju sadržaju web-stranice. Ove informacije pomažu nam da procijenimo doseg aktivnosti projekta RE-MIND i unaprijedimo web-stranicu.',
                'Gdje analitički kolačići ili slične tehnologije zahtijevaju saglasnost, bit će aktivirani tek nakon što posjetilac da dozvolu.',
                ['heading' => 'Funkcionalni kolačići'],
                'Funkcionalni kolačići mogu pamtiti postavke, kao što je izbor jezika, ili podržavati dodatne funkcije web-stranice.',
                ['heading' => 'Kolačići trećih strana'],
                'Neke stranice mogu sadržavati ugrađeni sadržaj ili linkove na vanjske platforme, uključujući YouTube i društvene mreže. Ovi pružatelji usluga mogu koristiti vlastite kolačiće ili slične tehnologije, u skladu sa svojim politikama privatnosti.',
                'Nebitne tehnologije trećih strana koje zahtijevaju saglasnost ne bi trebale biti aktivirane prije dobivanja te saglasnosti.',
            ],
        ],
        'manage' => [
            'title' => '4. Upravljanje postavkama kolačića',
            'blocks' => [
                'Posjetioci mogu upravljati kolačićima ili ih brisati putem postavki svog preglednika. Većina preglednika omogućava korisnicima da blokiraju određene kolačiće, izbrišu pohranjene kolačiće ili primaju obavijesti kada se kolačići koriste.',
                'Gdje je na web-stranici dostupan alat za saglasnost za kolačiće, posjetioci ga također mogu koristiti za prihvatanje, odbijanje ili promjenu svojih postavki u vezi s nebitnim kolačićima.',
                'Onemogućavanje određenih kolačića može utjecati na neke funkcije web-stranice, ali bitan sadržaj bi trebao ostati dostupan.',
            ],
        ],
        'personal_data' => [
            'title' => '5. Lični podaci i privatnost',
            'blocks' => [
                'Gdje kolačići ili srodne tehnologije uključuju obradu ličnih podataka, takva obrada se provodi u skladu s primjenjivim zakonodavstvom o zaštiti podataka, uključujući Opću uredbu o zaštiti podataka (EU) 2016/679 (GDPR), gdje je primjenjivo.',
                'Za dodatne informacije o obradi ličnih podataka, pogledajte našu Politiku privatnosti.',
            ],
        ],
        'changes' => [
            'title' => '6. Izmjene ove politike',
            'blocks' => [
                'Ova Politika kolačića može se ažurirati kako bi odražavala promjene u funkcionalnostima web-stranice, tehnologijama ili primjenjivim zakonskim zahtjevima.',
                'Sva ažuriranja bit će objavljena na ovoj stranici, zajedno s datumom posljednje revizije.',
            ],
        ],
        'contact' => [
            'title' => '7. Kontakt',
            'blocks' => [
                'Za pitanja o ovoj Politici kolačića ili korištenju kolačića na web-stranici RE-MIND, obratite se projektnom timu putem kontakt podataka dostupnih na web-stranici.',
                'Projekt RE-MIND',
                'Broj projekta: 101255799',
                'Web-stranica: https://remind-project.com',
            ],
        ],
    ],

    'table' => [
        'title' => 'Kolačići i slične tehnologije koje se koriste na ovoj web-stranici',
        'intro' => 'Tabela u nastavku navodi svaki kolačić i stavku pohrane u pregledniku koje web-stranica RE-MIND postavlja ili čita. Dva analitička reda primjenjuju se samo dok je Google Analytics uključen za web-stranicu, i to tek nakon što prihvatite.',
        'columns' => ['name' => 'Naziv', 'provider' => 'Pružatelj', 'purpose' => 'Svrha', 'duration' => 'Trajanje', 'category' => 'Kategorija'],
        'first_party' => 'Prva strana',
        'third_party' => 'Treća strana',
        'cat_necessary' => 'Strogo neophodni',
        'cat_preferences' => 'Postavke',
        'cat_analytics' => 'Analitika',
        'session' => [
            'purpose' => 'Održava vašu posjetu povezanom sa serverom, na primjer kako bi obrasci i prijava administratora radili na siguran način.',
            'duration' => ':minutes minuta neaktivnosti',
        ],
        'xsrf' => [
            'purpose' => 'Štiti obrasce, kao što je prijava na bilten, od krivotvorenja zahtjeva među stranicama (cross-site request forgery).',
            'duration' => ':minutes minuta',
        ],
        'consent' => [
            'purpose' => 'Pamti jeste li prihvatili ili odbili analitiku. Pohranjuje se u lokalnoj pohrani vašeg preglednika, a ne kao kolačić, i koristi se samo kada je analitika uključena.',
            'duration' => 'Dok ne izbrišete podatke preglednika',
        ],
        'ga' => [
            'provider' => 'Google Analytics (Google LLC)',
            'purpose' => 'Razlikuje posjetioce kako bismo mogli brojati posjete i vidjeti koje se stranice čitaju. IP adrese su anonimizirane.',
            'duration' => '2 godine',
        ],
        'ga_id' => [
            'purpose' => 'Održava stanje analitičke sesije.',
            'duration' => '2 godine',
        ],
        'external_title' => 'Vanjske usluge koje ne postavljaju vlastite kolačiće',
        'external' => [
            'Google Fonts (fonts.googleapis.com, fonts.gstatic.com) isporučuje fontove web-stranice, a Font Awesome (cdnjs.cloudflare.com) isporučuje ikone. Vaš preglednik zahtijeva ove datoteke direktno od pružatelja, koji primaju vašu IP adresu; u tu svrhu ne postavljaju kolačiće.',
            'Videozapisi na stranici Press-paket ugrađeni su s youtube-nocookie.com u načinu rada s poboljšanom privatnošću. YouTube može pohraniti kolačiće ili slične podatke na vašem uređaju nakon što pritisnete reprodukciju, u skladu s Googleovom politikom privatnosti.',
            'Web-stranica ne koristi kolačiće za oglašavanje niti za praćenje putem društvenih mreža i ne pohranjuje jezični kolačić: jezik se preuzima iz web-adrese.',
        ],
    ],
];
