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
                                            Client List
                                        </h3>
                                    </div>
                                </v-col>


                                <v-col cols="6" md="6" lg="6" class="">
                                    <div
                                        class="d-flex justify-end align-items-center mt-2"
                                    >
                                        <router-link
                                            :to="{
                                                name: 'admin_client_add',
                                            }"
                                        >
                                            <button class="create__button">
                                                <i class="fa-solid fa-plus"></i>
                                                Create Client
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

                                        <v-col cols="6">
                                            <div class="d-flex">
                                                <div @click="statusWiseClient(1)"
                                                    class="mr-2"
                                                >
                                                    <button class="create__button">
                                                        Active
                                                    </button>
                                                </div>

                                                <div @click="statusWiseClient(0)"
                                                    class="mr-2"
                                                >
                                                    <button class="create__button bg-warning">
                                                        Pending
                                                    </button>
                                                </div>


                                                <div @click="PDFGenerate"
                                                    class="mr-2"
                                                >
                                                    <button class="create__button bg-primary">
                                                        PDF
                                                    </button>
                                                </div>

                                            </div>
                                            

                                        </v-col>
                                        
                                        <v-col cols="6">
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
                                        :items="clients"
                                        :search="search"
                                        :items-per-page="15"
                                        class="elevation-1"
                                        loading-text="Loading... please wait"
                                    >
                                        <template v-slot:item.sn="{ index }">
                                            {{ index + 1 }}
                                        </template>

                                        <template
                                            v-slot:item.actions="{ item }"
                                        >
                                            <div class="d-flex justify-center">
                                                <router-link
                                                    :to="{
                                                        name: 'admin_client_edit',
                                                        params: { id: item.id },
                                                    }"
                                                    class="form-edit-icon bg-primary mr-1 ml-1"
                                                    title="edit"
                                                    ><i
                                                        class="fa-solid fa-pen-to-square fa-beat"
                                                    ></i
                                                ></router-link>


                                                <span v-if="item.status == 1"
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
                                                    title="pending"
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
            headers: [
                { 
                    text: "SL NO", 
                    value: "sn", 
                    width: "7%", 
                    align: "center" 
                },
                {
                    text: "Name",
                    value: "name",
                    align: "start",
                },
                {
                    text: "Phone",
                    value: "phone",
                    align: "start",
                },

                {
                    text: "Address",
                    value: "address",
                    align: "start",
                },
                {
                    text: "Comment",
                    value: "comment",
                    align: "center",
                },


                {
                    text: "Actions",
                    value: "actions",
                    align: "center",
                },


            ],
            clients: [],
            status: 1,
        };
    },

    /* methods */
    methods: {
        /* ========================= List Item ========================= */
        getClient() {
            (this.isLoading = true),
                axios
                    .get("/api/admin/client/list",{
                        params: {
                            status: this.status,
                        }
                    })
                    .then((resp) => {
                        console.log(resp);
                        if (resp.data.status) {
                            this.clients = resp.data.clients;
                            this.isLoading = false;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
        },


        showStatus(item_id) {
            if (confirm(`Are you sure you want to change status this item?`)) {
                axios
                    .get("/api/admin/client/status/" + item_id)
                    .then((resp) => {
                        console.log(resp);

                        if (resp.data.status) {
                            this.$toasted.show(resp.data.message, {
                                type: "success",
                                position: "top-center",
                                duration: 4000,
                            });
                            this.getClient();
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
            } else {
                console.log("Action confirmed!");
            }
        },

        statusWiseClient(status){
            this.status = status;
            this.getClient();
        },

        PDFGenerate(){
            window.open("/api/admin/active/client/pdf" ,"_blank");
        }
    },

    created() {
        this.getClient();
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
