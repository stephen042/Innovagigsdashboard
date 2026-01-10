<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>{{ $title ?? config('app.name') }}</title>

<link rel="icon" href="{{ asset('assets/logos/favicon.png') }}" sizes="any">
<link rel="icon" href="{{ asset('assets/logos/favicon.png') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('assets/logos/favicon.png') }}">

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

<link href="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/themes/prism-tomorrow.min.css" rel="stylesheet">



@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
