import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";
import containerQueries from "@tailwindcss/container-queries";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    darkMode: "class",
    theme: {
        extend: {
            colors: {
                "primary": "#855E42",
                "background-light": "#fafaf9",
                "background-dark": "#1c1917",
                "card-light": "#ffffff",
                "card-dark": "#292524",
                "text-main": "#292524",
                "text-sub": "#57534e",
            },
            fontFamily: {
                "display": ["Manrope", "sans-serif"],
                serif: ['"Playfair Display"', "serif"],
                sans: ['"Plus Jakarta Sans"', "sans-serif"],
            },
            borderRadius: {
                "DEFAULT": "0.5rem",
                "lg": "1rem",
                "xl": "1.5rem",
                "full": "9999px"
            },
            keyframes: {
                float: {
                    "0%, 100%": {
                        transform: "translateY(0px) rotate(6deg)",
                    },
                    "50%": {
                        transform: "translateY(-20px) rotate(6deg)",
                    },
                },
                marquee: {
                    "0%": { transform: "translateX(0)" },
                    "100%": { transform: "translateX(-50%)" },
                },
                fadeInUp: {
                    "0%": {
                        opacity: "0",
                        transform: "translate3d(0, 40px, 0)",
                    },
                    "100%": {
                        opacity: "1",
                        transform: "translate3d(0, 0, 0)",
                    },
                },
            },
            animation: {
                "fade-in-up": "fadeInUp 0.8s both",
                marquee: "marquee 30s linear infinite",
            },
        },
    },

    plugins: [
        forms,
        containerQueries,
    ],
};
