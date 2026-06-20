<template>
    <section>
        <div class="service-area">
            <div class="section-container">

                <v-row class="justify-center">
                    <v-col cols="12" lg="12" md="12">
                        <div class="table-responsive">
                            <div class="form-body">
                                <v-row class="mb-1 justify-end">
                                    <v-col cols="6">
                                        <v-text-field v-model="search" append-icon="mdi-magnify"
                                            label="Search by amount" single-line hide-details></v-text-field>
                                    </v-col>
                                </v-row>

                                <v-data-table :headers="headers" :loading="isLoading" :items="projects"
                                    :custom-filter="customFilter" :search="search" :items-per-page="15"
                                    class="elevation-1">
                                    <!-- SL No Slot -->
                                    <template v-slot:item.sn="{ index }">
                                        {{ index + 1 }}
                                    </template>

                                    <!-- Project Name Slot -->
                                    <template v-slot:item.projectName="{ item }">
                                        {{ item.project.name }}
                                    </template>

                                    <template v-slot:item.share_qty="{ item }">
                                        {{ item.share_qty }}
                                    </template>

                                    <template v-slot:item.projectAmount="{ item }">
                                        {{ item.total_amount }}
                                    </template>

                                    <template v-slot:item.projectPaidAmount="{ item }">
                                        {{ item.total_paid_amount }}
                                    </template>

                                    <template v-slot:item.projectDueAmount="{ item }">
                                        {{ item.total_amount - item.total_paid_amount }}
                                    </template>

                                    <template v-slot:item.refundAmount="{ item }">
                                        {{ item.total_refund_amount }}
                                    </template>

                                    <template v-slot:item.allPaidAmount="{ item }">
                                        <div v-for="(payment, index) in item.project_payment" :key="index" style="margin: 10px 0px;">
                                            {{ payment.amount }}
                                        </div>
                                    </template>

                                    <template v-slot:item.date="{ item }">
                                        <div v-for="(payment, index) in item.project_payment" :key="index" style="margin: 10px 0px;">
                                            {{ payment.created_at }}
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
</template>

<script>
// @ is an alias to /src

export default {
    data: () => ({
        loading: false,
        isLoading: false,
        search: "",
        projects: [],
        total_projects: 0,
        total_share: 0,
        total_sold: 0,
        collected_amount: 0,
        desserts: [],
        headers: [
            { text: "SL No", value: "sn" },
            { text: "Project Name", value: "projectName" },
            { text: "Share Qty", value: "share_qty" },
            { text: "Amount", value: "projectAmount" },
            { text: "Paid Amount", value: "projectPaidAmount" },
            { text: "Due Amount", value: "projectDueAmount" },
            { text: "Refund Amount", value: "refundAmount" },
            { text: "All Paid Amount", value: "allPaidAmount" },
            { text: "Date", value: "date" },
        ],
    }),

    methods: {
        // get projects information
        getAllProjects() {
            (this.isLoading = true),
                axios
                    .get("/api/member/dashboard/projects/details/" + this.$route.params.id)
                    .then((resp) => {
                        console.log(resp);
                        if (resp.data.status == true) {
                            let all_projects = resp.data.all_projects;
                            this.projects = all_projects.projectPayment;
                            this.total_projects = all_projects.projectPayment.length;
                            this.projects = all_projects.projectPayment;
                            this.total_share = all_projects.total_share;
                            //   this.total_sold = all_projects.total_sold;
                            //   this.collected_amount = all_projects.collected_amount;
                            this.isLoading = false;
                        }
                    })
                    .catch((error) => {
                        this.$toastr.e(error.response.data.message);
                    });
        },

        // getTotalCollectedAmount() {
        //     if (!this.projects || !Array.isArray(this.projects)) return 0;

        //     return this.projects.reduce((total, project) => {
        //         const payments = project.project_payment || [];
        //         const projectTotal = payments.reduce((sum, payment) => {
        //             return sum + Number(payment.amount || 0);
        //         }, 0);
        //         return total + projectTotal;
        //     }, 0);
        // },

        getTotalAmount() {
            if (!this.projects || !Array.isArray(this.projects)) return 0;

            return this.projects.reduce((total, project) => {
                return total + Number(project.total_amount);
            }, 0);
        },

        getTotalPaidAmount() {
            if (!this.projects || !Array.isArray(this.projects)) return 0;

            return this.projects.reduce((total, project) => {
                return total + Number(project.total_paid_amount);
            }, 0);
        },

        getTotalRefundAmount() {
            if (!this.projects || !Array.isArray(this.projects)) return 0;

            return this.projects.reduce((total, project) => {
                return total + Number(project.total_refund_amount);
            }, 0);
        },

        customFilter(value, search, item) {
            const needle = search.toString().toLowerCase();

            return (
                item.project?.name?.toLowerCase().includes(needle) ||
                item.total_amount?.toString().includes(needle)
            );
        },


        // get balance list
        getBalance() {
            (this.isLoading = true),
                axios
                    .get("/api/admin/balances")
                    .then((resp) => {
                        console.log(resp);
                        if (resp.data.status == true) {
                            this.desserts = resp.data.balance_list;
                            this.isLoading = false;
                        }
                    })
                    .catch((error) => {
                        this.$toastr.e(error.response.data.message);
                    });
        },
    },


    mounted() {
        this.getBalance();
        this.getAllProjects();
    },
};
</script>

<style scoped>
.filtering__button {
    background: rgba(70, 77, 235, 0.1) !important;
    color: #464deb;
    font-size: 14px;
    font-weight: 500;
    border-radius: 8px;
}

.menu__item__parent {
    cursor: pointer;
    padding: 0px 15px;
    margin: 0;
    min-height: 30px;
}

.dash_quick_access span {
    width: 90px !important;
    height: 90px !important;
    font-size: 13px !important;
    font-weight: 400 !important;
}
</style>
