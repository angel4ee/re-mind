<?php

return [
    'title' => 'Politika kolačića',
    'last_updated' => 'Posljednje ažuriranje: 14. oktobar 2026.',
    'intro' => '',

    'sections' => [
        'introduction' => [
            'title' => '1. Uvod',
            'blocks' => [
                'Projekat RE-MIND posvećen je pružanju transparentnog, sigurnog i korisnicima prilagođenog online iskustva. Ova Politika kolačića objašnjava šta su kolačići, kako se mogu koristiti na našoj web-stranici (https://remind-project.com) i kako posjetioci mogu upravljati svojim postavkama.',
                'Web-stranicom upravlja Brainster CBC Collective DOO Skopje, u ime konzorcija projekta RE-MIND.',
            ],
        ],
        'what_are' => [
            'title' => '2. Šta su kolačići?',
            'blocks' => [
                'Kolačići su male tekstualne datoteke koje se pohranjuju na vašem uređaju kada posjetite web-stranicu. Pomažu da web-stranice ispravno rade, pamte određene postavke i, gdje je primjenjivo, pružaju informacije o tome kako posjetioci koriste online sadržaj.',
                'Neki kolačići su privremeni i nestaju kada zatvorite preglednik, dok drugi ostaju na vašem uređaju tokom određenog perioda.',
            ],
        ],
        'types' => [
            'title' => '3. Vrste kolačića',
            'blocks' => [
                'Ovisno o uslugama omogućenim na web-stranici RE-MIND, mogu se koristiti sljedeće kategorije kolačića:',
                ['heading' => 'Strogo neophodni kolačići'],
                'Ovi kolačići podržavaju osnovne funkcije web-stranice, kao što su navigacija, sigurnost i pamćenje postavki privatnosti. Za njih nije potreban pristanak kada su strogo neophodni za pružanje usluge koju je zatražio posjetilac.',
                ['heading' => 'Analitički kolačići'],
                'Analitički alati mogu se koristiti kako bi se razumjelo kako posjetioci koriste web-stranicu, uključujući koje se stranice posjećuju i kako se pristupa sadržaju. Ove informacije nam pomažu da procijenimo doseg aktivnosti projekta RE-MIND i unaprijedimo web-stranicu.',
                'Ako analitički kolačići ili slične tehnologije zahtijevaju pristanak, bit će aktivirani tek nakon što posjetilac da dozvolu.',
                ['heading' => 'Funkcionalni kolačići'],
                'Funkcionalni kolačići mogu pamtiti postavke, kao što je izbor jezika, ili podržavati dodatne funkcije web-stranice.',
                ['heading' => 'Kolačići trećih strana'],
                'Neke stranice mogu sadržavati ugrađeni sadržaj ili veze prema vanjskim platformama, uključujući YouTube i društvene mreže. Ovi pružaoci usluga mogu koristiti vlastite kolačiće ili slične tehnologije, u skladu sa svojim politikama privatnosti.',
                'Nebitne tehnologije trećih strana za koje je potreban pristanak ne bi se smjele aktivirati prije nego što se taj pristanak dobije.',
            ],
        ],
        'manage' => [
            'title' => '4. Upravljanje postavkama kolačića',
            'blocks' => [
                'Posjetioci mogu upravljati kolačićima ili ih brisati putem postavki svog preglednika. Većina preglednika omogućava blokiranje određenih kolačića, brisanje pohranjenih kolačića ili primanje obavještenja kada se kolačići koriste.',
                'Ako je na web-stranici dostupan alat za pristanak na kolačiće, posjetioci ga mogu koristiti i za prihvatanje, odbijanje ili promjenu svojih postavki u vezi s nebitnim kolačićima.',
                'Onemogućavanje određenih kolačića može utjecati na neke funkcije web-stranice, ali bi osnovni sadržaj trebao ostati dostupan.',
            ],
        ],
        'personal_data' => [
            'title' => '5. Lični podaci i privatnost',
            'blocks' => [
                'Ako kolačići ili srodne tehnologije uključuju obradu ličnih podataka, takva obrada provodi se u skladu s važećim propisima o zaštiti podataka, uključujući Opću uredbu o zaštiti podataka (EU) 2016/679 (GDPR), gdje je primjenjivo.',
                'Za dodatne informacije o obradi ličnih podataka, pogledajte našu Politiku privatnosti.',
            ],
        ],
        'changes' => [
            'title' => '6. Izmjene ove politike',
            'blocks' => [
                'Ova Politika kolačića može se ažurirati kako bi odražavala promjene u funkcionalnostima web-stranice, tehnologijama ili važećim pravnim zahtjevima.',
                'Sva ažuriranja bit će objavljena na ovoj stranici, zajedno s datumom posljednje revizije.',
            ],
        ],
        'contact' => [
            'title' => '7. Kontakt',
            'blocks' => [
                'Za pitanja o ovoj Politici kolačića ili korištenju kolačića na web-stranici RE-MIND, obratite se timu projekta putem kontakt podataka navedenih na web-stranici.',
                'Projekat RE-MIND',
                'Broj projekta: 101255799',
                'Web-stranica: https://remind-project.com',
            ],
        ],
    ],

    'table' => [
        'title' => 'Kolačići i slične tehnologije koje se koriste na ovom veb-sajtu',
        'intro' => 'Tabela ispod navodi svaki kolačić i stavku pohrane u pregledaču koju veb-sajt RE-MIND postavlja ili čita. Dva reda o analitici vrijede samo dok je Google Analytics uključen na sajtu i tek nakon što prihvatite.',
        'columns' => ['name' => 'Naziv', 'provider' => 'Pružalac', 'purpose' => 'Svrha', 'duration' => 'Trajanje', 'category' => 'Kategorija'],
        'first_party' => 'Prva strana',
        'third_party' => 'Treća strana',
        'cat_necessary' => 'Strogo neophodni',
        'cat_preferences' => 'Postavke',
        'cat_analytics' => 'Analitika',
        'session' => [
            'purpose' => 'Održava vašu posjetu povezanom sa serverom, na primjer da obrasci i prijava administratora rade sigurno.',
            'duration' => ':minutes minuta neaktivnosti',
        ],
        'xsrf' => [
            'purpose' => 'Štiti obrasce, poput prijave na newsletter, od krivotvorenja zahtjeva s drugih sajtova (CSRF).',
            'duration' => ':minutes minuta',
        ],
        'consent' => [
            'purpose' => 'Pamti jeste li prihvatili ili odbili analitiku. Pohranjuje se u lokalnoj pohrani vašeg pregledača, ne kao kolačić, i koristi se samo kada je analitika uključena.',
            'duration' => 'Dok ne obrišete podatke pregledača',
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
            'Google Fonts (fonts.googleapis.com, fonts.gstatic.com) isporučuje fontove sajta, a Font Awesome (cdnjs.cloudflare.com) ikone. Vaš pregledač ove datoteke traži direktno od pružalaca, koji primaju vašu IP adresu; u tu svrhu ne postavljaju kolačiće.',
            'Videozapisi na stranici Media Kit ugrađeni su s youtube-nocookie.com u načinu s pojačanom privatnošću. YouTube može pohraniti kolačiće ili slične podatke na vaš uređaj nakon što pokrenete reprodukciju, u skladu s Googleovom politikom privatnosti.',
            'Veb-sajt ne koristi reklamne kolačiće niti kolačiće za praćenje društvenih mreža i ne pohranjuje kolačić jezika: jezik se preuzima iz web adrese.',
        ],
    ],
];
