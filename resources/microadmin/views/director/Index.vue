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
                                            Project
                                        </h3>
                                    </div>
                                </v-col>

                                <v-col cols="6" md="6" lg="6" class="">
                                    <div
                                        class="d-flex justify-end align-items-center mt-2"
                                    >
                                        <router-link
                                            :to="{
                                                name: 'admin_project_director_create',
                                            }"
                                        >
                                            <button class="create__button">
                                                <i class="fa-solid fa-plus"></i>
                                                Create Share Holder
                                            </button>
                                        </router-link>
                                    </div>
                                </v-col>
                            </v-row>
                            <!-- end Heading -->

                            <!-- Body -->
                            <div class="table-responsive">
                                <div class="form-body">
                                    <v-row class="mb-2 justify-content-end">
                                        <v-col cols="5">
                                            <div
                                                class="d-flex align-items-center"
                                            >
                                                <v-text-field
                                                    v-model="search"
                                                    outlined
                                                    dense
                                                    append-icon="mdi-magnify"
                                                    placeholder="Search..."
                                                    single-line
                                                    hide-details
                                                ></v-text-field>
                                            </div>
                                        </v-col>
                                    </v-row>
                                    <v-data-table
                                        :headers="headers"
                                        :loading="isLoading"
                                        :items="desserts"
                                        :search="search"
                                        :items-per-page="15"
                                        class="elevation-1"
                                        loading-text="Loading... please wait"
                                    >
                                        <template v-slot:item.sn="{ index }">
                                            {{ index + 1 }}
                                        </template>

                                        <template
                                            v-slot:item.item_image="{ item }"
                                        >
                                            <section class="mt-2 mb-2">
                                                <img
                                                    v-if="item.image"
                                                    :src="base_url + item.image"
                                                    class="table-image mt-2 mb-1"
                                                />
                                            </section>
                                        </template>

                                        

                                        <template
                                            v-slot:item.director="{ item }"
                                        >
                                            {{ item.name }} <br> {{ item.phone }}
                                        </template>

                                        <template
                                            v-slot:item.project_value="{ item }"
                                        >
                                            {{ item.project ? item.project.name : '' }}
                                        </template>

                                        

                                        <template
                                            v-slot:item.actions="{ item }"
                                        >
                                            <div class="d-flex justify-center">
                                                <router-link
                                                    :to="{
                                                        name: 'admin_project_director_edit',
                                                        params: { id: item.id },
                                                    }"
                                                    class="form-edit-icon bg-primary mr-1 ml-1"
                                                    title="edit"
                                                    ><i
                                                        class="fa-solid fa-pen-to-square fa-beat"
                                                    ></i
                                                ></router-link>

                                                <span v-if="item.status =='active'"
                                                    @click="showStatus(item.id)"
                                                    style="cursor: pointer"
                                                    class="form-edit-icon bg-warning mr-1 ml-1"
                                                    title="active"
                                                >
                                                    <span>
                                                        <i class="fa-solid fa-ban"></i>
                                                    </span>
                                                </span>
                                                <span v-else
                                                    @click="showStatus(item.id)"
                                                    style="cursor: pointer"
                                                    class="form-edit-icon bg-primary mr-1 ml-1"
                                                    title="deactive"
                                                >
                                                    <span>
                                                        <i class="fa-solid fa-check"></i>
                                                    </span>
                                                </span>
                                            </div>
                                        </template>
                                    </v-data-table>
                                </div>
                            </div>
                        </v-col>
                    </v-row>
                </div>
            </div>
        </section>

        <!-- ============= Section All Form Area End =============== -->
    </div>
</template>
<!-- script -->
<script>
export default {
    data() {
        return {
            search: "",
            isLoading: false,
            base_url: this.$store.state.image_base_link,
            headers: [
                { text: "SL NO", value: "sn", width: "7%", align: "center" },

                {
                    text: "Image",
                    value: "item_image",
                    align: "start",
                },
                {
                    text: "Project",
                    value: "project_value",
                    align: "start",
                },
                {
                    text: "Director",
                    value: "director",
                    align: "start",
                },

                {
                    text: "Share Value",
                    value: "share_value",
                    align: "start",
                },
                {
                    text: "Share Quantity",
                    value: "share_qty",
                    align: "start",
                },
                
                {
                    text: "Status",
                    value: "status",
                    align: "start",
                },
                {
                    text: "Actions",
                    value: "actions",
                    width: "15%",
                    align: "center",
                },
            ],
            desserts: [],
        };
    },

    /* methods */
    methods: {
        /* ========================= Delete Item ========================= */
        showStatus(item_id) {
            if (confirm(`Are you sure you want to change status this item?`)) {
                axios
                    .delete("/api/admin/project-directors/" + item_id)
                    .then((resp) => {
                        console.log(resp);

                        if (resp.data.status == true) {
                            this.$toasted.show(resp.data.message, {
                                type: "success",
                                position: "top-center",
                                duration: 4000,
                            });
                            this.getItems();
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
            } else {
                console.log("Action confirmed!");
            }
        },
        /* ========================= List Item ========================= */
        getItems() {
            (this.isLoading = true),
                axios
                    .get("/api/admin/project-directors")
                    .then((resp) => {
                        console.log(resp);

                        if (resp.data.status == true) {
                            this.desserts = resp.data.item_list;
                            this.isLoading = false;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
        },
    },

    created() {
        this.getItems();
    },
};
</script>
<style scoped>
span.btn.btn-success {
    padding: 2px 10px;
    display: inline-block;
    border-radius: 5px;
    color: #fff;
}
</style>
