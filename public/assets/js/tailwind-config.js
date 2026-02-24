// Konfigurasi Tema Tailwind CSS
tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                "primary": "#7ee236",
                "primary-dark": "#5ba826",
                "secondary": "#3f5431",
                "background-light": "#f7f8f6",
                "background-dark": "#182111",
                "sage-50": "#f4f7f2",
                "sage-100": "#e4ebe0",
                "sage-200": "#cddbc5",
                "sage-300": "#abc3a0",
                "sage-800": "#36462d",
                "sage-900": "#2c3925",
            },
            fontFamily: {
                "display": ["Manrope", "sans-serif"]
            },
            borderRadius: {
                "DEFAULT": "0.5rem", 
                "lg": "1rem", 
                "xl": "1.5rem", 
                "full": "9999px"
            },
        },
    },
}