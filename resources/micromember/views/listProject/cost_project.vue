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
                                        <v-text-field
                                            v-model="search"
                                            append-icon="mdi-magnify"
                                            label="Search by amount"
                                            single-line
                                            hide-details
                                        ></v-text-field>
                                    </v-col>
                                </v-row>

                                <v-data-table
                                    :headers="headers"
                                    :loading="isLoading"
                                    :items="projects"
                                    :custom-filter="customFilter"
                                    :search="search"
                                    :items-per-page="15"
                                    class="elevation-1"
                                >
                                    <!-- SL No Slot -->
                                    <template v-slot:item.sn="{ index }">
                                        {{ index + 1 }}
                                    </template>

                                    <!-- Project Name Slot -->
                                    <template
                                        v-slot:item.projectName="{ item }"
                                    >
                                        <p>{{ item.project.name }}</p>
                                        <!-- <router-link :to="{name: 'project_details', params: {id:item.id}}">{{ item.project.name }}</router-link> -->
                                    </template>

                                    <template v-slot:item.image="{ item }">
                                        <img
                                            :src="`/../public/storage/${item.image}`"
                                            @click="
                                                showImage(
                                                    `/../public/storage/${item.image}`
                                                )
                                            "
                                            width="40px"
                                            height="60px"
                                            alt="voucher"
                                        />
                                    </template>

                                    <template v-slot:item.amount="{ item }">
                                        {{ item.amount }}
                                    </template>

                                    <!-- <template v-slot:item.total="{ item }">
                                        {{ item.total }}
                                    </template> -->
                                </v-data-table>

                                <v-dialog v-model="dialog" max-width="600px">
                                    <v-card class="position-relative">
                                        <v-btn
                                            icon
                                            class="close-btn"
                                            @click="dialog = false"
                                        >
                                            <v-icon>mdi-close</v-icon>
                                        </v-btn>
                                        <v-card-text
                                            class="text-center pt-5 pb-5 scroll-container"
                                        >
                                            <v-img
                                                :src="dialogImage"
                                                contain
                                            ></v-img>
                                        </v-card-text>
                                    </v-card>
                                </v-dialog>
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
        desserts: [],
        dialog: false,
        dialogImage: "",
        headers: [
            { text: "SL No", value: "sn" },
            { text: "Project Name", value: "projectName" },
            { text: "Voucher", value: "image" },
            { text: "Amount", value: "amount" },
        ],
    }),

    methods: {
        showImage(imagePath) {
            this.dialogImage = imagePath;
            this.dialog = true;
        },
        getAllProjects() {
            (this.isLoading = true),
                axios
                    .get("/api/member/dashboard/projects/cost")
                    .then((resp) => {
                        // console.log("project_id", resp);
                        if (resp.data.status == true) {
                            let all_projects = resp.data.project_cost;
                            all_projects.forEach((project) => {
                                project.expense_list.forEach((expense) => {
                                    expense.project = {
                                        name: project.project_name,
                                    }; // attach project name
                                    expense.total = project.total_amount; // attach total amount
                                    this.projects.push(expense);
                                });
                            });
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

.close-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 10;
}

.close-btn i {
    font-weight: bold;
    font-size: 25px !important;
}
.scroll-container {
    max-height: 600px;
    overflow-y: auto;
}
</style>
