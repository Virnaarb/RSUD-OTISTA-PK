<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Karyawan - RSUD Oto Iskandar Di Nata</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto,
                         'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }
        
        html {
            scroll-behavior: smooth;
            touch-action: manipulation;
        }
        
        [wire\:loading] {
            opacity: 0.6;
            pointer-events: none;
        }
        
        button {
            -webkit-tap-highlight-color: transparent;
        }
    </style>
</head>
<body>
    {{ $slot }}
    
    @livewireScripts
</body>
</html>