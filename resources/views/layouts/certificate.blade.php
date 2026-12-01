<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>@yield('title', 'Certificate')</title>

    <!-- TailwindCSS: Works perfectly with Browsershot -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Inter:wght@400;500;600;700;800&family=Noto+Serif+Khmer:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        @php($khmerFontPath = public_path('fonts/KhmerOS.ttf'))
        @php($khmerSiemreapPath = public_path('fonts/KhmerOSSiemreap.ttf'))
        @php($khmerMoulLightPath = public_path('fonts/KhmerOSMoulLight.ttf'))
        @if(file_exists($khmerFontPath))
        @font-face {
            font-family: 'KhmerOS';
            /* Base64 encoding ensures the font is embedded directly in the PDF document */
            src: url('data:font/truetype;base64,{{ base64_encode(file_get_contents($khmerFontPath)) }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        @endif
        @if(file_exists($khmerSiemreapPath))
        @font-face {
            font-family: 'Khmer OS Siemreap';
            src: url('data:font/truetype;base64,{{ base64_encode(file_get_contents($khmerSiemreapPath)) }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        @endif
        @if(file_exists($khmerMoulLightPath))
        @font-face {
            font-family: 'Khmer OS Moul Light';
            src: url('data:font/truetype;base64,{{ base64_encode(file_get_contents($khmerMoulLightPath)) }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        @endif

        @page {
            size: A4;
            margin: 20mm;
            @bottom-center {
                content: "Page " counter(page) " of " counter(pages);
            }
        }

        body {
            font-family: 'Khmer OS Siemreap', 'KhmerOS', 'Noto Serif Khmer', 'DejaVu Serif', 'Times New Roman', serif;
            line-height: 1.6;
        }

        .certificate-content {
            page-break-inside: avoid;
        }

        @media print {
            .print\\:hidden {
                display: none !important;
            }

            body {
                background: white !important;
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
        }
    </style>
</head>

<body class="bg-gray-100 m-0 p-0">
    @yield('content')
</body>
</html>
