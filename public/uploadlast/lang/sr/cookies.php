<?php

return [
    'title' => 'Politika kolačića',
    'last_updated' => 'Poslednje ažuriranje: 14. oktobar 2026.',
    'intro' => '',

    'sections' => [
        'introduction' => [
            'title' => '1. Uvod',
            'blocks' => [
                'Projekat RE-MIND posvećen je pružanju transparentnog, bezbednog i korisnicima prilagođenog onlajn iskustva. Ova Politika kolačića objašnjava šta su kolačići, kako se mogu koristiti na našem veb-sajtu (https://remind-project.com) i kako posetioci mogu upravljati svojim podešavanjima.',
                'Veb-sajtom upravlja Brainster CBC Collective DOO Skopje, u ime konzorcijuma projekta RE-MIND.',
            ],
        ],
        'what_are' => [
            'title' => '2. Šta su kolačići?',
            'blocks' => [
                'Kolačići su male tekstualne datoteke koje se čuvaju na vašem uređaju kada posetite veb-sajt. Oni pomažu da veb-sajtovi pravilno funkcionišu, pamte određena podešavanja i, tamo gde je primenjivo, pružaju informacije o tome kako posetioci komuniciraju sa onlajn sadržajem.',
                'Neki kolačići su privremeni i nestaju kada zatvorite pregledač, dok drugi ostaju na vašem uređaju tokom određenog perioda.',
            ],
        ],
        'types' => [
            'title' => '3. Vrste kolačića',
            'blocks' => [
                'U zavisnosti od usluga omogućenih na veb-sajtu RE-MIND, mogu se koristiti sledeće kategorije kolačića:',
                ['heading' => 'Strogo neophodni kolačići'],
                'Ovi kolačići podržavaju osnovne funkcije veb-sajta, kao što su navigacija, bezbednost i pamćenje podešavanja privatnosti. Ne zahtevaju saglasnost kada su strogo neophodni za pružanje usluge koju je posetilac zatražio.',
                ['heading' => 'Analitički kolačići'],
                'Analitički alati mogu se koristiti da bi se razumelo kako posetioci komuniciraju sa veb-sajtom, uključujući koje stranice se posećuju i kako se pristupa sadržaju veb-sajta. Ove informacije nam pomažu da procenimo doseg aktivnosti projekta RE-MIND i unapredimo veb-sajt.',
                'Kada analitički kolačići ili slične tehnologije zahtevaju saglasnost, biće aktivirani tek nakon što posetilac da dozvolu.',
                ['heading' => 'Funkcionalni kolačići'],
                'Funkcionalni kolačići mogu pamtiti podešavanja, kao što je izbor jezika, ili podržavati dodatne funkcije veb-sajta.',
                ['heading' => 'Kolačići trećih strana'],
                'Neke stranice mogu sadržati ugrađeni sadržaj ili linkove ka spoljnim platformama, uključujući YouTube i društvene mreže. Ovi provajderi mogu koristiti sopstvene kolačiće ili slične tehnologije, u skladu sa svojim politikama privatnosti.',
                'Nebitne tehnologije trećih strana koje zahtevaju saglasnost ne bi trebalo da se aktiviraju pre nego što se ta saglasnost pribavi.',
            ],
        ],
        'manage' => [
            'title' => '4. Upravljanje podešavanjima kolačića',
            'blocks' => [
                'Posetioci mogu upravljati kolačićima ili ih brisati putem podešavanja svog pregledača. Većina pregledača omogućava korisnicima da blokiraju određene kolačiće, obrišu sačuvane kolačiće ili primaju obaveštenja kada se kolačići koriste.',
                'Tamo gde je na veb-sajtu dostupan alat za saglasnost za kolačiće, posetioci ga mogu koristiti i da prihvate, odbiju ili promene svoja podešavanja u vezi sa nebitnim kolačićima.',
                'Onemogućavanje određenih kolačića može uticati na neke funkcije veb-sajta, ali bi osnovni sadržaj trebalo da ostane dostupan.',
            ],
        ],
        'personal_data' => [
            'title' => '5. Lični podaci i privatnost',
            'blocks' => [
                'Kada kolačići ili srodne tehnologije uključuju obradu ličnih podataka, takva obrada se vrši u skladu sa važećim propisima o zaštiti podataka, uključujući Opštu uredbu o zaštiti podataka (EU) 2016/679 (GDPR), gde je primenjivo.',
                'Za više informacija o obradi ličnih podataka, pogledajte našu Politiku privatnosti.',
            ],
        ],
        'changes' => [
            'title' => '6. Izmene ove politike',
            'blocks' => [
                'Ova Politika kolačića može biti ažurirana kako bi odražavala promene u funkcionalnosti veb-sajta, tehnologijama ili važećim zakonskim zahtevima.',
                'Sva ažuriranja biće objavljena na ovoj stranici, zajedno sa datumom poslednje revizije.',
            ],
        ],
        'contact' => [
            'title' => '7. Kontakt',
            'blocks' => [
                'Za pitanja o ovoj Politici kolačića ili o upotrebi kolačića na veb-sajtu RE-MIND, obratite se projektnom timu putem kontakt informacija navedenih na veb-sajtu.',
                'Projekat RE-MIND',
                'Broj projekta: 101255799',
                'Veb-sajt: https://remind-project.com',
            ],
        ],
    ],

    'table' => [
        'title' => 'Kolačići i slične tehnologije koje se koriste na ovom veb-sajtu',
        'intro' => 'Tabela ispod navodi svaki kolačić i stavku skladištenja u pregledaču koju veb-sajt RE-MIND postavlja ili čita. Dva reda o analitici važe samo dok je Google Analytics uključen na sajtu i tek nakon što prihvatite.',
        'columns' => ['name' => 'Naziv', 'provider' => 'Pružalac', 'purpose' => 'Svrha', 'duration' => 'Trajanje', 'category' => 'Kategorija'],
        'first_party' => 'Prva strana',
        'third_party' => 'Treća strana',
        'cat_necessary' => 'Strogo neophodni',
        'cat_preferences' => 'Podešavanja',
        'cat_analytics' => 'Analitika',
        'session' => [
            'purpose' => 'Održava vašu posetu povezanom sa serverom, na primer da obrasci i prijava administratora rade bezbedno.',
            'duration' => ':minutes minuta neaktivnosti',
        ],
        'xsrf' => [
            'purpose' => 'Štiti obrasce, poput prijave na newsletter, od falsifikovanja zahteva sa drugih sajtova (CSRF).',
            'duration' => ':minutes minuta',
        ],
        'consent' => [
            'purpose' => 'Pamti da li ste prihvatili ili odbili analitiku. Čuva se u lokalnom skladištu vašeg pregledača, ne kao kolačić, i koristi se samo kada je analitika uključena.',
            'duration' => 'Dok ne obrišete podatke pregledača',
        ],
        'ga' => [
            'provider' => 'Google Analytics (Google LLC)',
            'purpose' => 'Razlikuje posetioce kako bismo mogli da brojimo posete i vidimo koje se stranice čitaju. IP adrese su anonimizovane.',
            'duration' => '2 godine',
        ],
        'ga_id' => [
            'purpose' => 'Održava stanje analitičke sesije.',
            'duration' => '2 godine',
        ],
        'external_title' => 'Spoljne usluge koje ne postavljaju sopstvene kolačiće',
        'external' => [
            'Google Fonts (fonts.googleapis.com, fonts.gstatic.com) isporučuje fontove sajta, a Font Awesome (cdnjs.cloudflare.com) ikone. Vaš pregledač ove datoteke traži direktno od pružalaca, koji primaju vašu IP adresu; u tu svrhu ne postavljaju kolačiće.',
            'Video snimci na stranici Media Kit ugrađeni su sa youtube-nocookie.com u režimu pojačane privatnosti. YouTube može da sačuva kolačiće ili slične podatke na vašem uređaju nakon što pokrenete reprodukciju, u skladu sa Guglovom politikom privatnosti.',
            'Veb-sajt ne koristi reklamne kolačiće niti kolačiće za praćenje društvenih mreža i ne čuva kolačić jezika: jezik se preuzima iz veb-adrese.',
        ],
    ],
];
