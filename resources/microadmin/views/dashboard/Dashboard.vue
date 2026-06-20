<template>
  <section>
    <div class="service-area">
      <div class="section-container">
        <!-- dashboard header -->
        <v-row class="dashboard__header__part mt-1">
          <v-col class="pb-0" xl="6" lg="6" md="6" sm="6" cols="5">
            <h4>Dashboard</h4>
          </v-col>
        </v-row>
        <!-- dashboard header -->

        <v-row>
          <v-col class="mt-4" xl="3" lg="3" md="3" sm="6" cols="12">
            <v-card class="p-3">
              <h4 class="text-center">{{ total_projects }}</h4>
              <p class="text-center">Total Projects</p>
            </v-card>
          </v-col>

          <v-col class="mt-4" xl="3" lg="3" md="3" sm="6" cols="12">
            <v-card class="p-3">
              <h4 class="text-center">{{ total_share }}</h4>
              <p class="text-center">Total Share</p>
            </v-card>
          </v-col>

          <v-col class="mt-4" xl="3" lg="3" md="3" sm="6" cols="12">
            <v-card class="p-3">
              <h4 class="text-center">{{ total_sold }}</h4>
              <p class="text-center">Sold Share</p>
            </v-card>
          </v-col>


          <v-col class="mt-4" xl="3" lg="3" md="3" sm="6" cols="12">
            <v-card class="p-3">
              <h4 class="text-center">{{ total_share - total_sold }}</h4>
              <p class="text-center">Unsold Share</p>
            </v-card>
          </v-col>


          <v-col class="mt-4" xl="3" lg="3" md="3" sm="6" cols="12">
            <v-card class="p-3">
              <h4 class="text-center">{{ collected_amount }}</h4>
              <p class="text-center">Total Collected Amount</p>
            </v-card>
          </v-col>


        </v-row>
        

        <v-row class="justify-center">
          <v-col cols="12" lg="6" md="6">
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

                          <template
                              v-slot:item.actions="{ item }"
                          >
                              <v-icon
                                  small
                                  class="mr-2"
                                  @click="editItem(item.id)"
                              >
                                  mdi-pencil
                              </v-icon>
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
    total_projects: 0,
    total_share: 0,
    total_sold: 0,
    collected_amount: 0,
    desserts: [],
    headers: [
        { text: "SL No", value: "sn" },
        { text: "Name", value: "name" },
        { text: "Amount", value: "amount" },
    ],
  }),

  methods: {
    // get projects information
    getAllProjects() {
      (this.isLoading = true),
        axios
          .get("/api/admin/dashboard/projects/information")
          .then((resp) => {
              console.log(resp);
              if (resp.data.status == true) {
                  let all_projects = resp.data.all_projects;
                  this.total_projects = all_projects.total_projects;
                  this.total_share = all_projects.total_share;
                  this.total_sold = all_projects.total_sold;
                  this.collected_amount = all_projects.collected_amount;
                  this.isLoading = false;
              }
          })
          .catch((error) => {
              this.$toastr.e(error.response.data.message);
          });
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
