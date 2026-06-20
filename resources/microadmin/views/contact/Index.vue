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
                                            Message
                                        </h3>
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
                                        :items="messages"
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
                                                        name: 'admin_team_member_edit',
                                                        params: { id: item.id },
                                                    }"
                                                    class="form-edit-icon bg-primary mr-1 ml-1"
                                                    title="edit"
                                                    ><i
                                                        class="fa-solid fa-pen-to-square fa-beat"
                                                    ></i
                                                ></router-link>

                                                <span
                                                    @click="deleteItem(item.id)"
                                                    style="cursor: pointer"
                                                    class="form-edit-icon bg-danger mr-1 ml-1"
                                                    title="Delete"
                                                >
                                                    <i
                                                        class="fa-solid fa-trash-can fa-beat"
                                                    ></i>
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
                { text: "SL NO", value: "sn", width: "7%", align: "center" },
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
                    text: "Email",
                    value: "email",
                    align: "start",
                },

                {
                    text: "Address",
                    value: "address",
                    align: "start",
                },
                {
                    text: "Message",
                    value: "message",
                    align: "center",
                },
            ],
            messages: [],
        };
    },

    /* methods */
    methods: {
        /* ========================= List Item ========================= */
        getMessages() {
            (this.isLoading = true),
                axios
                    .get("/api/admin/contact/message")
                    .then((resp) => {
                        console.log(resp);
                        if (resp.data.status == true) {
                            this.messages = resp.data.messages;
                            this.isLoading = false;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
        },
    },

    created() {
        this.getMessages();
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
