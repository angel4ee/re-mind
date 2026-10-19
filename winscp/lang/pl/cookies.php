<?php

return [
    'title' => 'Polityka plików cookie',
    'last_updated' => 'Ostatnia aktualizacja: 14 października 2026',
    'intro' => '',

    'sections' => [
        'introduction' => [
            'title' => '1. Wprowadzenie',
            'blocks' => [
                'Projekt RE-MIND dokłada starań, aby zapewnić przejrzyste, bezpieczne i przyjazne dla użytkownika doświadczenie online. Niniejsza Polityka plików cookie wyjaśnia, czym są pliki cookie, w jaki sposób mogą być wykorzystywane na naszej stronie internetowej (https://remind-project.com) oraz jak odwiedzający mogą zarządzać swoimi preferencjami.',
                'Stroną internetową zarządza Brainster CBC Collective DOO Skopje w imieniu konsorcjum projektu RE-MIND.',
            ],
        ],
        'what_are' => [
            'title' => '2. Czym są pliki cookie?',
            'blocks' => [
                'Pliki cookie to niewielkie pliki tekstowe zapisywane na Twoim urządzeniu podczas odwiedzania strony internetowej. Pomagają one stronom działać prawidłowo, zapamiętywać niektóre preferencje oraz, w stosownych przypadkach, dostarczać informacji o tym, w jaki sposób odwiedzający korzystają z treści online.',
                'Niektóre pliki cookie są tymczasowe i znikają po zamknięciu przeglądarki, inne pozostają na urządzeniu przez określony czas.',
            ],
        ],
        'types' => [
            'title' => '3. Rodzaje plików cookie',
            'blocks' => [
                'W zależności od usług włączonych na stronie internetowej RE-MIND mogą być wykorzystywane następujące kategorie plików cookie:',
                ['heading' => 'Pliki cookie ściśle niezbędne'],
                'Te pliki cookie wspierają podstawowe funkcje strony, takie jak nawigacja, bezpieczeństwo i zapamiętywanie preferencji dotyczących prywatności. Nie wymagają zgody, jeśli są ściśle niezbędne do świadczenia usługi żądanej przez odwiedzającego.',
                ['heading' => 'Analityczne pliki cookie'],
                'Narzędzia analityczne mogą być wykorzystywane do zrozumienia, w jaki sposób odwiedzający korzystają ze strony, w tym które strony są odwiedzane i jak uzyskiwany jest dostęp do jej treści. Informacje te pomagają nam oceniać zasięg działań RE-MIND oraz ulepszać stronę.',
                'Jeżeli analityczne pliki cookie lub podobne technologie wymagają zgody, zostaną aktywowane dopiero po jej wyrażeniu przez odwiedzającego.',
                ['heading' => 'Funkcjonalne pliki cookie'],
                'Funkcjonalne pliki cookie mogą zapamiętywać preferencje, takie jak wybór języka, lub wspierać dodatkowe funkcje strony.',
                ['heading' => 'Pliki cookie podmiotów trzecich'],
                'Niektóre strony mogą zawierać osadzone treści lub odnośniki do zewnętrznych platform, w tym YouTube i serwisów społecznościowych. Dostawcy ci mogą stosować własne pliki cookie lub podobne technologie, zgodnie ze swoimi politykami prywatności.',
                'Nieistotne technologie podmiotów trzecich wymagające zgody nie powinny być aktywowane przed jej uzyskaniem.',
            ],
        ],
        'manage' => [
            'title' => '4. Zarządzanie preferencjami dotyczącymi plików cookie',
            'blocks' => [
                'Odwiedzający mogą zarządzać plikami cookie lub je usuwać w ustawieniach swojej przeglądarki. Większość przeglądarek pozwala blokować niektóre pliki cookie, usuwać zapisane pliki cookie lub otrzymywać powiadomienia o ich użyciu.',
                'Jeżeli na stronie dostępne jest narzędzie do zarządzania zgodami na pliki cookie, odwiedzający mogą z niego również korzystać, aby zaakceptować, odrzucić lub zmienić swoje preferencje dotyczące nieistotnych plików cookie.',
                'Wyłączenie niektórych plików cookie może wpłynąć na część funkcji strony, jednak podstawowe treści powinny pozostać dostępne.',
            ],
        ],
        'personal_data' => [
            'title' => '5. Dane osobowe i prywatność',
            'blocks' => [
                'Jeżeli pliki cookie lub powiązane technologie wiążą się z przetwarzaniem danych osobowych, jest ono prowadzone zgodnie z obowiązującymi przepisami o ochronie danych, w tym, w stosownych przypadkach, z Ogólnym rozporządzeniem o ochronie danych (UE) 2016/679 (RODO).',
                'Dalsze informacje na temat przetwarzania danych osobowych znajdziesz w naszej Polityce prywatności.',
            ],
        ],
        'changes' => [
            'title' => '6. Zmiany niniejszej Polityki',
            'blocks' => [
                'Niniejsza Polityka plików cookie może być aktualizowana w celu odzwierciedlenia zmian w funkcjonalności strony, technologiach lub obowiązujących wymogach prawnych.',
                'Wszelkie aktualizacje zostaną opublikowane na tej stronie wraz z datą ostatniej zmiany.',
            ],
        ],
        'contact' => [
            'title' => '7. Kontakt',
            'blocks' => [
                'W przypadku pytań dotyczących niniejszej Polityki plików cookie lub wykorzystania plików cookie na stronie RE-MIND prosimy o kontakt z zespołem projektu za pośrednictwem danych kontaktowych podanych na stronie internetowej.',
                'Projekt RE-MIND',
                'Numer projektu: 101255799',
                'Strona internetowa: https://remind-project.com',
            ],
        ],
    ],

    'table' => [
        'title' => 'Pliki cookie i podobne technologie używane na tej stronie',
        'intro' => 'Poniższa tabela wymienia każdy plik cookie i element pamięci przeglądarki, który strona RE-MIND ustawia lub odczytuje. Dwa wiersze dotyczące analityki obowiązują tylko wtedy, gdy Google Analytics jest włączony na stronie, i tylko po wyrażeniu zgody.',
        'columns' => ['name' => 'Nazwa', 'provider' => 'Dostawca', 'purpose' => 'Cel', 'duration' => 'Okres przechowywania', 'category' => 'Kategoria'],
        'first_party' => 'Własny',
        'third_party' => 'Podmiotu trzeciego',
        'cat_necessary' => 'Niezbędne',
        'cat_preferences' => 'Preferencje',
        'cat_analytics' => 'Analityczne',
        'session' => [
            'purpose' => 'Utrzymuje połączenie Twojej wizyty z serwerem, na przykład aby formularze i logowanie administratora działały bezpiecznie.',
            'duration' => ':minutes min. bezczynności',
        ],
        'xsrf' => [
            'purpose' => 'Chroni formularze, takie jak zapis do newslettera, przed fałszowaniem żądań między witrynami (CSRF).',
            'duration' => ':minutes min.',
        ],
        'consent' => [
            'purpose' => 'Zapamiętuje, czy zaakceptowano lub odrzucono analitykę. Przechowywane w pamięci lokalnej przeglądarki, a nie jako plik cookie, i używane tylko wtedy, gdy analityka jest włączona.',
            'duration' => 'Do czasu wyczyszczenia danych przeglądarki',
        ],
        'ga' => [
            'provider' => 'Google Analytics (Google LLC)',
            'purpose' => 'Rozróżnia odwiedzających, abyśmy mogli liczyć wizyty i sprawdzać, które strony są czytane. Adresy IP są anonimizowane.',
            'duration' => '2 lata',
        ],
        'ga_id' => [
            'purpose' => 'Utrzymuje stan sesji analitycznej.',
            'duration' => '2 lata',
        ],
        'external_title' => 'Usługi zewnętrzne, które nie ustawiają własnych plików cookie',
        'external' => [
            'Google Fonts (fonts.googleapis.com, fonts.gstatic.com) dostarcza czcionki strony, a Font Awesome (cdnjs.cloudflare.com) ikony. Twoja przeglądarka pobiera te pliki bezpośrednio od dostawców, którzy otrzymują Twój adres IP; w tym celu nie ustawiają plików cookie.',
            'Filmy na stronie Media Kit są osadzone z youtube-nocookie.com w trybie zwiększonej prywatności. YouTube może zapisać pliki cookie lub podobne dane na Twoim urządzeniu po rozpoczęciu odtwarzania, zgodnie z polityką prywatności Google.',
            'Strona nie używa reklamowych ani śledzących plików cookie z mediów społecznościowych i nie zapisuje pliku cookie języka: język jest ustalany na podstawie adresu strony.',
        ],
    ],
];
