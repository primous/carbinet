<?php

return [
    'name' => 'International Fisc Solving',
    'brand' => 'IFS Cabinet Conseil',
    'legal_name' => 'Cabinet IFS SARL',
    'notification_email' => env('CABINET_NOTIFICATION_EMAIL', 'contact@ifscabinetconseil.com'),
    'whatsapp_number' => env('CABINET_WHATSAPP', '2290196242024'),
    'phone_display' => '+229 01 96 24 20 24',

    // Google Maps : lien « ouvrir l'itinéraire » + carte intégrée (chargée uniquement au clic du visiteur).
    'maps_url' => 'https://www.google.com/maps/place/IFS+Cabinet+Conseil/@6.3709215,2.3490073,17z/data=!4m15!1m8!3m7!1s0x1023574e1bb8f0f3:0xf92156c0c9e4f16a!2sIFS+Cabinet+Conseil!8m2!3d6.3709336!4d2.3515409!10e1!16s%2Fg%2F11z8grf_m7!3m5!1s0x1023574e1bb8f0f3:0xf92156c0c9e4f16a!8m2!3d6.3709336!4d2.3515409!16s%2Fg%2F11z8grf_m7',
    'maps_embed_url' => 'https://maps.google.com/maps?q=6.3709336,2.3515409&hl=fr&z=17&output=embed',
    'production_url' => env('APP_URL', 'https://ifscabinetconseil.com'),
];
