<template lang="">
    <div>
        <!-- ============= Section All Form Area Start =============== -->
        <section class="">
            <div class="form-area">
                <div class="section-container">
                    <v-row>
                        <v-col lg="12" xl="12" md="12">
                            <v-row class="align-items-center">
                                <v-col cols="6" md="6" lg="6">
                                    <div class="form-top-title">
                                        <h3>
                                            <i class="fa-solid fa-globe"></i>
                                            Account Purpose
                                        </h3>
                                    </div>
                                </v-col>

                                <v-col cols="6" md="6" lg="6" class="">
                                    <div
                                        class="d-flex justify-end align-items-center mt-2"
                                    >
                                        <span @click="openCreateDialog()">
                                            <button class="create__button">
                                                <i class="fa-solid fa-plus"></i>
                                                Add Item
                                            </button>
                                        </span>
                                    </div>
                                </v-col>
                            </v-row>
                            <!-- end Heading -->
                        </v-col>
                    </v-row>

                    <v-row class="justify-center">
                        <v-col cols="6" md="6">
                            <div class="table-responsive">
                                <div class="form-body">
                                    <v-row class="mb-1 justify-end">
                                        <v-col cols="6">
                                            <v-text-field
                                                v-model="search"
                                                append-icon="mdi-magnify"
                                                label="Search"
                                                single-line
                                                hide-details
                                            ></v-text-field>
                                        </v-col>
                                    </v-row>

                                    <v-data-table
                                        :headers="headers"
                                        :loading="isLoading"
                                        :items="desserts"
                                        :search="search"
                                        :items-per-page="15"
                                        class="elevation-1"
                                    >
                                        <!-- SL No Slot -->
                                        <template v-slot:item.sn="{ index }">
                                            {{ index + 1 }} 
                                        </template>

                                        <template v-slot:item.title="{ item }">
                                          <router-link
                                            :to="{
                                              name: 'admin_purpose_detail',
                                              params: { slug: item.slug },
                                            }"
                                            >{{ item.title }}</router-link
                                          >
                                        </template>

                                        <!-- <template
                                            v-slot:item.actions="{ item }"
                                        >
                                            <v-icon
                                                small
                                                class="mr-2"
                                                @click="editItem(item.id)"
                                            >
                                                mdi-pencil
                                            </v-icon>
                                        </template> -->
                                    </v-data-table>
                                </div>
                            </div>
                        </v-col>
                    </v-row>

                    <!-- dialog -->
                    <v-dialog
                        v-model="create_dialog"
                        persistent
                        max-width="600px"
                    >
                        <v-card>
                            <v-card-title>
                                <span class="text-h5">
                                    {{ id == "" ? "Add" : "Edit" }} Item
                                </span>
                            </v-card-title>
                            <form
                                @submit.prevent="storeUpdate"
                                @keydown="form.onKeydown($event)"
                                enctype="multipart/form-data"
                                ref="create_dialog"
                            >
                                <v-card-text class="custom_popup_card">
                                    <v-container class="custom_popup_container">
                                        <v-row>
                                            <v-col cols="12">
                                                <v-text-field
                                                    label="Name"
                                                    v-model="form.title"
                                                    dense
                                                    outlined
                                                    required
                                                ></v-text-field>
                                                <has-error
                                                    :form="form"
                                                    field="title"
                                                ></has-error>
                                            </v-col>
                                        </v-row>
                                    </v-container>
                                </v-card-text>
                                <v-card-actions class="justify-center">
                                    <v-btn
                                        class=""
                                        type="submit"
                                        color="primary"
                                    >
                                        <v-progress-circular
                                            v-if="loading"
                                            indeterminate
                                            color="primary"
                                            style="
                                                width: 20px;
                                                height: 20px;
                                                margin-right: 10px;
                                            "
                                        ></v-progress-circular
                                        >Save
                                    </v-btn>
                                    <v-btn
                                        color="blue darken-1"
                                        text
                                        @click="create_dialog = false"
                                    >
                                        Close
                                    </v-btn>
                                </v-card-actions>
                            </form>
                        </v-card>
                    </v-dialog>
                    <!-- dialog -->
                </div>
            </div>
        </section>
        <!-- ============= Section All Form Area End =============== -->
    </div>
</template>
<!-- script -->
<script>
import Form from "vform";
import { HasError } from "vform/src/components/bootstrap5";
Vue.component(HasError.name, HasError);
export default {
    data() {
        return {
            create_dialog: false,
            isLoading: false,
            selected: [],
            search: "",
            headers: [
                { text: "SL No", value: "sn" },
                { text: "Title", value: "title" },
                // { text: "Actions", value: "actions", width: "10%" },
            ],
            form: new Form({
                title: "",
            }),
            desserts: [],
            id: "",
            loading: false,
        };
    },

    /* methods */
    methods: {
        getItems() {
            (this.isLoading = true),
                axios
                    .get("/api/admin/account-purpose")
                    .then((resp) => {
                        console.log(resp);
                        if (resp.data.status == true) {
                            this.desserts = resp.data.purpose_list;
                            this.isLoading = false;
                        }
                    })
                    .catch((error) => {
                        this.$toastr.e(error.response.data.message);
                    });
        },

        openCreateDialog() {
            this.id = "";
            this.form.title = "";
            this.create_dialog = true;
        },

        /* Store & Update */
        storeUpdate() {
            // updated
            if (this.id) {
                this.form
                    .put("/api/admin/account-purpose/" + this.id)
                    .then((resp) => {
                        console.log(resp);
                        if (resp.data.status == true) {
                            this.$toasted.show(resp.data.message, {
                                type: "success",
                                position: "top-center",
                                duration: 4000,
                            });
                            this.create_dialog = false;
                            this.getItems();
                            this.$refs.create_dialog.reset();
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        this.error = error;
                    });
            }
            // store
            else {
                this.form
                    .post("/api/admin/account-purpose")
                    .then((resp) => {
                        console.log(resp);
                        if (resp.data.status == true) {
                            this.$toasted.show(resp.data.message, {
                                type: "success",
                                position: "top-center",
                                duration: 4000,
                            });
                            this.create_dialog = false;
                            this.getItems();
                            this.$refs.create_dialog.reset();
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        this.error = error;
                    });
            }
        },

        /* Edit Data */
        editItem(id) {
            axios
                .get("/api/admin/account-purpose/" + id)
                .then((resp) => {
                    if (resp.data.status == true) {
                        let data = resp.data.purpose;
                        this.form.title = data.title;
                        this.id = data.id;
                        this.create_dialog = true;
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.$toasted.show(error, {
                        type: "error",
                        position: "top-center",
                        duration: 4000,
                    });
                });
        },
    },

    mounted() {
        this.getItems();
    },
};
</script>
<style lang=""></style>
