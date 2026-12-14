<?php

return [
    'title' => 'Informativa sui cookie',
    'last_updated' => 'Ultimo aggiornamento: 14 ottobre 2026',
    'intro' => '',

    'sections' => [
        'introduction' => [
            'title' => '1. Introduzione',
            'blocks' => [
                'Il progetto RE-MIND si impegna a fornire un\'esperienza online trasparente, sicura e intuitiva. La presente Informativa sui cookie spiega cosa sono i cookie, come possono essere utilizzati sul nostro sito web (https://remind-project.com) e come i visitatori possono gestire le proprie preferenze.',
                'Il sito web è gestito da Brainster CBC Collective DOO Skopje, per conto del consorzio del progetto RE-MIND.',
            ],
        ],
        'what_are' => [
            'title' => '2. Cosa sono i cookie?',
            'blocks' => [
                'I cookie sono piccoli file di testo memorizzati sul dispositivo dell’utente quando visita un sito web. Aiutano i siti web a funzionare correttamente, a ricordare determinate preferenze e, ove applicabile, a fornire informazioni su come i visitatori interagiscono con i contenuti online.',
                'Alcuni cookie sono temporanei e scompaiono alla chiusura del browser, mentre altri rimangono sul dispositivo per un periodo definito.',
            ],
        ],
        'types' => [
            'title' => '3. Tipi di cookie',
            'blocks' => [
                'A seconda dei servizi abilitati sul sito web RE-MIND, possono essere utilizzate le seguenti categorie di cookie:',
                ['heading' => 'Cookie strettamente necessari'],
                'Questi cookie supportano le funzioni essenziali del sito web, quali la navigazione, la sicurezza e la memorizzazione delle preferenze relative alla privacy. Non richiedono il consenso qualora siano strettamente necessari per fornire un servizio richiesto dal visitatore.',
                ['heading' => 'Cookie analitici'],
                'Possono essere utilizzati strumenti di analisi per comprendere come i visitatori interagiscono con il sito web, comprese le pagine visitate e le modalità di accesso ai contenuti del sito. Queste informazioni ci aiutano a valutare la portata delle attività di RE-MIND e a migliorare il sito web.',
                'Laddove i cookie analitici o tecnologie simili richiedano il consenso, saranno attivati solo dopo che il visitatore avrà dato il proprio consenso.',
                ['heading' => 'Cookie funzionali'],
                'I cookie funzionali possono memorizzare le preferenze, come la selezione della lingua, o supportare funzionalità aggiuntive del sito web.',
                ['heading' => 'Cookie di terze parti'],
                'Alcune pagine possono contenere contenuti incorporati o collegamenti a piattaforme esterne, tra cui YouTube e servizi di social media. Questi fornitori possono utilizzare i propri cookie o tecnologie simili, in base alle rispettive informative sulla privacy.',
                'Le tecnologie di terze parti non essenziali che richiedono il consenso non devono essere attivate prima che tale consenso sia stato ottenuto.',
            ],
        ],
        'manage' => [
            'title' => '4. Gestione delle tue preferenze sui cookie',
            'blocks' => [
                'I visitatori possono gestire o eliminare i cookie tramite le impostazioni del proprio browser. La maggior parte dei browser consente agli utenti di bloccare determinati cookie, eliminare quelli memorizzati o ricevere notifiche quando vengono utilizzati.',
                'Laddove sul sito web sia disponibile uno strumento per il consenso ai cookie, i visitatori possono utilizzarlo anche per accettare, rifiutare o modificare le proprie preferenze relative ai cookie non essenziali.',
                'La disattivazione di determinati cookie potrebbe influire su alcune funzionalità del sito web, ma i contenuti essenziali dovrebbero rimanere accessibili.',
            ],
        ],
        'personal_data' => [
            'title' => '5. Dati personali e privacy',
            'blocks' => [
                'Laddove i cookie o le tecnologie correlate comportino il trattamento di dati personali, tale trattamento viene effettuato in conformità con la normativa vigente in materia di protezione dei dati, ivi incluso il Regolamento generale sulla protezione dei dati (UE) 2016/679 (GDPR), ove applicabile.',
                'Per ulteriori informazioni sul trattamento dei dati personali, si prega di consultare la nostra Informativa sulla privacy.',
            ],
        ],
        'changes' => [
            'title' => '6. Modifiche alla presente Informativa',
            'blocks' => [
                'La presente Informativa sui cookie può essere aggiornata per riflettere eventuali modifiche alle funzionalità del sito web, alle tecnologie o ai requisiti legali applicabili.',
                'Eventuali aggiornamenti saranno pubblicati su questa pagina, insieme alla data dell’ultima revisione.',
            ],
        ],
        'contact' => [
            'title' => '7. Contatto',
            'blocks' => [
                'Per domande relative alla presente Informativa sui cookie o all’uso dei cookie sul sito web di RE-MIND, si prega di contattare il team del progetto tramite le informazioni di contatto fornite sul sito web.',
                'Progetto RE-MIND',
                'Numero progetto: 101255799',
                'Sito web: https://remind-project.com',
            ],
        ],
    ],

    'table' => [
        'title' => 'Cookie e tecnologie simili utilizzati su questo sito web',
        'intro' => 'La tabella sottostante elenca tutti i cookie e gli elementi di archiviazione del browser che il sito web RE-MIND imposta o legge. Le due righe relative all’analisi dei dati si applicano solo se Google Analytics è attivato per il sito e solo dopo che l’utente ha dato il proprio consenso.',
        'columns' => ['name' => 'Nome', 'provider' => 'Fornitore', 'purpose' => 'Finalità', 'duration' => 'Durata', 'category' => 'Categoria'],
        'first_party' => 'Prima parte',
        'third_party' => 'Terza parte',
        'cat_necessary' => 'Strettamente necessari',
        'cat_preferences' => 'Preferenze',
        'cat_analytics' => 'Analisi',
        'session' => [
            'purpose' => 'Mantiene la vostra visita collegata al server, ad esempio affinché i moduli e l\'accesso dell\'amministratore funzionino in modo sicuro.',
            'duration' => ':minutes minuti di inattività',
        ],
        'xsrf' => [
            'purpose' => 'Protegge i moduli, come l\'iscrizione alla newsletter, dalla falsificazione di richieste tra siti (CSRF).',
            'duration' => ':minutes minuti',
        ],
        'consent' => [
            'purpose' => 'Ricorda se avete accettato o rifiutato l\'analisi. Salvato nella memoria locale del browser, non come cookie, e utilizzato solo quando l\'analisi è attiva.',
            'duration' => 'Fino a quando cancellate i dati del browser',
        ],
        'ga' => [
            'provider' => 'Google Analytics (Google LLC)',
            'purpose' => 'Distingue i visitatori per poter contare le visite e vedere quali pagine vengono lette. Gli indirizzi IP sono anonimizzati.',
            'duration' => '2 anni',
        ],
        'ga_id' => [
            'purpose' => 'Mantiene lo stato della sessione di analisi.',
            'duration' => '2 anni',
        ],
        'external_title' => 'Servizi esterni che non impostano cookie propri',
        'external' => [
            'Google Fonts (fonts.googleapis.com, fonts.gstatic.com) fornisce i caratteri tipografici del sito web e Font Awesome (cdnjs.cloudflare.com) fornisce le icone. Il tuo browser richiede questi file direttamente dai fornitori, i quali ricevono il tuo indirizzo IP; essi non impostano cookie a questo scopo.',
            'I video presenti nella pagina Media Kit sono incorporati da youtube-nocookie.com in modalità di protezione della privacy avanzata. YouTube potrebbe memorizzare cookie o dati simili sul tuo dispositivo una volta avviata la riproduzione, in conformità con l’informativa sulla privacy di Google.',
            'Il sito web non utilizza cookie pubblicitari né di tracciamento dei social media e non memorizza un cookie relativo alla lingua: la lingua viene ricavata dall’indirizzo web.',
        ],
    ],
];
