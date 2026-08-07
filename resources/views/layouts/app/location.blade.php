<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-gray-800 p-3 sm:p-4 md:p-8">
        
        {{ $slot }}

        @fluxScripts
    </body>
</html>
