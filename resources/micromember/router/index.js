import Vue from "vue";
import VueRouter from "vue-router";
import store from "../store";
Vue.use(VueRouter);

const routes = [
    /* ====================== Public Router ====================== */
    {
        path: "/member/login",
        component: () =>
            import(
                /* webpackChunkName: "member/member_login" */ "../views/Login.vue"
            ),
        name: "member_login",
        meta: {
            title: "Member | Login",
            isGuest: true,
        },
    },
    {
        path: "/member/register",
        component: () =>
            import(
                /* webpackChunkName: "member/member_register" */ "../views/Register.vue"
            ),
        name: "member_register",
        meta: {
            title: "Member | Register",
            isGuest: true,
        },
    },

    /* ====================== Protected Router ====================== */
    {
        path: "/member",
        redirect: "/member/dashboard",
        component: () => import("../components/DefaultMaster.vue"),
        meta: { requiresAuth: true },
        children: [
            /* ====================== Start member Dashboard Routing ====================== */
            {
                path: "/member/dashboard",
                component: () =>
                    import(
                        /* webpackChunkName: "member/member_dashboard" */ "../views/dashboard/Dashboard.vue"
                    ),
                name: "member_dashboard",
                meta: {
                    title: "Dashboard",
                },
            },


            /* ====================== member list project Routing ====================== */
            {
                path: "/member/list/project",
                component: () =>
                    import(
                        /* webpackChunkName: "member/member_list_project" */ "../views/listProject/list_project.vue"
                    ),
                name: "list_project",
                meta: {
                    title: "List Project",
                },
            },

            /* ====================== member project cost Routing ====================== */
            {
                path: "/member/cost/project",
                component: () =>
                    import(
                        /* webpackChunkName: "member/member_cost_project" */ "../views/listProject/cost_project.vue"
                    ),
                name: "cost_project",
                meta: {
                    title: "Project Cost",
                },
            },


            /* ====================== member project details Routing ====================== */
            {
                path: "/member/project/details/:id",
                component: () =>
                    import(
                        /* webpackChunkName: "member/member_project_details" */ "../views/listProject/project_details.vue"
                    ),
                name: "project_details",
                meta: {
                    title: "Project Details",
                },
            },

            /* _____ End Documentation route _____ */
        ],
    },

    /* ====================== Protected Router ====================== */
];

const router = new VueRouter({
    mode: "history",
    base: __dirname,
    routes,
    scrollBehavior(to, from, savedPosition) {
        return new Promise((resolve, reject) => {
            setTimeout(() => {
                resolve({ x: 0, y: 0 });
            }, 500);
        });
    },
});

/* ================= Admin Middleware router =================== */
router.beforeEach((to, from, next) => {
    if (
        to.matched.some((record) => record.meta.requiresAuth) &&
        !store.state.user.token
    ) {
        next({
            name: "member_login",
        });
    } else if (
        to.matched.some((record) => record.meta.isGuest) &&
        store.state.user.token
    ) {
        next({
            name: "member_dashboard",
        });
    } else {
        next(); // make sure to always call next()!
    }
});
/* ================= Protected router =================== */

export default router;
