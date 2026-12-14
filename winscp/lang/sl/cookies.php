<?php

return [
    'title' => 'Politika piškotkov',
    'last_updated' => 'Zadnja posodobitev: 14. oktober 2026',
    'intro' => '',

    'sections' => [
        'introduction' => [
            'title' => '1. Uvod',
            'blocks' => [
                'Projekt RE-MIND si prizadeva za pregledno, varno in uporabniku prijazno spletno izkušnjo. Ta politika piškotkov pojasnjuje, kaj so piškotki, kako se lahko uporabljajo na naši spletni strani (https://remind-project.com) in kako lahko obiskovalci upravljajo svoje nastavitve.',
                'Spletno stran upravlja družba Brainster CBC Collective DOO Skopje v imenu konzorcija projekta RE-MIND.',
            ],
        ],
        'what_are' => [
            'title' => '2. Kaj so piškotki?',
            'blocks' => [
                'Piškotki so majhne besedilne datoteke, ki se shranijo v vaši napravi, ko obiščete spletno stran. Pomagajo, da spletne strani delujejo pravilno, si zapomnijo določene nastavitve in, kjer je to primerno, zagotavljajo informacije o tem, kako obiskovalci sodelujejo s spletno vsebino.',
                'Nekateri piškotki so začasni in izginejo, ko zaprete brskalnik, drugi pa ostanejo v vaši napravi določen čas.',
            ],
        ],
        'types' => [
            'title' => '3. Vrste piškotkov',
            'blocks' => [
                'Glede na storitve, ki so omogočene na spletni strani RE-MIND, se lahko uporabljajo naslednje kategorije piškotkov:',
                ['heading' => 'Nujno potrebni piškotki'],
                'Ti piškotki podpirajo bistvene funkcije spletne strani, kot so krmarjenje, varnost in shranjevanje nastavitev zasebnosti. Za njihovo uporabo ni potrebno soglasje, kadar so nujno potrebni za zagotovitev storitve, ki jo je zahteval obiskovalec.',
                ['heading' => 'Analitični piškotki'],
                'Za razumevanje, kako obiskovalci sodelujejo s spletno stranjo, vključno z ogledanimi stranmi in načinom dostopa do vsebine, se lahko uporabljajo analitična orodja. Te informacije nam pomagajo oceniti doseg dejavnosti RE-MIND in izboljšati spletno stran.',
                'Kjer analitični piškotki ali podobne tehnologije zahtevajo soglasje, se bodo aktivirali šele, ko bo obiskovalec dal dovoljenje.',
                ['heading' => 'Funkcionalni piškotki'],
                'Funkcijski piškotki si lahko zapomnijo nastavitve, na primer izbor jezika, ali podpirajo dodatne funkcije spletne strani.',
                ['heading' => 'Funkcijski piškotki'],
                'Nekatere strani lahko vsebujejo vdelano vsebino ali povezave do zunanjih platform, vključno z YouTubom in storitvami družbenih omrežij. Ti ponudniki lahko uporabljajo lastne piškotke ali podobne tehnologije v skladu s svojimi politikami zasebnosti.',
                'Nebistvene tehnologije tretjih oseb, ki zahtevajo soglasje, se ne smejo aktivirati, preden je to soglasje pridobljeno.',
            ],
        ],
        'manage' => [
            'title' => '4. Upravljanje nastavitev piškotkov',
            'blocks' => [
                'Obiskovalci lahko piškotke upravljajo ali izbrišejo prek nastavitev svojega brskalnika. Večina brskalnikov uporabnikom omogoča blokiranje določenih piškotkov, brisanje shranjenih piškotkov ali prejemanje obvestil, ko se piškotki uporabljajo.',
                'Če je na spletni strani na voljo orodje za upravljanje soglasja za piškotke, ga obiskovalci lahko uporabijo tudi za sprejem, zavrnitev ali spremembo nastavitev glede nebistvenih piškotkov.',
                'Onemogočanje nekaterih piškotkov lahko vpliva na nekatere funkcije spletne strani, vendar mora bistvena vsebina ostati dostopna.',
            ],
        ],
        'personal_data' => [
            'title' => '5. Osebni podatki in zasebnost',
            'blocks' => [
                'Kadar piškotki ali sorodne tehnologije vključujejo obdelavo osebnih podatkov, se ta obdelava izvaja v skladu z veljavno zakonodajo o varstvu podatkov, vključno s Splošno uredbo o varstvu podatkov (EU) 2016/679 (GDPR), kjer se uporablja.',
                'Za dodatne informacije o obdelavi osebnih podatkov si preberite našo politiko zasebnosti.',
            ],
        ],
        'changes' => [
            'title' => '6. Spremembe te politike',
            'blocks' => [
                'Ta politika piškotkov se lahko posodobi zaradi sprememb v delovanju spletne strani, tehnologijah ali veljavnih pravnih zahtevah.',
                'Vse posodobitve bodo objavljene na tej strani skupaj z datumom zadnje revizije.',
            ],
        ],
        'contact' => [
            'title' => '7. Kontakt',
            'blocks' => [
                'Za vprašanja o tej politiki piškotkov ali o uporabi piškotkov na spletni strani RE-MIND se obrnite na projektno ekipo prek kontaktnih podatkov, navedenih na spletni strani.',
                'Projekt RE-MIND',
                'Številka projekta: 101255799',
                'Spletna stran: https://remind-project.com',
            ],
        ],
    ],

    'table' => [
        'title' => 'Piškotki in podobne tehnologije, ki se uporabljajo na tej spletni strani',
        'intro' => 'Spodnja tabela navaja vse piškotke in elemente shrambe brskalnika, ki jih spletna stran RE-MIND nastavi ali bere. Dve vrstici analitičnih piškotkov veljata le, dokler je Google Analytics za spletno stran vklopljen, in samo po vašem sprejetju.',
        'columns' => ['name' => 'Ime', 'provider' => 'Ponudnik', 'purpose' => 'Namen', 'duration' => 'Trajanje', 'category' => 'Kategorija'],
        'first_party' => 'Prvo poreklo',
        'third_party' => 'Tretja oseba',
        'cat_necessary' => 'Nujno potrebni',
        'cat_preferences' => 'Nastavitve',
        'cat_analytics' => 'Analitika',
        'session' => [
            'purpose' => 'Ohranja vaš obisk povezan s strežnikom, na primer da obrazci in prijava skrbnika delujejo varno.',
            'duration' => ':minutes min neaktivnosti',
        ],
        'xsrf' => [
            'purpose' => 'Ščiti obrazce, kot je prijava na novičnik, pred ponarejanjem zahtevkov med spletnimi mesti (CSRF).',
            'duration' => ':minutes min',
        ],
        'consent' => [
            'purpose' => 'Si zapomni, ali ste analitiko sprejeli ali zavrnili. Shranjeno je v lokalni shrambi vašega brskalnika, ne kot piškotek, in se uporablja samo, kadar je analitika vklopljena.',
            'duration' => 'Dokler ne izbrišete podatkov brskalnika',
        ],
        'ga' => [
            'provider' => 'Google Analytics (Google LLC)',
            'purpose' => 'Razlikuje obiskovalce, da lahko štejemo obiske in vidimo, katere strani se berejo. IP-naslovi so anonimizirani.',
            'duration' => '2 leti',
        ],
        'ga_id' => [
            'purpose' => 'Vzdržuje stanje analitične seje.',
            'duration' => '2 leti',
        ],
        'external_title' => 'Zunanje storitve, ki ne nastavljajo lastnih piškotkov',
        'external' => [
            'Google Fonts (fonts.googleapis.com, fonts.gstatic.com) zagotavlja pisave spletne strani, Font Awesome (cdnjs.cloudflare.com) pa ikone. Vaš brskalnik zahteva te datoteke neposredno pri ponudnikih, ki prejmejo vaš IP-naslov; za ta namen ne nastavljajo piškotkov.',
            'Videoposnetki na strani Medijski komplet so vdelani iz youtube-nocookie.com v načinu, izboljšanem za zasebnost. YouTube lahko v vaši napravi shrani piškotke ali podobne podatke, ko pritisnete predvajanje, v skladu s politiko zasebnosti Googla.',
            'Spletna stran ne uporablja oglaševalskih piškotkov ali piškotkov za sledenje družbenim omrežjem in ne shranjuje jezikovnega piškotka: jezik se določi iz spletnega naslova.',
        ],
    ],
];
