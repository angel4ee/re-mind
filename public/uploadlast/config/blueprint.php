<?php

/*
| Public URL of the approved Blueprint file. Either drop the PDF at
| public/documents/mindful-museum-blueprint.pdf (picked up automatically) or
| set BLUEPRINT_URL in .env. While neither exists the download button is hidden.
| Blueprint graphics: put full-resolution images in public/images/blueprint/.
*/

return [
    'download_url' => env('BLUEPRINT_URL')
        ?: (file_exists(public_path('documents/mindful-museum-blueprint.pdf')) ? '/documents/mindful-museum-blueprint.pdf' : null),
];
