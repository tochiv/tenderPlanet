<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Footberg Analytics') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
    <div>
        <a href="/">
            <svg style="width: 60px" version="1.0" xmlns="http://www.w3.org/2000/svg"
                 width="70.000000pt" height="80.000000pt" viewBox="0 0 70.000000 80.000000"

                 preserveAspectRatio="xMidYMid meet">

                <g transform="translate(0.000000,80.000000) scale(0.100000,-0.100000)"
                   fill="#000000" stroke="none">
                    <path d="M0 780 c0 -16 7 -20 35 -20 l35 0 -2 -282 -3 -283 -33 -3 c-24 -2
-32 -8 -32 -23 0 -18 8 -19 110 -19 102 0 110 1 110 19 0 16 -8 20 -37 23
l-38 3 0 133 -1 132 73 0 73 0 0 30 0 30 -70 0 -70 0 0 120 0 120 100 0 c93 0
100 -1 100 -20 0 -16 7 -20 35 -20 34 0 35 1 35 40 l0 40 -210 0 c-203 0 -210
-1 -210 -20z"/>
                    <path d="M364 623 c-4 -16 -39 -152 -79 -303 l-71 -275 -32 -3 c-24 -2 -32 -8
-32 -23 0 -17 8 -19 90 -19 83 0 90 1 90 20 0 16 -7 20 -30 20 -16 0 -30 5
-30 10 0 6 10 49 21 96 l22 85 95 -3 96 -3 17 -70 c10 -38 21 -80 24 -93 5
-19 2 -22 -25 -22 -23 0 -30 -4 -30 -20 0 -19 7 -20 105 -20 98 0 105 1 105
20 0 16 -7 20 -35 20 -19 0 -35 2 -35 4 0 10 -160 588 -165 597 -4 5 -26 9
-50 9 -40 0 -45 -3 -51 -27z m80 -184 c20 -75 36 -142 36 -148 0 -7 -26 -11
-75 -11 -41 0 -75 3 -75 6 0 3 13 58 29 122 16 64 32 130 35 146 4 15 9 27 10
25 2 -2 20 -65 40 -140z"/>
                </g>
            </svg>
        </a>

    </div>
    <p class="text-center">Footberg Analytics</p>
    <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
        {{ $slot }}
    </div>
</div>
</body>
</html>
