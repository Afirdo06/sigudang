<?php

return [
    'plants' => ['Cikarang', 'Gresik', 'Medan', 'Cibitung'],
    // Kosongkan SSO_APP_KEY untuk mematikan login lewat SSO
    'sso_key' => env('SSO_APP_KEY'),
    'sso_url' => env('SSO_URL'),
    // true = login email dan password dimatikan, masuk hanya lewat SSO
    'sso_only' => (bool) env('SSO_ONLY', false),
    'roles' => ['admin' => 'Admin', 'manajer' => 'Manajer', 'staf' => 'Staf Gudang'],
];
