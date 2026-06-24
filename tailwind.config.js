/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    // Disable preflight so Tailwind doesn't conflict with Bootstrap resets
    corePlugins: {
        preflight: false,
    },
    theme: {
        extend: {
            colors: {
                // Metronic primary palette
                primary: {
                    DEFAULT: '#1B84FF',
                    active:  '#056EE9',
                    light:   '#EFF6FF',
                    inverse: '#ffffff',
                },
                // Gray scale from Metronic
                gray: {
                    100: '#F9F9F9',
                    200: '#F1F1F4',
                    300: '#DBDFE9',
                    400: '#C4CADA',
                    500: '#99A1B7',
                    600: '#78829D',
                    700: '#4B5675',
                    800: '#252F4A',
                    900: '#071437',
                },
                success: {
                    DEFAULT: '#17C653',
                    light:   '#EEFBF3',
                },
                warning: {
                    DEFAULT: '#F6C000',
                    light:   '#FFFDE7',
                },
                danger: {
                    DEFAULT: '#F8285A',
                    light:   '#FFF0F3',
                },
                info: {
                    DEFAULT: '#7239EA',
                    light:   '#F8F5FF',
                },
                // LMS brand (kept for accent use)
                lms: {
                    navy:  '#1B3D8C',
                    amber: '#F5A623',
                },
            },
            borderRadius: {
                'xl':  '0.75rem',
                '2xl': '1rem',
            },
            boxShadow: {
                'card': '0 3px 4px 0 rgba(0,0,0,.03)',
                'card-hover': '0 9px 16px 0 rgba(0,0,0,.08)',
            },
            fontFamily: {
                sans: ['Inter', 'Figtree', 'system-ui', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
