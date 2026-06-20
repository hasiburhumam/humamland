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
                                            Product Categories
                                        </h3>
                                    </div>
                                </v-col>

                                <v-col
                                    cols="6"
                                    md="6"
                                    lg="6"
                                    class="data_list_header_action_bar_large"
                                >
                                    <div
                                        class="d-flex justify-end align-items-center mt-2"
                                    >
                                        <span @click="openCreateDialog()">
                                            <button class="create__button">
                                                <i class="fa-solid fa-plus"></i>
                                                Create Item
                                            </button>
                                        </span>
                                        <div class="text-center">
                                            <v-menu offset-y>
                                                <template
                                                    v-slot:activator="{
                                                        on,
                                                        attrs,
                                                    }"
                                                >
                                                    <button
                                                        class="header__list__button"
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    >
                                                        <i
                                                            class="fa-solid fa-ellipsis"
                                                        ></i>
                                                    </button>
                                                </template>
                                                <v-list>
                                                    <a
                                                        @click="
                                                            openCreateDialog()
                                                        "
                                                        class="table_heading__button"
                                                        >Create</a
                                                    >
                                                </v-list>
                                            </v-menu>
                                        </div>
                                    </div>
                                </v-col>

                                <!-- mobile -->
                                <v-col
                                    cols="6"
                                    md="6"
                                    lg="6"
                                    class="data_list_header_action_bar_small"
                                >
                                    <div class="text-center child">
                                        <v-menu offset-y>
                                            <template
                                                v-slot:activator="{ on, attrs }"
                                            >
                                                <button
                                                    v-bind="attrs"
                                                    v-on="on"
                                                    class="header__list__button"
                                                >
                                                    <i
                                                        class="fa-solid fa-ellipsis table__heading__tour__button"
                                                    ></i>
                                                </button>
                                            </template>
                                            <v-list>
                                                <a
                                                    @click="openCreateDialog()"
                                                    class="table_heading__button"
                                                    >Create</a
                                                >
                                            </v-list>
                                        </v-menu>
                                    </div>
                                </v-col>
                            </v-row>
                            <!-- end Heading -->
                        </v-col>
                    </v-row>

                    <v-row class="justify-center">
                        <v-col
                            cols="12"
                            sm="12"
                            md="6"
                            class="__padding__top__zero"
                        >
                            <div
                                class="table-responsive custom_table_responsive_one"
                            >
                                <div class="form-body custom_form_body_one">
                                    <v-row class="mb-1">
                                        <v-col cols="12" sm="12" md="6">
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
                                        hide-sort-icon
                                        class="elevation-1"
                                    >
                                        <!-- SL No Slot -->
                                        <template v-slot:item.sn="{ index }">
                                            {{ index + 1 }}
                                        </template>

                                        <template
                                            v-slot:item.actions="{ item }"
                                        >
                                            <div class="">
                                                <v-menu offset-y>
                                                    <template
                                                        v-slot:activator="{
                                                            on,
                                                            attrs,
                                                        }"
                                                    >
                                                        <button
                                                            class="header__list__button"
                                                            v-bind="attrs"
                                                            v-on="on"
                                                        >
                                                            <i
                                                                class="fa-solid fa-ellipsis"
                                                            ></i>
                                                        </button>
                                                    </template>
                                                    <v-list>
                                                        <a
                                                            @click="
                                                                editItem(
                                                                    item,index
                                                                )
                                                            "
                                                            class="action_button"
                                                            title="edit"
                                                        >
                                                            Edit
                                                        </a>

                                                        <!-- <a
                                                            @click="
                                                                confirmDeleteDialog(
                                                                    item.id
                                                                )
                                                            "
                                                            class="action_button"
                                                            title="delete"
                                                        >
                                                            Delete
                                                        </a> -->
                                                    </v-list>
                                                </v-menu>
                                            </div>
                                        </template>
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
                            <v-card-title class="__custom__form_title pt-3">
                                <span class="text-h5">{{ formTitle }}</span>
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
                                                <label
                                                    class="popup_label __margin__bottom"
                                                    >Name
                                                    <span class="req_star"
                                                        >*</span
                                                    ></label
                                                >
                                                <v-text-field
                                                    label="Category name"
                                                    v-model="form.name"
                                                    dense
                                                    outlined
                                                    required
                                                ></v-text-field>
                                                <has-error
                                                    :form="form"
                                                    field="name"
                                                ></has-error>
                                            </v-col>
                                        </v-row>
                                    </v-container>
                                </v-card-text>
                                <v-card-actions class="justify-center">
                                    <v-btn
                                        class="mb-2"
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
        <v-dialog v-model="confirmDialog" max-width="500px">
            <v-card>
                <div class="confirm_dialog_box_wrapper">
                    <p class="dialog_title">
                        Are you sure you want to delete this record!
                    </p>
                    <div class="action">
                        <button class="safe" @click="confirmDialog = false">
                            Cancel
                        </button>
                        <button class="danger" @click="deleteItem()">
                            Submit
                        </button>
                    </div>
                </div>
            </v-card>
        </v-dialog>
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
      confirmDialog: false,
      isLoading: false,
      selected: [],
      search: "",
      headers: [
        { text: "SL No", value: "sn" },
        { text: "Name", value: "name" },
        { text: "Actions", value: "actions", width: "10%" },
      ],
      form: new Form({
        name: "",
      }),
      desserts: [],
      editedIndex: -1,
      id: "",
      loading: false,
    };
  },

  /* methods */
  methods: {
    confirmDeleteDialog(item_id) {
      this.id = item_id;
      this.confirmDialog = true;
    },

    /* ======================= delete ======================= */
    deleteItem() {
      axios
        .delete("/api/inventory/category/delete/" + this.id)
        .then((resp) => {
          if (resp.data.status == true) {
            this.$toasted.show(resp.data.message, {
              type: "error",
              position: "top-center",
              duration: 4000,
            });
            this.confirmDialog = false;
            this.getCategory();
            return;
          }

          if (resp.data.status == "use_item") {
            this.$toasted.show(resp.data.message, {
              type: "success",
              position: "top-center",
              duration: 4000,
            });
            this.confirmDialog = false;
            return;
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
    /* ======================= delete ======================= */

    getCategory() {
      (this.isLoading = true),
        axios
          .get("/api/admin/categories")
          .then((resp) => {
            console.log(resp);
            if (resp.data.status == true) {
              this.desserts = resp.data.data_list;
              this.isLoading = false;
            }
          })
          .catch((error) => {
            console.log(error);
          });
    },

    openCreateDialog() {
      this.id = "";
      this.form.name = "";
      this.create_dialog = true;
    },

    /* Store & Update */
    storeUpdate() {
      let url = "";
      if (this.id) {
        url = "/api/admin/categories/" + this.id;
      } else {
        url = "/api/admin/categories";
      }
      this.form
        .post(url)
        .then((resp) => {
          console.log(resp);
          if (resp.data.status == true) {
            this.$toasted.show(resp.data.message, {
              type: "success",
              position: "top-center",
              duration: 4000,
            });
            this.create_dialog = false;
            this.getCategory();
            this.$refs.create_dialog.reset();
          }
        })
        .catch((error) => {
          console.log(error);
          this.error = error;
        });
    },

    createItem() {
      this.id = "";
      this.$refs.create_dialog.reset();
      this.create_dialog = true;
    },

    /* Edit Data */
    editItem(item, index) {
      this.form.name = item.name;
      this.editedIndex = item.id;
      this.id = item.id;
      this.create_dialog = true;
    },
  },

  computed: {
    formTitle() {
      return this.editedIndex === -1 ? "Add Category" : "Edit Category";
    },
  },

  mounted() {
    this.getCategory();
    // window.addEventListener('click', this.bodyClick);
  },
};
</script>
<style lang=""></style>
