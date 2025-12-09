<?php

use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

use MoonShine\ColorManager\Palettes\SpringPalette;
use MoonShine\Crud\Forms\FiltersForm;
use MoonShine\Crud\Forms\LoginForm;

use MoonShine\Laravel\Exceptions\MoonShineNotFoundException;
use MoonShine\Laravel\Http\Middleware\Authenticate;
use MoonShine\Laravel\Http\Middleware\ChangeLocale;

// ⚠️ MODELO CORRECTO PERSONALIZADO
use App\Models\MoonshineUser;

return [

    /*
    |--------------------------------------------------------------------------
    | GENERAL
    |--------------------------------------------------------------------------
    */
    'title' => env('MOONSHINE_TITLE', 'MoonShine'),
    'logo' => '/vendor/moonshine/logo-small.svg',
    'logo_small' => '/vendor/moonshine/logo-small.svg',

    /*
    |--------------------------------------------------------------------------
    | FLAGS
    |--------------------------------------------------------------------------
    */
    'use_migrations' => true,
    'use_notifications' => true,
    'use_database_notifications' => true,
    'use_routes' => true,
    'use_profile' => true,

    /*
    |--------------------------------------------------------------------------
    | ROUTING
    |--------------------------------------------------------------------------
    */
    'domain' => env('MOONSHINE_DOMAIN'),
    'prefix' => env('MOONSHINE_ROUTE_PREFIX', 'admin'),
    'page_prefix' => env('MOONSHINE_PAGE_PREFIX', 'page'),
    'resource_prefix' => env('MOONSHINE_RESOURCE_PREFIX', 'resource'),
    'home_route' => 'moonshine.index',

    /*
    |--------------------------------------------------------------------------
    | EXCEPTIONS
    |--------------------------------------------------------------------------
    */
    'not_found_exception' => MoonShineNotFoundException::class,

    /*
    |--------------------------------------------------------------------------
    | MIDDLEWARE
    |--------------------------------------------------------------------------
    */
    'middleware' => [
        EncryptCookies::class,
        AddQueuedCookiesToResponse::class,
        StartSession::class,
        AuthenticateSession::class,
        ShareErrorsFromSession::class,
        VerifyCsrfToken::class,
        SubstituteBindings::class,
        ChangeLocale::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | STORAGE
    |--------------------------------------------------------------------------
    */
    'disk' => 'public',
    'disk_options' => [],
    'cache' => 'file',

    /*
    |--------------------------------------------------------------------------
    | AUTHENTICATION
    |--------------------------------------------------------------------------
    */
    'auth' => [
        'enabled' => true,
        'guard' => 'moonshine',

        // 🔥 Tu modelo personalizado SÍ O SÍ tiene que ir aquí
        'model' => MoonshineUser::class,

        'middleware' => [
            Authenticate::class,
        ],

        'pipelines' => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | USER FIELDS
    |--------------------------------------------------------------------------
    */
    'user_fields' => [
        'username' => 'email',
        'password' => 'password',
        'name' => 'name',
        'avatar' => 'avatar',
    ],

    /*
    |--------------------------------------------------------------------------
    | LAYOUT, PALETTE, PAGES & FORMS
    |--------------------------------------------------------------------------
    */
    'layout' => App\MoonShine\Layouts\MoonShineLayout::class,
    'palette' => SpringPalette::class,

    'forms' => [
        'login' => LoginForm::class,
        'filters' => FiltersForm::class,
    ],

    'pages' => [
        'dashboard' => App\MoonShine\Pages\Dashboard::class,
        'profile' => MoonShine\Laravel\Pages\ProfilePage::class,
        'login' => MoonShine\Laravel\Pages\LoginPage::class,
        'error' => MoonShine\Laravel\Pages\ErrorPage::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | LANG
    |--------------------------------------------------------------------------
    */
    'locale' => 'en',
    'locale_key' => ChangeLocale::KEY,
    'locales' => [
        // 'en', 'es', etc.
    ],

];
