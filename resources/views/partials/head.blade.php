<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    {{ filled($title ?? null) ? $title.' - '.config('app.name', 'Laravel') : config('app.name', 'Laravel') }}
</title>

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">

<!----------ICONS----------------->
<script src="https://kit.fontawesome.com/d6e23de10c.js" crossorigin="anonymous"></script>

<!-- <script src="https://cdn.tailwindcss.com"></script> -->

@fonts

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
