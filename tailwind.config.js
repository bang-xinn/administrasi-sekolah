import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                // DESIGN.md: Inter for body and UI. Satoshi is not available, so
                // display headings reuse Inter at weight 500 with tighter tracking.
                sans: ['Inter', 'system-ui', ...defaultTheme.fontFamily.sans],
                mono: ['"Geist Mono"', '"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                // Owner direction: obsidian and ice grey are the two primaries,
                // racing red is the only accent. Shades stay inside those families.
                canvas: '#111217',
                paper: '#1B1E25',
                ash: '#5D6572',
                smoke: '#7D8996',
                pebble: '#626A77',
                ink: {
                    950: '#F1F5F8',
                    900: '#DFE5EB',
                    800: '#CDD6DE',
                    700: '#B7C1CC',
                    600: '#A7B3BF',
                    500: '#8E9AA7',
                    400: '#7D8996',
                },
                // #EF233C fails AA as small text on obsidian, so text and rings
                // use its lighter shade while fills keep the exact racing red.
                electric: '#FF5A6E',
                sapphire: '#EF233C',
                mint: '#1B222A',

                // Functional shades reuse the same families; no fourth hue enters.
                green: {
                    50: '#1B222A',
                    200: '#5D6572',
                    600: '#CDD6DE',
                    700: '#DFE5EB',
                    800: '#F1F5F8',
                },
                blue: {
                    50: '#1B222A',
                    200: '#5D6572',
                    800: '#DFE5EB',
                },
                amber: {
                    50: '#2A1218',
                    200: '#C04355',
                    800: '#FF7A88',
                },
                red: {
                    50: '#2A1218',
                    100: '#3A1820',
                    200: '#C04355',
                    500: '#EF233C',
                    600: '#FF5A6E',
                    700: '#FF7A88',
                },

                brand: {
                    bar: '#1B1E25',
                    border: '#5D6572',
                    text: '#DFE5EB',
                    secondary: '#A7B3BF',
                    muted: '#8E9AA7',
                    dashed: '#626A77',
                    accent: '#EF233C',
                },
                btn: {
                    primary: {
                        bg: '#EF233C',
                        hover: '#FF3A50',
                        border: '#EF233C',
                        text: '#000000',
                    },
                    outline: {
                        bg: '#111217',
                        hover: '#1B1E25',
                        border: '#5D6572',
                        text: '#DFE5EB',
                    },
                },
                sidebar: {
                    active: {
                        bg: '#2A1218',
                        text: '#FF5A6E',
                    },
                },
            },
        },
    },

    plugins: [forms],
};
