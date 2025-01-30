import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        container:{
            center: true,
            padding: '2rem'
        },
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors:{
                primary: '#09090b',
                secondary: '#18181b',
                third:'#247D84',
                softBlue:'#B4D9DC',
                wh1:'#EDEEEE',
                blue:'#081E24',
                grey2:'#4E4D4D'

            },
            screens: {
                '2xl': '1320px'
            }
        },
    },
    plugins: [],
};
