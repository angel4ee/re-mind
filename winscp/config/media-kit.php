<?php

/*
| Media Kit download slots. Drop files into public/media-kit/<slot>/ and the slot
| appears on the Media Kit page; an empty slot is hidden. A file named after a
| locale (e.g. en.pdf, mk.pdf) is shown only in that language; any other file is
| shown in all languages. `url_env` optionally points a slot at an external link.
*/

return [
    'slots' => [
        'one-pager-1' => ['url' => env('MEDIA_KIT_ONE_PAGER_1_URL')],
        'one-pager-2' => ['url' => env('MEDIA_KIT_ONE_PAGER_2_URL')],
    ],
];
