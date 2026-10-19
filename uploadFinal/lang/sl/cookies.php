<?php

return [
    'title' => 'Politika piškotkov',
    'last_updated' => 'Zadnja posodobitev: 14. oktober 2026',
    'intro' => '',

    'sections' => [
        'introduction' => [
            'title' => '1. Uvod',
            'blocks' => [
                'Projekt RE-MIND je zavezan zagotavljanju pregledne, varne in uporabniku prijazne spletne izkušnje. Ta Politika piškotkov pojasnjuje, kaj so piškotki, kako se lahko uporabljajo na našem spletnem mestu (https://remind-project.com) in kako lahko obiskovalci upravljajo svoje nastavitve.',
                'Spletno mesto upravlja Brainster CBC Collective DOO Skopje v imenu konzorcija projekta RE-MIND.',
            ],
        ],
        'what_are' => [
            'title' => '2. Kaj so piškotki?',
            'blocks' => [
                'Piškotki so majhne besedilne datoteke, ki se ob obisku spletnega mesta shranijo na vašo napravo. Pomagajo, da spletna mesta pravilno delujejo, si zapomnijo določene nastavitve in, kjer je to ustrezno, zagotavljajo informacije o tem, kako obiskovalci uporabljajo spletne vsebine.',
                'Nekateri piškotki so začasni in izginejo, ko zaprete brskalnik, drugi pa ostanejo na vaši napravi določeno obdobje.',
            ],
        ],
        'types' => [
            'title' => '3. Vrste piškotkov',
            'blocks' => [
                'Glede na storitve, omogočene na spletnem mestu RE-MIND, se lahko uporabljajo naslednje kategorije piškotkov:',
                ['heading' => 'Nujno potrebni piškotki'],
                'Ti piškotki podpirajo bistvene funkcije spletnega mesta, kot so navigacija, varnost in pomnjenje nastavitev zasebnosti. Zanje soglasje ni potrebno, kadar so nujno potrebni za zagotavljanje storitve, ki jo zahteva obiskovalec.',
                ['heading' => 'Analitični piškotki'],
                'Analitična orodja se lahko uporabljajo za razumevanje, kako obiskovalci uporabljajo spletno mesto, vključno s tem, katere strani obiščejo in kako dostopajo do vsebin. Te informacije nam pomagajo oceniti doseg dejavnosti projekta RE-MIND in izboljšati spletno mesto.',
                'Kadar analitični piškotki ali podobne tehnologije zahtevajo soglasje, bodo aktivirani šele po tem, ko obiskovalec da dovoljenje.',
                ['heading' => 'Funkcionalni piškotki'],
                'Funkcionalni piškotki si lahko zapomnijo nastavitve, kot je izbira jezika, ali podpirajo dodatne funkcije spletnega mesta.',
                ['heading' => 'Piškotki tretjih oseb'],
                'Nekatere strani lahko vsebujejo vdelane vsebine ali povezave na zunanje platforme, vključno z YouTubom in storitvami družbenih omrežij. Ti ponudniki lahko uporabljajo lastne piškotke ali podobne tehnologije v skladu s svojimi politikami zasebnosti.',
                'Nenujnih tehnologij tretjih oseb, ki zahtevajo soglasje, se ne sme aktivirati, preden je to soglasje pridobljeno.',
            ],
        ],
        'manage' => [
            'title' => '4. Upravljanje nastavitev piškotkov',
            'blocks' => [
                'Obiskovalci lahko piškotke upravljajo ali izbrišejo v nastavitvah svojega brskalnika. Večina brskalnikov omogoča blokiranje določenih piškotkov, brisanje shranjenih piškotkov ali prejemanje obvestil, ko se piškotki uporabljajo.',
                'Kjer je na spletnem mestu na voljo orodje za soglasje za piškotke, ga lahko obiskovalci uporabijo tudi za sprejem, zavrnitev ali spremembo nastavitev glede nenujnih piškotkov.',
                'Onemogočanje nekaterih piškotkov lahko vpliva na nekatere funkcije spletnega mesta, vendar bi morale bistvene vsebine ostati dostopne.',
            ],
        ],
        'personal_data' => [
            'title' => '5. Osebni podatki in zasebnost',
            'blocks' => [
                'Kadar piškotki ali sorodne tehnologije vključujejo obdelavo osebnih podatkov, se ta obdelava izvaja v skladu z veljavno zakonodajo o varstvu podatkov, vključno s Splošno uredbo o varstvu podatkov (EU) 2016/679 (GDPR), kjer je to ustrezno.',
                'Za več informacij o obdelavi osebnih podatkov si oglejte našo Politiko zasebnosti.',
            ],
        ],
        'changes' => [
            'title' => '6. Spremembe te politike',
            'blocks' => [
                'Ta Politika piškotkov se lahko posodobi, da odraža spremembe v delovanju spletnega mesta, tehnologijah ali veljavnih pravnih zahtevah.',
                'Vse posodobitve bodo objavljene na tej strani skupaj z datumom zadnje revizije.',
            ],
        ],
        'contact' => [
            'title' => '7. Kontakt',
            'blocks' => [
                'Za vprašanja o tej Politiki piškotkov ali uporabi piškotkov na spletnem mestu RE-MIND se obrnite na projektno ekipo prek kontaktnih podatkov, objavljenih na spletnem mestu.',
                'Projekt RE-MIND',
                'Številka projekta: 101255799',
                'Spletno mesto: https://remind-project.com',
            ],
        ],
    ],

    'table' => [
        'title' => 'Piškotki in podobne tehnologije, uporabljene na tem spletnem mestu',
        'intro' => 'Spodnja tabela navaja vsak piškotek in element shrambe brskalnika, ki ga spletno mesto RE-MIND nastavi ali prebere. Vrstici o analitiki veljata samo, dokler je na spletnem mestu vklopljen Google Analytics, in šele po vaši privolitvi.',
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
            'Google Fonts (fonts.googleapis.com, fonts.gstatic.com) zagotavlja pisave spletnega mesta, Font Awesome (cdnjs.cloudflare.com) pa ikone. Vaš brskalnik te datoteke zahteva neposredno od ponudnikov, ki prejmejo vaš IP-naslov; v ta namen ne nastavljajo piškotkov.',
            'Videoposnetki na strani Media Kit so vdelani s youtube-nocookie.com v načinu izboljšane zasebnosti. YouTube lahko po začetku predvajanja na vaši napravi shrani piškotke ali podobne podatke v skladu z Googlovim pravilnikom o zasebnosti.',
            'Spletno mesto ne uporablja oglaševalskih piškotkov ali piškotkov za sledenje družbenih omrežij in ne shranjuje jezikovnega piškotka: jezik se določi iz spletnega naslova.',
        ],
    ],
];
