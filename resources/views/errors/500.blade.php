@include('errors.layout', [
    'code' => '500',
    'title' => 'Incident technique momentané',
    'message' => "Une erreur interne est survenue lors du traitement de votre requête. Nos équipes sont mobilisées ; vous pouvez également joindre le cabinet au " . \App\Support\CabinetSettings::get('phone') . ".",
])
