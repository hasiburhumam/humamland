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
                                            Expense Records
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
                        <v-col cols="12" md="12">
                            <div class="table-responsive">
                                <div class="form-body">
                                    <v-row class="mb-2 justify-end">
                                        <v-col cols="12" lg="5" md="5" sm="12">
                                            <v-row>
                                                <v-col>
                                                    <v-menu
                                                        v-model="menu"
                                                        :close-on-content-click="
                                                            false
                                                        "
                                                        :nudge-right="40"
                                                        transition="scale-transition"
                                                        offset-y
                                                        min-width="auto"
                                                    >
                                                        <template
                                                            v-slot:activator="{
                                                                on,
                                                                attrs,
                                                            }"
                                                        >
                                                            <v-text-field
                                                                v-model="
                                                                    start_date
                                                                "
                                                                label="Start Date"
                                                                prepend-icon="mdi-calendar"
                                                                readonly
                                                                outlined
                                                                dense
                                                                v-bind="attrs"
                                                                v-on="on"
                                                            ></v-text-field>
                                                        </template>
                                                        <v-date-picker
                                                            v-model="start_date"
                                                            @input="
                                                                menu = false
                                                            "
                                                        ></v-date-picker>
                                                    </v-menu>
                                                </v-col>

                                                <v-col>
                                                    <v-menu
                                                        v-model="menu2"
                                                        :close-on-content-click="
                                                            false
                                                        "
                                                        :nudge-right="40"
                                                        transition="scale-transition"
                                                        offset-y
                                                        min-width="auto"
                                                    >
                                                        <template
                                                            v-slot:activator="{
                                                                on,
                                                                attrs,
                                                            }"
                                                        >
                                                            <v-text-field
                                                                v-model="
                                                                    end_date
                                                                "
                                                                label="End Date"
                                                                prepend-icon="mdi-calendar"
                                                                readonly
                                                                v-bind="attrs"
                                                                dense
                                                                outlined
                                                                v-on="on"
                                                            ></v-text-field>
                                                        </template>
                                                        <v-date-picker
                                                            v-model="end_date"
                                                            @input="
                                                                menu2 = false
                                                            "
                                                        ></v-date-picker>
                                                    </v-menu>
                                                </v-col>
                                            </v-row>
                                        </v-col>
                                    </v-row>

                                    <v-data-table
                                        :headers="headers"
                                        :items="desserts.data"
                                        hide-default-footer
                                        :loading="isLoading"
                                        loading-text="Loading... please wait"
                                        class="elevation-1"
                                    >
                                        <template v-slot:item.sn="{ index }">
                                            {{ index + 1 }}
                                        </template>

                                        <template
                                            v-slot:item.titleOfIncome="{ item }"
                                        >
                                            <span v-if="item.purpose">{{
                                                item.purpose.title
                                            }}</span>
                                        </template>

                                        <template
                                            v-slot:item.description="{ item }"
                                        >
                                            <span
                                                v-if="item.comment.length > 30"
                                            >
                                                {{
                                                    item.comment.substring(
                                                        0,
                                                        30
                                                    ) + "..."
                                                }}
                                            </span>

                                            <span v-else>
                                                {{ item.comment }}
                                            </span>
                                        </template>

                                        <template
                                            v-slot:item.createBy="{ item }"
                                        >
                                            <span v-if="item.create_by">
                                                {{ item.create_by.name }} <br />
                                                <strong>{{
                                                    item.create_by.phone
                                                }}</strong>
                                            </span>
                                        </template>

                                        <template
                                            v-slot:item.paid_by="{ item }"
                                        >
                                            <span v-if="item.balance">
                                                {{ item.balance.name }}
                                            </span>
                                        </template>

                                        <template
                                            v-slot:item.actions="{ item }"
                                        >
                                            <div v-if="item.status == 'lock'">
                                                <span>Locked</span>
                                            </div>
                                            <div
                                                class="d-flex justify-center"
                                                v-else
                                            >
                                                <a
                                                    @click="editItem(item.id)"
                                                    class="form-edit-icon bg-primary mr-1 ml-1"
                                                    title="edit"
                                                    ><i
                                                        class="fa-solid fa-pen-to-square fa-beat"
                                                    ></i
                                                ></a>
                                            </div>
                                        </template>
                                    </v-data-table>

                                    <!-- Pagination -->
                                    <v-row class="mt-3">
                                        <v-col cols="1">
                                            <v-select
                                                dense
                                                v-model="pageSize"
                                                item-text="name"
                                                item-value="id"
                                                item-key="id"
                                                @change="getItems()"
                                                :items="perPageData"
                                            >
                                            </v-select>
                                        </v-col>
                                        <v-col cols="5">
                                            <div class="pagination__wrapper">
                                                <v-pagination
                                                    v-model="pageNumber"
                                                    :length="pageItem"
                                                    :total-visible="5"
                                                    @input="getItems()"
                                                    circle
                                                ></v-pagination>
                                            </div>
                                        </v-col>
                                        <v-col cols="6" class="text-right">
                                            <small>
                                                Total Items
                                                {{ totalItems }}</small
                                            >
                                        </v-col>
                                    </v-row>
                                    <!-- Pagination -->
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
                                method="post"
                            >
                                <v-card-text class="custom_popup_card">
                                    <v-container class="custom_popup_container">
                                        <v-row>
                                            <v-col cols="12">
                                                <label for=""
                                                    >Balance
                                                    <span class="req_star"
                                                        >*</span
                                                    ></label
                                                >
                                                <v-autocomplete
                                                    :items="balance_list"
                                                    item-value="id"
                                                    item-key="id"
                                                    v-model="form.balance_id"
                                                    outlined
                                                    item-text="name"
                                                    dense
                                                    placeholder="Search Balance ..."
                                                    required
                                                >
                                                    <template #item="{ item }">
                                                        <div>
                                                            {{ item.name }}
                                                            (
                                                            {{ item.amount }}
                                                            )
                                                        </div>
                                                    </template>
                                                </v-autocomplete>
                                                <has-error
                                                    :form="form"
                                                    field="balance_id"
                                                ></has-error>
                                            </v-col>

                                            <v-col cols="12">
                                                <label for=""
                                                    >Projects
                                                    <span class="req_star"
                                                        >*</span
                                                    ></label
                                                >
                                                <v-autocomplete
                                                    :items="projects"
                                                    item-value="id"
                                                    item-key="id"
                                                    v-model="form.purpose"
                                                    outlined
                                                    item-text="name"
                                                    dense
                                                    placeholder="Search Purpose ..."
                                                    required
                                                >
                                                </v-autocomplete>
                                                <has-error
                                                    :form="form"
                                                    field="purpose"
                                                ></has-error>
                                            </v-col>

                                            <v-col cols="12">
                                                <label for=""
                                                    >Date
                                                    <span class="req_star"
                                                        >*</span
                                                    ></label
                                                >
                                                <v-menu
                                                    v-model="menu3"
                                                    :close-on-content-click="
                                                        false
                                                    "
                                                    :nudge-right="40"
                                                    transition="scale-transition"
                                                    offset-y
                                                    min-width="auto"
                                                >
                                                    <template
                                                        v-slot:activator="{
                                                            on,
                                                            attrs,
                                                        }"
                                                    >
                                                        <v-text-field
                                                            v-model="form.date"
                                                            label="Picker without buttons"
                                                            prepend-icon="mdi-calendar"
                                                            readonly
                                                            outlined
                                                            dense
                                                            v-bind="attrs"
                                                            v-on="on"
                                                        ></v-text-field>
                                                    </template>
                                                    <v-date-picker
                                                        v-model="form.date"
                                                        @input="menu3 = false"
                                                    ></v-date-picker>
                                                </v-menu>
                                                <has-error
                                                    :form="form"
                                                    field="date"
                                                ></has-error>
                                            </v-col>

                                            <v-col cols="12">
                                                <label for=""
                                                    >Amount
                                                    <span class="req_star"
                                                        >*</span
                                                    ></label
                                                >
                                                <v-text-field
                                                    dense
                                                    outlined
                                                    placeholder="e.g 1000"
                                                    required
                                                    type="number"
                                                    v-model="form.amount"
                                                ></v-text-field>
                                                <has-error
                                                    :form="form"
                                                    field="amount"
                                                ></has-error>
                                            </v-col>

                                            <v-col cols="12">
                                                <label for=""
                                                    >Description</label
                                                >
                                                <v-textarea
                                                    dense
                                                    outlined
                                                    placeholder="Description"
                                                    required
                                                    v-model="form.comments"
                                                >
                                                </v-textarea>

                                                <has-error
                                                    :form="form"
                                                    field="comments"
                                                ></has-error>
                                            </v-col>

                                            <v-col cols="12">
                                                <div class="mb-2">
                                                    <label for=""
                                                        >Image
                                                        <span class="req_star"
                                                            >*</span
                                                        ></label
                                                    >
                                                    <div
                                                        class="image_box_wrapper"
                                                    >
                                                        <v-text-field
                                                            label="Select Image"
                                                            @click="pickFile"
                                                            v-model="
                                                                form.imageName
                                                            "
                                                            dense
                                                            outlined
                                                            prepend-icon="mdi-file-image"
                                                        ></v-text-field>
                                                        <input
                                                            type="file"
                                                            style="
                                                                display: none;
                                                            "
                                                            ref="image"
                                                            accept="image/jpeg, image/jpg, image/png"
                                                            @change="
                                                                onFilePicked
                                                            "
                                                        />
                                                        <br />
                                                        <img
                                                            :src="form.imageUrl"
                                                            v-if="form.imageUrl"
                                                            class="preview_image"
                                                        />
                                                    </div>
                                                </div>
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
            headers: [
                { text: "SL No", value: "sn", width: "7%", align: "center" },
                {
                    text: "Date",
                    value: "date",
                    align: "center",
                },
                {
                    text: "Project",
                    value: "project.name",
                    align: "center",
                },
                {
                    text: "Paid By",
                    value: "paid_by",
                    align: "center",
                },

                {
                    text: "Amount",
                    value: "amount",
                    align: "center",
                },

                {
                    text: "Create By",
                    value: "createBy",
                    align: "center",
                },

                {
                    text: "Actions",
                    value: "actions",
                    width: "15%",
                    align: "center",
                },
            ],
            form: new Form({
                balance_id: "",
                purpose: "",
                date: new Date(
                    Date.now() - new Date().getTimezoneOffset() * 60000
                )
                    .toISOString()
                    .substr(0, 10),
                amount: "",
                comments: "",
                imageName: "",
                imageUrl: "",
                imageFile: null,
            }),
            desserts: [],
            // projects: [],
            id: "",
            loading: false,
            menu: false,
            menu2: false,
            menu3: false,
            start_date: "",
            end_date: "",
            /* pagination */
            totalItems: 0,
            pageNumber: 1,
            pageSize: 10,
            pageItem: 0,
            perPageData: this.$store.state.perPageData,
            /* pagination */
        };
    },

    /* methods */
    methods: {
        /* Image Upload */
        pickFile() {
            this.$refs.image.click();
        },

        onFilePicked(e) {
            const files = e.target.files;
            if (files[0] !== undefined) {
                this.form.imageName = files[0].name;
                if (this.form.imageName.lastIndexOf(".") <= 0) {
                    return;
                }
                const fr = new FileReader();
                fr.readAsDataURL(files[0]);
                fr.addEventListener("load", () => {
                    this.form.imageUrl = fr.result;
                    this.form.imageFile = files[0];
                });
            } else {
                this.form.imageName = "";
                this.form.imageFile = "";
                this.form.imageUrl = "";
            }
        },
        /* Image Upload */
        getItems() {
            (this.isLoading = true),
                axios
                    .get("/api/admin/debit-cashbooks", {
                        params: {
                            start_date: this.start_date,
                            end_date: this.end_date,
                            perPage: this.pageSize,
                        },
                    })
                    .then((resp) => {
                        console.log(resp);

                        if (resp.data.status == true) {
                            this.desserts = resp.data.expense_list;
                            this.totalItems = resp.data.expense_list.total;
                            this.pageItem = resp.data.expense_list.last_page;
                            this.isLoading = false;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
        },

        openCreateDialog() {
            this.id = "";
            this.form.balance_id = "";
            this.form.purpose = "";
            this.form.date = new Date(
                Date.now() - new Date().getTimezoneOffset() * 60000
            )
                .toISOString()
                .substr(0, 10);
            this.form.amount = "";
            this.form.comments = "";
            this.create_dialog = true;
        },

        /*************  ✨ Windsurf Command 🌟  *************/
        /* Store & Update */
        storeUpdate() {
            // updated
            if (this.id) {
                let formData = new FormData();
                formData.append("balance_id", this.form.balance_id);
                formData.append("purpose", this.form.purpose);
                formData.append("date", this.form.date);
                formData.append("amount", this.form.amount);
                formData.append("comments", this.form.comments);

                if (this.form.imageFile) {
                    formData.append("imageFile", this.form.imageFile);
                }

                axios
                    .post("/api/admin/debit-cashbooks/" + this.id, formData, {
                        headers: {
                            "Content-Type": "multipart/form-data",
                        },
                    })
                    .then((resp) => {
                        // console.log(resp);
                        if (resp.data.status == true) {
                            this.$toasted.show(resp.data.message, {
                                type: "success",
                                position: "top-center",
                                duration: 4000,
                            });
                            this.create_dialog = false;
                            this.getItems();
                            this.$store.dispatch("getBalances");
                            this.$refs.create_dialog.reset();
                        } else if (resp.data.status == false) {
                            this.$toasted.show(resp.data.message, {
                                type: "error",
                                position: "top-center",
                                duration: 4000,
                            });
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        if (error.response && error.response.data.errors) {
                            // Handle validation errors
                            this.form.errors.set(error.response.data.errors);
                        } else {
                            this.$toasted.show("An error occurred", {
                                type: "error",
                                position: "top-center",
                                duration: 4000,
                            });
                        }
                        this.error = error;
                    });
            }
            // store
            else {
                if (!this.form || !this.form.balance_id) {
                    this.$toasted.show("Please select a balance", {
                        type: "error",
                        position: "top-center",
                        duration: 4000,
                    });
                    return;
                }

                this.form
                    .post("/api/admin/debit-cashbooks", {
                        headers: {
                            "Content-Type": "multipart/form-data",
                        },
                    })
                    .then((resp) => {
                        // console.log("resp-----------------", resp);
                        if (resp.data.status == true) {
                            this.$toasted.show(resp.data.message, {
                                type: "success",
                                position: "top-center",
                                duration: 4000,
                            });
                            this.create_dialog = false;
                            this.getItems();
                            this.$store.dispatch("getBalances");
                            this.$refs.create_dialog.reset();
                        } else {
                            this.$toasted.show(resp.data.message, {
                                type: "error",
                                position: "top-center",
                                duration: 4000,
                            });
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        if (error.response && error.response.data.errors) {
                            // Handle validation errors
                            this.form.errors.set(error.response.data.errors);
                        } else {
                            this.$toasted.show("An error occurred", {
                                type: "error",
                                position: "top-center",
                                duration: 4000,
                            });
                        }
                        this.error = error;
                    });
            }
        },
        /*******  5b3105ff-1464-416b-aac1-e161d4758278  *******/

        /* Edit Data */
        editItem(id) {
            axios
                .get("/api/admin/debit-cashbooks/" + id)
                .then((resp) => {
                    if (resp.data.status == true) {
                        let data = resp.data.expense;
                        this.form.balance_id = data.balance_id;
                        this.form.purpose = data.purpose;
                        this.form.date = data.date;
                        this.form.amount = data.amount;
                        this.form.comments = data.comments;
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

    watch: {
        start_date: function (value) {
            if (value.length > 1) {
                this.getItems();
            }
        },
        end_date: function (value) {
            if (value.length > 1) {
                this.getItems();
            }
        },
        amount: function (value) {
            this.form.amount = value;
        },
    },

    // computed
    computed: {
        balance_list() {
            return this.$store.getters.balances;
        },

        account_purposes() {
            return this.$store.getters.account_purpose;
        },

        projects() {
            return this.$store.getters.projects;
        },
    },

    mounted() {
        this.getItems();
        this.$store.dispatch("getBalances");
        this.$store.dispatch("getAccountPurpose");
        this.$store.dispatch("getProjects");
    },
};
</script>
<style lang=""></style>
