<template>
    <nav style="background-color: #8CC600 !important;">
        <v-app-bar class="header_admin" color="#fff" app>
            <v-row>
                <v-col xl="1" lg="1" md="1" sm="1" cols="2">
                    <div class="theme--light" style="cursor: pointer;" @click.stop="drawer = !drawer"><svg
                            xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                            viewBox="0 0 24 24">
                            <path fill="currentColor" d="M3 4h18v2H3zm0 7h18v2H3zm0 7h18v2H3z" />
                        </svg></div>
                </v-col>

                <v-col xl="11" lg="11" md="11" sm="11" cols="10">

                    <div class="user-profile">
                        <a target="_blank" href="/" style="margin-right: 15px;">
                            <img :src="static_image_url + 'static/global.png'" alt="" />
                        </a>
                        <v-menu offset-y>
                            <template v-slot:activator="{ on }">
                                <!-- <button class="dashboard_header_chip">
                  <span class="user"> Admin </span>
                </button> -->
                                <v-avatar color="indigo" text v-on="on" style="
                    cursor: pointer;
                    width: 35px;
                    height: 35px;
                    min-width: 35px;
                  ">
                                    <img :src="image_base_link + generalSetting.logo" alt="" />
                                </v-avatar>
                            </template>
                            <v-list flat>
                                <!-- <v-list-item router to="#" active-class="border">
                  <v-list-item-title>Profile</v-list-item-title>
                </v-list-item> -->
                                <v-list-item @click="logout()" active-class="border">
                                    <v-list-item-title>Logout</v-list-item-title>
                                </v-list-item>
                            </v-list>
                        </v-menu>
                    </div>
                </v-col>
            </v-row>
        </v-app-bar>

        <!-- ====================================== Sidebar Part Start ====================================== -->
        <v-navigation-drawer v-model="drawer" color="#2a3042" app class="darken-4 custom__sidebar">
            <v-layout column align-center>
                <div class="sidebar-brand">
                    <div class="sidebar-logo">
                        <img :src="image_base_link + generalSetting.logo" alt="" />
                    </div>
                    <div class="sidebar-name">
                        <span>humamland
                        </span>
                    </div>
                </div>
            </v-layout>

            <!-- Sidebar part -->
            <v-list dense>

                <v-list-item class="mb-2">
                    <router-link to="/admin/dashboard" class="custom_router_link">
                        <span class="sidebar-menu-icon">
                            <i class="fa-solid fa-house"></i>
                        </span>
                        Dashboard
                    </router-link>
                </v-list-item>

                <!-- ====================================== Sidebar Part Start ====================================== -->

                <!-- account module -->
                <v-list-group class="mb-2">
                    <template v-slot:activator>
                        <div class="custom_dropdown_router_link custom_mb_10">
                            <span class="sidebar-menu-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </span>
                            Account
                        </div>
                        <div class="v-list-item__icon v-list-group__header__append-icon">
                            <i aria-hidden="true" class="v-icon fa-solid fa-angle-down"></i>
                        </div>
                    </template>
                    <router-link :to="{ name: 'admin_balances' }" class="custom_router_sub_link">
                        <span class="ml-3">Balance</span>
                    </router-link>
                    <router-link :to="{ name: 'admin_account_purpose' }" class="custom_router_sub_link">
                        <span class="ml-3">Account Purpose</span>
                    </router-link>
                    <router-link :to="{ name: 'admin_income' }" class="custom_router_sub_link">
                        <span class="ml-3">Income</span>
                    </router-link>
                    <router-link :to="{ name: 'admin_expense' }" class="custom_router_sub_link">
                        <span class="ml-3">Expense</span>
                    </router-link>
                </v-list-group>
                <!-- account module -->

                <!-- project module -->
                <v-list-group class="mb-2">
                    <template v-slot:activator>
                        <div class="custom_dropdown_router_link custom_mb_10">
                            <span class="sidebar-menu-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </span>
                            Project
                        </div>
                        <div class="v-list-item__icon v-list-group__header__append-icon">
                            <i aria-hidden="true" class="v-icon fa-solid fa-angle-down"></i>
                        </div>
                    </template>
                    <router-link :to="{ name: 'admin_categories' }" class="custom_router_sub_link">
                        <span class="ml-3">Category</span>
                    </router-link>
                    <router-link :to="{ name: 'admin_project_create' }" class="custom_router_sub_link">
                        <span class="ml-3">Add</span>
                    </router-link>
                    <router-link :to="{ name: 'admin_project_list' }" class="custom_router_sub_link">
                        <span class="ml-3">Manage</span>
                    </router-link>
                </v-list-group>

                <!-- project module -->
                <v-list-group class="mb-2">
                    <template v-slot:activator>
                        <div class="custom_dropdown_router_link custom_mb_10">
                            <span class="sidebar-menu-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </span>
                            Project Director
                        </div>
                        <div class="v-list-item__icon v-list-group__header__append-icon">
                            <i aria-hidden="true" class="v-icon fa-solid fa-angle-down"></i>
                        </div>
                    </template>
                    <router-link :to="{ name: 'admin_project_director_create' }" class="custom_router_sub_link">
                        <span class="ml-3">Create</span>
                    </router-link>
                    <router-link :to="{ name: 'admin_project_director_list' }" class="custom_router_sub_link">
                        <span class="ml-3">List</span>
                    </router-link>
                </v-list-group>

                <!-- project module -->
                <v-list-group class="mb-2">
                    <template v-slot:activator>
                        <div class="custom_dropdown_router_link custom_mb_10">
                            <span class="sidebar-menu-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </span>
                            Team Member
                        </div>
                        <div class="v-list-item__icon v-list-group__header__append-icon">
                            <i aria-hidden="true" class="v-icon fa-solid fa-angle-down"></i>
                        </div>
                    </template>
                    <router-link :to="{ name: 'admin_team_member_create' }" class="custom_router_sub_link">
                        <span class="ml-3">Create</span>
                    </router-link>
                    <router-link :to="{ name: 'admin_team_member_list' }" class="custom_router_sub_link">
                        <span class="ml-3">List</span>
                    </router-link>
                </v-list-group>



                <!-- sms module -->
                <v-list-group class="mb-2">
                    <template v-slot:activator>
                        <div class="custom_dropdown_router_link custom_mb_10">
                            <span class="sidebar-menu-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </span>
                            SMS CAMPAIGN
                        </div>
                        <div class="v-list-item__icon v-list-group__header__append-icon">
                            <i aria-hidden="true" class="v-icon fa-solid fa-angle-down"></i>
                        </div>
                    </template>
                    <router-link :to="{ name: 'admin_sms_campaign' }" class="custom_router_sub_link">
                        <span class="ml-3">SMS CAMPAIGN</span>
                    </router-link>
                </v-list-group>


                <!-- client module -->
                <v-list-group class="mb-2">
                    <template v-slot:activator>
                        <div class="custom_dropdown_router_link custom_mb_10">
                            <span class="sidebar-menu-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </span>
                            Clients List
                        </div>
                        <div class="v-list-item__icon v-list-group__header__append-icon">
                            <i aria-hidden="true" class="v-icon fa-solid fa-angle-down"></i>
                        </div>
                    </template>
                    <router-link :to="{ name: 'admin_client_list' }" class="custom_router_sub_link">
                        <span class="ml-3">Clients List</span>
                    </router-link>
                </v-list-group>

                <v-list-group class="mb-2">
                    <template v-slot:activator>
                        <div class="custom_dropdown_router_link custom_mb_10">
                            <span class="sidebar-menu-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </span>
                            Documentation
                        </div>
                        <div class="v-list-item__icon v-list-group__header__append-icon">
                            <i aria-hidden="true" class="v-icon fa-solid fa-angle-down"></i>
                        </div>
                    </template>
                    <router-link :to="{ name: 'admin_documentation_index' }" class="custom_router_sub_link">
                        <span class="ml-3">Documentation List</span>
                    </router-link>
                </v-list-group>

                <!-- Web Site Module -->
                <!-- <v-list-group class="mb-2">
                        <template v-slot:activator>
                            <div class="custom_dropdown_router_link custom_mb_10">
                                <span class="sidebar-menu-icon">
                                    <i class="fa-solid fa-file-invoice-dollar"></i>
                                </span>
                                Website Module
                            </div>
                            <div class="v-list-item__icon v-list-group__header__append-icon">
                                <i aria-hidden="true" class="v-icon fa-solid fa-angle-down"></i>
                            </div>
                        </template>
                        <router-link :to="{ name: 'admin_banner_list' }" class="custom_router_sub_link">
                            <span class="ml-3">Banners</span>
                        </router-link>
                        <router-link :to="{ name: 'admin_general_setting' }" class="custom_router_sub_link">
                            <span class="ml-3">General Setting</span>
                        </router-link>
                        <router-link :to="{ name: 'admin_page_list' }" class="custom_router_sub_link">
                            <span class="ml-3">Page</span>
                        </router-link>
                    </v-list-group> -->


                <!-- Web Site Module -->
                <v-list-group class="mb-2">
                    <template v-slot:activator>
                        <div class="custom_dropdown_router_link custom_mb_10">
                            <span class="sidebar-menu-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </span>
                            Website Module
                        </div>
                        <div class="v-list-item__icon v-list-group__header__append-icon">
                            <i aria-hidden="true" class="v-icon fa-solid fa-angle-down"></i>
                        </div>
                    </template>
                    <router-link :to="{ name: 'admin_banner_list' }" class="custom_router_sub_link">
                        <span class="ml-3">Banners</span>
                    </router-link>
                    <router-link :to="{ name: 'admin_general_setting' }" class="custom_router_sub_link">
                        <span class="ml-3">General Setting</span>
                    </router-link>
                    <router-link :to="{ name: 'admin_page_list' }" class="custom_router_sub_link">
                        <span class="ml-3">About</span>
                    </router-link>

                    <router-link :to="{ name: 'admin_gallery_list' }" class="custom_router_sub_link">
                        <span class="ml-3">Gallery</span>
                    </router-link>

                    <router-link :to="{ name: 'admin_review_list' }" class="custom_router_sub_link">
                        <span class="ml-3">Review</span>
                    </router-link>


                    <router-link :to="{ name: 'admin_contact_list' }" class="custom_router_sub_link">
                        <span class="ml-3">Contact Message</span>
                    </router-link>


                </v-list-group>

                <!-- Admin Module -->
                <v-list-group class="mb-2">
                    <template v-slot:activator>
                        <div class="custom_dropdown_router_link custom_mb_10">
                            <span class="sidebar-menu-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </span>
                            Admin
                        </div>
                        <div class="v-list-item__icon v-list-group__header__append-icon">
                            <i aria-hidden="true" class="v-icon fa-solid fa-angle-down"></i>
                        </div>
                    </template>

                    <router-link :to="{ name: 'add_admin' }" class="custom_router_sub_link">
                        <span class="ml-3">Add Admin</span>
                    </router-link>
                    <router-link :to="{ name: 'all_admin' }" class="custom_router_sub_link">
                        <span class="ml-3">All Admin</span>
                    </router-link>

                </v-list-group>
            </v-list>
            <!-- Sidebar part -->
        </v-navigation-drawer>
        <!-- ====================================== Sidebar Part End ====================================== -->
    </nav>
