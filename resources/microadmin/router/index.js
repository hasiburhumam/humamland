import Vue from "vue";
import VueRouter from "vue-router";
import store from "../store";
Vue.use(VueRouter);

const routes = [
    /* ====================== Public Router ====================== */
    {
        path: "/admin/login",
        component: () =>
            import(
                /* webpackChunkName: "admin/admin_login" */ "../views/Login.vue"
            ),
        name: "admin_login",
        meta: {
            title: "Admin | Login",
            isGuest: true,
        },
    },

    /* ====================== Protected Router ====================== */
    {
        path: "/admin",
        redirect: "/admin/dashboard",
        component: () => import("../components/DefaultMaster.vue"),
        meta: { requiresAuth: true },
        children: [
            /* ====================== Start Admin Dashboard Routing ====================== */
            {
                path: "/admin/dashboard",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_dashboard" */ "../views/dashboard/Dashboard.vue"
                    ),
                name: "admin_dashboard",
                meta: {
                    title: "Dashboard",
                },
            },

            /* ====================== Add Admin Routing ====================== */
            {
                path: "/admin/add",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/add_admin" */ "../views/admin/Add.vue"
                    ),
                name: "add_admin",
                meta: {
                    title: "Add Admin",
                },
            },

            /* ====================== All Admin Routing ====================== */
            {
                path: "/admin/all",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/all_admin" */ "../views/admin/Index.vue"
                    ),
                name: "all_admin",
                meta: {
                    title: "All Admin",
                },
            },

            /* ====================== Edit Admin Routing ====================== */
            {
                path: "/admin/edit/:id",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_edit" */ "../views/admin/Edit.vue"
                    ),
                name: "admin_edit",
                meta: {
                    title: "Update Admin",
                },
            },

            /* _____ balance module _____ */
            {
                path: "/admin/balance",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_balances" */ "../views/Account/Balance.vue"
                    ),
                name: "admin_balances",
                meta: {
                    title: "Balance",
                },
            },

            /* _____ account module _____ */
            {
                path: "/admin/account-purpose",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_account_purpose" */ "../views/Account/Purpose.vue"
                    ),
                name: "admin_account_purpose",
                meta: {
                    title: "Account Purpose",
                },
            },

            {
                path: "/admin/account-details/:slug",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_purpose_detail" */ "../views/Account/PurposeDetails.vue"
                    ),
                name: "admin_purpose_detail",
                meta: {
                    title: "Account Purpose Details",
                },
            },

            /* _____ Income module _____ */
            {
                path: "/admin/income",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_income" */ "../views/Account/Income.vue"
                    ),
                name: "admin_income",
                meta: {
                    title: "Income",
                },
            },

            {
                path: "/admin/money/receipt/:id",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_money_receipt" */ "../views/director/MoneyReceipt.vue"
                    ),
                name: "admin_money_receipt",
                meta: {
                    title: "Money Receipt",
                },
            },

            /* _____ Expense module _____ */
            {
                path: "/admin/expense",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_expense" */ "../views/Account/Expense.vue"
                    ),
                name: "admin_expense",
                meta: {
                    title: "Expense",
                },
            },

            /* =================== General Settings ====================== */
            {
                path: "/admin/general-settings",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_general_setting" */ "../views/GeneralSetting/Index.vue"
                    ),
                name: "admin_general_setting",
                meta: {
                    title: "General Settings",
                },
            },

            /* _____ Banners module _____ */
            {
                path: "/admin/banner/list",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_banner_list" */ "../views/banner/Index.vue"
                    ),
                name: "admin_banner_list",
                meta: {
                    title: "Banner List",
                },
            },

            {
                path: "/admin/banner/create",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_banner_create" */ "../views/banner/Create.vue"
                    ),
                name: "admin_banner_create",
                meta: {
                    title: "Banner Create",
                },
            },
            {
                path: "/admin/banner/:id/edit",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_banner_edit" */ "../views/banner/Edit.vue"
                    ),
                name: "admin_banner_edit",
                meta: {
                    title: "Banner Edit",
                },
            },

            /* _____ Page module _____ */
            {
                path: "/admin/page/list",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_page_list" */ "../views/page/Index.vue"
                    ),
                name: "admin_page_list",
                meta: {
                    title: "Page List",
                },
            },

            {
                path: "/admin/page/:id/edit",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_page_edit" */ "../views/page/Edit.vue"
                    ),
                name: "admin_page_edit",
                meta: {
                    title: "Page Edit",
                },
            },

            /* _____ Gallery module _____ */
            {
                path: "/admin/gallery/list",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_gallery_list" */ "../views/gallery/Index.vue"
                    ),
                name: "admin_gallery_list",
                meta: {
                    title: "Gallery List",
                },
            },

            {
                path: "/admin/gallery/:id/edit",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_gallery_edit" */ "../views/gallery/Edit.vue"
                    ),
                name: "admin_gallery_edit",
                meta: {
                    title: "Gallery Edit",
                },
            },

            {
                path: "/admin/gallery/create",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_gallery_create" */ "../views/gallery/Create.vue"
                    ),
                name: "admin_gallery_create",
                meta: {
                    title: "Gallery Create",
                },
            },

            /* _____ Review module _____ */
            {
                path: "/admin/review/list",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_review_list" */ "../views/review/Index.vue"
                    ),
                name: "admin_review_list",
                meta: {
                    title: "Review List",
                },
            },

            {
                path: "/admin/review/:id/edit",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_review_edit" */ "../views/review/Edit.vue"
                    ),
                name: "admin_review_edit",
                meta: {
                    title: "Review Edit",
                },
            },

            {
                path: "/admin/review/create",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_review_create" */ "../views/review/Create.vue"
                    ),
                name: "admin_review_create",
                meta: {
                    title: "Review Create",
                },
            },

            /* _____ Category module _____ */
            {
                path: "/admin/categories",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_categories" */ "../views/categories/Index.vue"
                    ),
                name: "admin_categories",
                meta: {
                    title: "Page List",
                },
            },
            /* _____ Project module _____ */
            {
                path: "/admin/project/list",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_project_list" */ "../views/project/Index.vue"
                    ),
                name: "admin_project_list",
                meta: {
                    title: "Project List",
                },
            },
            {
                path: "/admin/project/create",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_project_create" */ "../views/project/Create.vue"
                    ),
                name: "admin_project_create",
                meta: {
                    title: "Project Create",
                },
            },
            {
                path: "/admin/project/:id/edit",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_project_edit" */ "../views/project/Edit.vue"
                    ),
                name: "admin_project_edit",
                meta: {
                    title: "Project Edit",
                },
            },

            {
                path: "/admin/project/:id/director",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_project_director" */ "../views/project/Director.vue"
                    ),
                name: "admin_project_director",
                meta: {
                    title: "Project Director",
                },
            },

            /* _____ Project director module _____ */
            {
                path: "/admin/project/director/list",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_project_director_list" */ "../views/director/Index.vue"
                    ),
                name: "admin_project_director_list",
                meta: {
                    title: "Project Director List",
                },
            },
            {
                path: "/admin/project/director/create",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_project_director_create" */ "../views/director/Create.vue"
                    ),
                name: "admin_project_director_create",
                meta: {
                    title: "Project Director Create",
                },
            },
            {
                path: "/admin/project/director/:id/edit",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_project_director_edit" */ "../views/director/Edit.vue"
                    ),
                name: "admin_project_director_edit",
                meta: {
                    title: "Project Director Edit",
                },
            },

            {
                path: "/admin/project/director/:id/details",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_project_director_show" */ "../views/director/Details.vue"
                    ),
                name: "admin_project_director_show",
                meta: {
                    title: "Project Director Details",
                },
            },

            /* _____ team member module _____ */
            {
                path: "/admin/team-member/list",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_team_member_list" */ "../views/member/Index.vue"
                    ),
                name: "admin_team_member_list",
                meta: {
                    title: "Team Member List",
                },
            },
            {
                path: "/admin/team-member/create",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_team_member_create" */ "../views/member/Create.vue"
                    ),
                name: "admin_team_member_create",
                meta: {
                    title: "Team Member Create",
                },
            },
            {
                path: "/admin/team-member/:id/edit",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_team_member_edit" */ "../views/member/Edit.vue"
                    ),
                name: "admin_team_member_edit",
                meta: {
                    title: "Team Member Edit",
                },
            },

            {
                path: "/admin/contact/message",
                component: () =>
                    import(
                        /* webpackChunkName: "inventory/admin_contact_list" */ "../views/contact/Index.vue"
                    ),
                name: "admin_contact_list",
                meta: {
                    title: "Contact Message",
                },
            },

            /* _____ sms campaign _____ */
            {
                path: "/admin/sms/campaign",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_sms_campaign" */ "../views/sms/Sms.vue"
                    ),
                name: "admin_sms_campaign",
                meta: {
                    title: "Sms Campaign",
                },
            },

            /* _____ client campaign _____ */
            {
                path: "/admin/client/list",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_client_list" */ "../views/client/Client.vue"
                    ),
                name: "admin_client_list",
                meta: {
                    title: "Client List",
                },
            },

            {
                path: "/admin/client/add",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_client_add" */ "../views/client/Add.vue"
                    ),
                name: "admin_client_add",
                meta: {
                    title: "Client Add",
                },
            },

            {
                path: "/admin/client/edit/:id",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_client_edit" */ "../views/client/Edit.vue"
                    ),
                name: "admin_client_edit",
                meta: {
                    title: "Client Edit",
                },
            },

            /* ____________________ End Router __________________ */

            /* _____ Documentation route _____ */
            {
                path: "/admin/documentation/list",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_documentation_list" */ "../views/documentation/Index.vue"
                    ),
                name: "admin_documentation_index",
                meta: {
                    title: "Documentation List",
                },
            },

            {
                path: "/admin/documentation/add",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_documentation_add" */ "../views/documentation/Add.vue"
                    ),
                name: "admin_documentation_add",
                meta: {
                    title: "Documentation Add",
                },
            },

            {
                path: "/admin/documentation/edit/:id",
                component: () =>
                    import(
                        /* webpackChunkName: "admin/admin_documentation_edit" */ "../views/documentation/Edit.vue"
                    ),
                name: "admin_documentation_edit",
                meta: {
                    title: "Documentation Edit",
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
            name: "admin_login",
        });
    } else if (
        to.matched.some((record) => record.meta.isGuest) &&
        store.state.user.token
    ) {
        next({
            name: "admin_dashboard",
        });
    } else {
        next(); // make sure to always call next()!
    }
});
/* ================= Protected router =================== */

export default router;
