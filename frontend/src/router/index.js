import { createRouter, createWebHistory } from 'vue-router'
import BasinsPage from '../pages/BasinsPage.vue'

export default createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/', redirect: '/basins' },
        { path: '/basins', component: BasinsPage },
    ],
})