</template>
<script>
export default {
    created() {
        this.$store.dispatch("authenticate_check");
        this.$store.dispatch("getGeneralSetting");
    },

    computed: {
        generalSetting() {
            return this.$store.getters.general_setting;
        },
    },

    data() {
        return {
            drawer: true,
            static_image_url: this.$store.state.static_image_link,
            image_base_link: this.$store.state.image_base_link,
        };
    },
    /* ========================== Methods ========================== */
    methods: {
        logout() {
            axios
                .get("/api/admin/logout")
                .then((resp) => {
                    if (resp.data.status == true) {
                        this.$store.dispatch("admin");
                        this.$toasted.show("Logout successfully ! you are back soon .", {
                            type: "error",
                            position: "top-center",
                            duration: 10000,
                        });
                    }
                })
                .catch(() => {
                    this.$toasted.show("some thing want to wrong", {
                        type: "error",
                        position: "top-center",
                        duration: 4000,
                    });
                });
        },
    },
};
</script>
<style scoped>
.border {
    border-left: 4px solid #0ba518;
}

.v-application--is-ltr .v-list-item__action:first-child,
.v-application--is-ltr .v-list-item__icon:first-child {
    margin-right: 10px;
}

.v-list-group__items {
    margin-left: 5px !important;
}
</style>