import { createApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';

let activeRestaurantName = 'وب‌سایت رستوران';
let isAdminRoute = window.location.pathname.startsWith('/admin');

const syncContext = (page) => {
    activeRestaurantName = page?.props?.branding?.restaurant_name || activeRestaurantName;
    isAdminRoute = (page?.url || window.location.pathname).startsWith('/admin');
};

router.on('navigate', (event) => syncContext(event.detail.page));

createInertiaApp({
    title: (title) => {
        const suffix = isAdminRoute ? 'پنل مدیریت زیتون' : activeRestaurantName;
        return title ? `${title} | ${suffix}` : suffix;
    },
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
        const path = `./Pages/${name}.vue`;
        if (!pages[path]) {
            throw new Error(`Inertia page not found: ${path}`);
        }
        return pages[path];
    },
    setup({ el, App, props, plugin }) {
        syncContext(props.initialPage);
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: '#293D2F',
    },
});