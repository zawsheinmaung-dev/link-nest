import { createInertiaApp } from "@inertiajs/vue3";
import '../css/app.css'

createInertiaApp({
    pages: {
        path: "./Views",
        lazy: true,
    },
});
