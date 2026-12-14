<?php

return [
    'title' => 'Politika kolačića',
    'last_updated' => 'Poslednje ažuriranje: 14. oktobar 2026.',
    'intro' => '',

    'sections' => [
        'introduction' => [
            'title' => '1. Uvod',
            'blocks' => [
                'Projekat RE-MIND posvećen je obezbeđivanju transparentnog i bezbednog onlajn okruženja prilagođenog korisnicima. Ova Politika kolačića objašnjava šta su kolačići, kako se mogu koristiti na našem veb-sajtu (https://remind-project.com) i kako posetioci mogu upravljati svojim podešavanjima.',
                'Veb-sajtom upravlja Brainster CBC Collective DOO Skopje, u ime konzorcijuma projekta RE-MIND.',
            ],
        ],
        'what_are' => [
            'title' => '2. Šta su kolačići?',
            'blocks' => [
                'Kolačići su male tekstualne datoteke koje se čuvaju na vašem uređaju kada posetite veb-sajt. Oni pomažu veb-sajtovima da pravilno funkcionišu, omogućavaju pamćenje određenih podešavanja i, kada je to primenljivo, pružaju informacije o tome kako posetioci koriste onlajn sadržaj.',
                'Neki kolačići su privremeni i nestaju kada zatvorite pregledač, dok drugi ostaju na vašem uređaju tokom određenog perioda.',
            ],
        ],
        'types' => [
            'title' => '3. Vrste kolačića',
            'blocks' => [
                'U zavisnosti od usluga omogućenih na veb-sajtu projekta RE-MIND, mogu se koristiti sledeće kategorije kolačića:',
                ['heading' => 'Neophodni kolačići'],
                'Ovi kolačići podržavaju osnovne funkcije veb-sajta, kao što su navigacija, bezbednost i pamćenje podešavanja privatnosti. Za njih nije potreban pristanak kada su neophodni za pružanje usluge koju je posetilac zatražio.',
                ['heading' => 'Analitički kolačići'],
                'Analitički alati mogu se koristiti kako bi se razumelo na koji način posetioci koriste veb-sajt, uključujući to koje stranice posećuju i kako pristupaju sadržaju veb-sajta. Ove informacije nam pomažu da procenimo doseg aktivnosti projekta RE-MIND i unapredimo veb-sajt.',
                'Kada analitički kolačići ili slične tehnologije zahtevaju pristanak, biće aktivirani tek nakon što posetilac da dozvolu.',
                ['heading' => 'Funkcionalni kolačići'],
                'Funkcionalni kolačići mogu pamtiti podešavanja, kao što je izbor jezika, ili podržavati dodatne funkcije veb-sajta.',
                ['heading' => 'Kolačići trećih strana'],
                'Pojedine stranice mogu sadržati ugrađeni sadržaj ili veze ka spoljnim platformama, uključujući YouTube i usluge društvenih mreža. Ovi pružaoci usluga mogu koristiti sopstvene kolačiće ili slične tehnologije, u skladu sa svojim politikama privatnosti.',
                'Tehnologije trećih strana koje nisu neophodne i za koje je potreban pristanak ne bi trebalo da se aktiviraju pre nego što se taj pristanak dobije.',
            ],
        ],
        'manage' => [
            'title' => '4. Upravljanje podešavanjima kolačića',
            'blocks' => [
                'Posetioci mogu upravljati kolačićima ili ih brisati putem podešavanja svog pregledača. Većina pregledača omogućava korisnicima da blokiraju određene kolačiće, izbrišu sačuvane kolačiće ili primaju obaveštenja kada se kolačići koriste.',
                'Ako je na veb-sajtu dostupan alat za davanje saglasnosti za kolačiće, posetioci ga mogu koristiti da prihvate ili odbiju kolačiće koji nisu neophodni i da promene svoja podešavanja.',
                'Onemogućavanje određenih kolačića može uticati na neke funkcije veb-sajta, ali osnovni sadržaj bi trebalo da ostane dostupan.',
            ],
        ],
        'personal_data' => [
            'title' => '5. Podaci o ličnosti i privatnost',
            'blocks' => [
                'Kada korišćenje kolačića ili srodnih tehnologija podrazumeva obradu podataka o ličnosti, takva obrada se sprovodi u skladu sa važećim propisima o zaštiti podataka o ličnosti, uključujući Opštu uredbu o zaštiti podataka (EU) 2016/679 (GDPR), kada je primenljiva.',
                'Za više informacija o obradi podataka o ličnosti, pogledajte našu Politiku privatnosti.',
            ],
        ],
        'changes' => [
            'title' => '6. Izmene ove Politike',
            'blocks' => [
                'Ova Politika kolačića može se ažurirati kako bi odražavala promene u funkcionalnosti veb-sajta, tehnologijama ili važećim zakonskim zahtevima.',
                'Sva ažuriranja biće objavljena na ovoj stranici, zajedno sa datumom poslednje izmene.',
            ],
        ],
        'contact' => [
            'title' => '7. Kontakt',
            'blocks' => [
                'Za pitanja o ovoj Politici kolačića ili upotrebi kolačića na veb-sajtu projekta RE-MIND, obratite se timu projekta koristeći podatke za kontakt navedene na veb-sajtu.',
                'Projekat RE-MIND',
                'Broj projekta: 101255799',
                'Veb-sajt: https://remind-project.com',
            ],
        ],
    ],

    'table' => [
        'title' => 'Kolačići i slične tehnologije koji se koriste na ovom veb-sajtu',
        'intro' => 'U tabeli ispod navedeni su svi kolačići i stavke u skladištu pregledača koje veb-sajt projekta RE-MIND postavlja ili čita. Kolačići navedeni u dva reda koja se odnose na analitiku koriste se samo dok je Google Analytics uključen na sajtu, i to tek nakon što date pristanak.',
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
            'Google Fonts (fonts.googleapis.com, fonts.gstatic.com) isporučuje fontove veb-sajta, a Font Awesome (cdnjs.cloudflare.com) isporučuje ikonice. Vaš pregledač ove datoteke preuzima direktno od pružalaca usluga, koji pritom dobijaju vašu IP adresu; oni u tu svrhu ne postavljaju kolačiće.',
            'Video-zapisi na stranici Medijski paket ugrađeni su sa domena youtube-nocookie.com u režimu poboljšane privatnosti. YouTube može sačuvati kolačiće ili slične podatke na vašem uređaju kada pokrenete reprodukciju, u skladu sa politikom privatnosti kompanije Google.',
            'Veb-sajt ne koristi reklamne kolačiće niti kolačiće za praćenje na društvenim mrežama i ne čuva kolačić za jezik: jezik se određuje na osnovu veb-adrese.',
        ],
    ],
];
