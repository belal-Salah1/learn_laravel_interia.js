import './bootstrap';
import { createApp, h } from 'vue'
import { createInertiaApp , Head , Link } from '@inertiajs/vue3'
import layout from './layouts/layout.vue'

createInertiaApp({
    title: title => `${title} - My App`,
    resolve: name => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true })
        let page=  pages[`./Pages/${name}.vue`]
        page.default.layout = page.default.layout || layout;
        return page
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .component('Head', Head)
            .component('Link', Link)
            .mount(el)
    },

    progress: {
        delay: 250,
        includeCSS: false,
        showSpinner: true,
    },
})