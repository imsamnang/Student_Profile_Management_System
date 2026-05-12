import { createRouter, createWebHistory } from 'vue-router';

import HomePage from './pages/Home.vue';
import AboutPage from './pages/About.vue';
import ProgramsPage from './pages/Programs.vue';
import AdmissionsPage from './pages/Admissions.vue';
import NewsPage from './pages/News.vue';
import ContactPage from './pages/Contact.vue';
import NotFoundPage from './pages/NotFound.vue';

export const navItems = [
    { name: 'home', to: '/', label_key: 'nav.home' },
    { name: 'about', to: '/about', label_key: 'nav.about' },
    { name: 'programs', to: '/programs', label_key: 'nav.programs' },
    { name: 'admissions', to: '/admissions', label_key: 'nav.admissions' },
    { name: 'news', to: '/news', label_key: 'nav.news' },
    { name: 'contact', to: '/contact', label_key: 'nav.contact' },
];

const router = createRouter({
    history: createWebHistory('/'),
    routes: [
        { path: '/', name: 'home', component: HomePage },
        { path: '/about', name: 'about', component: AboutPage },
        { path: '/programs', name: 'programs', component: ProgramsPage },
        { path: '/admissions', name: 'admissions', component: AdmissionsPage },
        { path: '/news', name: 'news', component: NewsPage },
        { path: '/contact', name: 'contact', component: ContactPage },
        { path: '/:pathMatch(.*)*', name: 'not-found', component: NotFoundPage },
    ],
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) return savedPosition;
        return { top: 0 };
    },
});

export default router;
