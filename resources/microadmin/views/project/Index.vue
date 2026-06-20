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
                                                name: 'admin_project_create',
                                            }"
                                        >
                                            <button class="create__button">
                                                <i class="fa-solid fa-plus"></i>
                                                Create Project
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
                                    <!-- <v-row class="mb-2 justify-content-end">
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
                                    </v-row> -->


                                    <v-data-table
                                        :headers="headers"
                                        :loading="isLoading"
                                        :items="desserts"
                                        :search="search"
                                        :items-per-page="15"
                                        class="elevation-1"
                                        loading-text="Loading... please wait"
                                    >

                                    <template v-slot:top>
                                        <v-text-field
                                        v-model="search"
                                        label="Search..."
                                        class="mx-4"
                                        ></v-text-field>
                                    </template>


                                        <template v-slot:item.sn="{ index }">
                                            {{ index + 1 }}
                                        </template>

                                        <template v-slot:item.name_value="{ item }">
                                          <router-link
                                            :to="{
                                              name: 'admin_project_director',
                                              params: { id: item.id },
                                            }"
                                            >
                                            {{ item.name }} 
                                          </router-link>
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
                                            v-slot:item.actions="{ item }"
                                        >
                                          <div class="d-flex justify-center">
                                            <!-- <router-link
                                              :to="{
                                                  name: 'admin_project_director',
                                                  params: { id: item.id },
                                              }"
                                              class="director_button mr-1 ml-1"
                                              title="Director"
                                              >Director</router-link> -->

                                              <router-link
                                                :to="{
                                                  name: 'admin_project_edit',
                                                  params: { id: item.id },
                                                }"
                                                class="form-edit-icon bg-primary mr-1 ml-1"
                                                title="edit"
                                                ><i class="fa-solid fa-pen-to-square fa-beat"></i
                                              ></router-link>

                                              <!-- <span
                                                  @click="showStatus(item.id)"
                                                  style="cursor: pointer"
                                                  class="form-edit-icon bg-danger mr-1 ml-1"
                                                  title="Delete"
                                              >
                                                  <i
                                                      class="fa-solid fa-trash-can fa-beat"
                                                  ></i>
                                              </span> -->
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
      search: '',
      isLoading: false,
      base_url: this.$store.state.image_base_link,
      headers: [
        { text: "SL NO", value: "sn", width: "7%", align: "center" },

        // {
        //     text: "Image",
        //     value: "item_image",
        //     align: "start",
        // },
        {
          text: "Name",
          value: "name_value",
          align: "start",
        },

        {
          text: "Total Share",
          value: "share_qty",
          align: "center",
        },

        {
          text: "Sold Share",
          value: "sold_share",
          align: "center",
        },
        {
          text: "Unsold Share",
          value: "unsold_share",
          align: "center",
        },

        {
          text: "Show Status",
          value: "show",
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
          .delete("/api/admin/projects/" + item_id)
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
          .get("/api/admin/projects")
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

a.director_button {
  background: green;
  color: #fff;
  border-radius: 5px;
  font-size: 14px;
  line-height: 24px;
  padding: 0px 10px;
  cursor: pointer;
}

.v-data-table__mobile-row__cell a {
  font-weight: bold;
  font-size: 20px;
}
</style>
