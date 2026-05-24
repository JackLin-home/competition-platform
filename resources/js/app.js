import '../css/app.css';
import './bootstrap';

// 如果你不使用 Inertia 页面渲染（Blade 视图网站），则避免直接初始化 Inertia
// 只有当存在 #app 且配置了 data-page 时才执行 Inertia 创建逻辑
const appElement = document.getElementById('app');
if (appElement && appElement.dataset.page) {
    import('@inertiajs/vue3').then(({ createInertiaApp }) => {
        import('laravel-vite-plugin/inertia-helpers').then(({ resolvePageComponent }) => {
            import('vue').then(({ createApp, h }) => {
                import('../../vendor/tightenco/ziggy').then(({ ZiggyVue }) => {
                    const appName = import.meta.env.VITE_APP_NAME || 'Laravel';
                    createInertiaApp({
                        title: (title) => `${title} - ${appName}`,
                        resolve: (name) =>
                            resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
                        setup({ el, App, props, plugin }) {
                            return createApp({ render: () => h(App, props) })
                                .use(plugin)
                                .use(ZiggyVue)
                                .mount(el);
                        },
                        progress: {
                            color: '#4B5563',
                        },
                    });
                });
            });
        });
    });
} else {
    console.debug('Inertia initialization skipped: no #app with data-page in current page.');
}

