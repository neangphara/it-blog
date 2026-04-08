<!DOCTYPE html>
<html lang="km" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'IT Blog - ចំណេះដឹងបច្ចេកវិទ្យា' }}</title>
    @vite(['resources/css/app.css'])
    @fluxAppearance
</head>
<body class="antialiased bg-white text-zinc-900">

    {{-- Header --}}
    @include('partials.header')

    {{-- Main Content --}}
    <main>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    @include('partials.footer')
    @fluxScripts
</body>
</html>