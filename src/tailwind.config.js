/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                brand: {
                    50: '#fff5f0',
                    100: '#ffe6d9',
                    200: '#ffc9b0',
                    300: '#ffa47d',
                    400: '#ff7443',
                    500: '#ee4d2d',
                    600: '#d73211',
                    700: '#b3240a',
                    800: '#8f1f0f',
                    900: '#731d10',
                },
            },
        },
    },
    plugins: [],
};
