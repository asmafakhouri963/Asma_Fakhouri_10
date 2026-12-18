<?php

/*
|--------------------------------------------------------------------------
| Application Modules
|--------------------------------------------------------------------------
|
| Every folder in /Modules that contains a module.json is a module.
| App\Providers\ModuleServiceProvider registers the provider declared in
| module.json only when the module is enabled here.
|
| Only modules that no other module requires can be switched off.
| Notifications is such a module: MODULE_NOTIFICATIONS_ENABLED=false removes
| its listeners, routes and views, and the rest of the platform keeps working.
|
*/

return [

    'path' => base_path('Modules'),

    'enabled' => [
        'Core' => true,
        'Communities' => true,
        'Events' => true,
        'Registrations' => true,
        'Notifications' => (bool) env('MODULE_NOTIFICATIONS_ENABLED', true),
    ],

];
