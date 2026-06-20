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
                                            Project Name : {{ project.name }}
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
                            <br>

                            <!-- Body -->
                            <div class="table-responsive">
                                <div class="form-body">
                                    <v-row class="mb-2 justify-content-end">
                                        <v-col cols="12" lg="6" md="6">
                                            Total Sale Value: <strong>{{ totalAmount() }},</strong>
                                            Received Amount: <strong>{{ totalPaidAmount() }},</strong> 
                                            Due Amount: <strong>{{ totalAmount() -  totalPaidAmount() }}</strong> 
                                            <span><button class="create__button" @click="downloadPDF()">Download PDF</button></span>
                                        </v-col>
                                        <v-col cols="12" lg="6" md="6">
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

                                        <template v-slot:item.total_due_calculate="{ item }">
                                            {{ parseInt(item.total_amount) - parseInt(item.total_paid_amount) }}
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

                                            <router-link :to="{ name: 'admin_project_director_show', params: { id: item.id },}">
                                                {{ item.name }} <br>
                                                {{item.phone}}
                                            </router-link>
                                            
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
                                                ><i class="fa-solid fa-pen-to-square fa-beat"></i
                                              ></router-link>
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
                    text: "Share Holder",
                    value: "director",
                    align: "start",
                },

                {
                    text: "Share",
                    value: "share_qty",
                    align: "start",
                },

                {
                    text: "Total Amount",
                    value: "total_amount",
                    align: "start",
                },
                {
                    text: "Total Paid",
                    value: "total_paid_amount",
                    align: "start",
                },
                
                // {
                //     text: "Total Refund",
                //     value: "total_refund_amount",
                //     align: "start",
                // },

                {
                    text: "Total Due",
                    value: "total_due_calculate",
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
            project: {},
        };
    },

    /* methods */
    methods: {
        /* ========================= List Item ========================= */
        getItems() {
            (this.isLoading = true),
                axios
                    .get("/api/admin/project-wise/director/" + this.$route.params.id)
                    .then((resp) => {
                        console.log(resp);

                        if (resp.data.status == true) {
                            this.desserts = resp.data.item_list;
                            this.project = resp.data.project;
                            this.isLoading = false;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
        },

        totalAmount(){
            let total_amount = 0;
            for(let director_amount in this.desserts){
                total_amount += parseInt(this.desserts[director_amount].total_amount);
            }
            return total_amount;
        },


        totalPaidAmount(){
            let total_paid_amount = 0;
            for(let director_amount in this.desserts){
                total_paid_amount += parseInt(this.desserts[director_amount].total_paid_amount);
            }
            return total_paid_amount;
        },

        downloadPDF()
        {
            window.open("/api/admin/project-wise/director/pdf/download/" + this.$route.params.id,"_blank");
        }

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

.v-data-table__mobile-row__cell img{
    height: 150px;
    width: 150px;
}
.v-data-table__mobile-row__cell a{
    font-weight: bold;
    font-size: 20px;
}

</style>
