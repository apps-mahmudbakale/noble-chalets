<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Noble Chalets | Experience the Art of Refined Living' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Libre+Caslon+Text:wght@400;700&family=Geist:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Libre Caslon Text', serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-card {
            background: rgba(255, 248, 245, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(74, 55, 40, 0.1);
        }
    </style>
    
    <script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "primary": "#4a3728",
                      "primary-container": "#4a3728",
                      "on-primary": "#ffffff",
                      "on-primary-container": "#ffffff",
                      "secondary": "#705d4e",
                      "secondary-container": "#e8d7ca",
                      "on-secondary-container": "#4a3728",
                      "surface": "#fff8f5",
                      "surface-dim": "#e8d7ca",
                      "surface-bright": "#fff8f5",
                      "surface-container": "#f5e6da",
                      "surface-container-low": "#fff1e8",
                      "surface-container-lowest": "#ffffff",
                      "surface-container-high": "#f0ded0",
                      "surface-container-highest": "#e8d7ca",
                      "on-surface": "#241a12",
                      "on-surface-variant": "#4a3728",
                      "background": "#fff8f5",
                      "on-background": "#241a12",
                      "outline": "#857366",
                      "outline-variant": "#d3c2b5",
                      "border-low": "#e8d7ca",
                      "navy-dark": "#241a12",
                      "success": "#4b6b4e",
                      "warning": "#a67c00",
                      "danger": "#a63a3a",
                      "error": "#a63a3a"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "unit": "4px",
                      "margin-mobile": "16px",
                      "stack-md": "16px",
                      "stack-lg": "32px",
                      "stack-sm": "8px",
                      "gutter": "24px",
                      "container-max": "1440px",
                      "margin-desktop": "40px"
              },
              "fontFamily": {
                      "label-sm": ["Geist"],
                      "headline-md": ["Libre Caslon Text"],
                      "body-sm": ["Inter"],
                      "display-lg": ["Libre Caslon Text"],
                      "label-md": ["Geist"],
                      "headline-lg": ["Libre Caslon Text"],
                      "display-lg-mobile": ["Libre Caslon Text"],
                      "body-lg": ["Inter"],
                      "body-md": ["Inter"]
              },
              "fontSize": {
                      "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "600"}],
                      "headline-md": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                      "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                      "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.04em", "fontWeight": "700"}],
                      "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "500"}],
                      "headline-lg": ["30px", {"lineHeight": "38px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                      "display-lg-mobile": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                      "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                      "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
              }
            },
          },
        }
    </script>
</head>
<body class="bg-background text-on-surface selection:bg-secondary-container selection:text-on-secondary-container">
    {{ $slot }}

    <x-whatsapp-float />
</body>
</html>
