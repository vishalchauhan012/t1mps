import Vue from 'vue';
import VueRouter from 'vue-router';
Vue.use(VueRouter);
import routes from './routes';
const router =  new VueRouter({
    mode: 'history',
    linkExactActiveClass: "font-weight-bold",
    base: '/',
    routes,
});

export default  router;

router.beforeEach((to, from, next) => {
    NProgress.start()
    NProgress.set(0.1)
    next()
})
router.afterEach(() => {
    setTimeout(() => NProgress.done(), 500)
})
