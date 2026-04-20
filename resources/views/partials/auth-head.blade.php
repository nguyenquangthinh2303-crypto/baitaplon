<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;600&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,200,0,0" rel="stylesheet"/>
<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    primary: '#000000',
                    secondary: '#745a27',
                    surface: '#fcf9f8',
                    'surface-container-low': '#f6f3f2',
                    'surface-container-highest': '#e5e2e1',
                    'on-surface': '#1c1b1b',
                    'on-surface-variant': '#444748',
                    'outline-variant': '#c4c7c7',
                    'on-primary': '#ffffff',
                },
                borderRadius: { DEFAULT: '0px', lg: '0px', xl: '0px' },
                fontFamily: { headline: ['Noto Serif', 'serif'], body: ['Inter', 'sans-serif'], label: ['Inter', 'sans-serif'] },
            },
        },
    };
</script>
<style>
    html {
        overflow-x: hidden;
        -webkit-text-size-adjust: 100%;
    }
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 200, 'GRAD' 0, 'opsz' 24; }
    input:focus { outline: none !important; box-shadow: none !important; }
    .silk-sheen { background: linear-gradient(135deg, #000000 0%, #1c1b1b 100%); }
    .font-headline { font-family: 'Noto Serif', serif; }
    .font-label { font-family: 'Inter', sans-serif; }
</style>
