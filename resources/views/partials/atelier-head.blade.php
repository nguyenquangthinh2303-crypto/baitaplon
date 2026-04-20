<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;500;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    primary: '#000000',
                    secondary: '#745a27',
                    background: '#fcf9f8',
                    surface: '#fcf9f8',
                    'on-background': '#1c1b1b',
                    'on-surface': '#1c1b1b',
                    'surface-container-low': '#f6f3f2',
                    'surface-container': '#f0edec',
                    'surface-container-high': '#ebe7e7',
                    'outline-variant': '#c4c7c7',
                },
                borderRadius: { DEFAULT: '0px', lg: '0px', xl: '0px' },
                fontFamily: { headline: ['Noto Serif', 'serif'], body: ['Inter', 'sans-serif'] },
            },
        },
    };
</script>
<style>
    body { background-color: #fcf9f8; color: #1c1b1b; font-family: Inter, sans-serif; }
    .font-headline { font-family: 'Noto Serif', serif; }
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 200, 'GRAD' 0, 'opsz' 24; }
</style>
