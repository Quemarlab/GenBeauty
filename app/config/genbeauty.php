<?php

return [
    /*
     | Bump this whenever the Privacy Policy / Terms change in a way people must re-accept.
     | It is stored next to every consent (bookings, enquiries, subscribers) as proof of WHAT was agreed.
     */
    'privacy_version' => '2026-12',

    // Credit shown in every footer / login screen / email.
    'powered_by' => ['name' => 'Spota.rw', 'url' => 'https://spota.rw'],

    // Roles that may enter the admin portal (customers have none).
    'staff_roles' => ['admin', 'manager', 'editor', 'artist', 'accountant'],
];
