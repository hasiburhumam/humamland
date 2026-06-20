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
                                            {{ this.$route.params.slug}} Purpose Details
                                        </h3>
                                    </div>
                                </v-col>
                                <v-col cols="6" md="6" lg="6">
                                    <button @click="downloadPDF()" class="btn btn-success">PDF</button>
                                </v-col>  
                            </v-row>
                            <!-- end Heading -->

                            <!-- Body -->
                            <div
                                class="table-responsive __custom__padding_top_768"
                            >
                                <div class="form-body">
                                    <!-- <v-row class="mb-2 justify-end">
                                        <v-col cols="12" lg="5" md="5" sm="12">
                                            <v-row>
                                                <v-col
                                                    cols="12"
                                                    lg="6"
                                                    md="6"
                                                    sm="12"
                                                    class="custom_quotation_list_768 pt-4"
                                                >
                                                    <v-menu
                                                        v-model="menu"
                                                        :close-on-content-click=" false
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

                                                <v-col
                                                    cols="12"
                                                    lg="6"
                                                    md="6"
                                                    sm="12"
                                                    class="custom_quotation_list_768"
                                                >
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
                                        <v-col cols="12" lg="5" md="5" sm="12">
                                            <div
                                                class="d-flex align-items-center"
                                            >
                                                <v-text-field
                                                    v-model="search"
                                                    outlined
                                                    placeholder="Search ..."
                                                    dense
                                                    @keyup="getSearchItem()"
                                                ></v-text-field>
                                                <button
                                                    class="create__button ml-5"
                                                    @click="resetItemList()"
                                                >
                                                    Reset
                                                </button>
                                            </div>
                                        </v-col>
                                    </v-row> -->

                                    <v-progress-linear
                                        v-if="isLoading"
                                        indeterminate
                                        color="purple"
                                    ></v-progress-linear>
                                    <v-simple-table v-else>
                                        <template v-slot:default>
                                            <thead>
                                                <tr>
                                                    <th class="text-center">
                                                        SL No
                                                    </th>
                                                    <th class="text-center">
                                                        Date
                                                    </th>
                                                    <th class="text-center">
                                                        Comment
                                                    </th>
                                                    <th class="text-center">
                                                        Amount
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr
                                                    v-for="(item, index) in purpose_details" :key="index"
                                                >
                                                    <td class="text-center">{{ index + 1 }}</td>
                                                    <td class="text-center">
                                                        {{ item.created_at }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ item.comments }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ item.amount }}
                                                    </td>
                                                </tr>
                                                
                                                <tr>
                                                    <td colspan="3"></td>
                                                    <td class=text-center>
                                                        <strong> = {{ purpose_amount }}</strong>
                                                    </td>
                                                </tr>


                                            </tbody>
                                        </template>
                                    </v-simple-table>

                                    <!-- Pagination -->
                                    <!-- <v-row class="mt-3">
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
                                    </v-row> -->
                                    <!-- Pagination -->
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
      isLoading: false,
      purpose_details: {},
      purpose_amount: 0,
      search: "",
      start_date: "",
      end_date: "",
      menu: false,
      menu2: false,
      /* pagination */
      totalItems: 0,
      pageNumber: 1,
      pageSize: 10,
      pageItem: 0,
      perPageData: this.$store.state.perPageData,
      /* pagination */
      timeout: "",
      delay: 1000,
      /* keyup handler */
      /* Dialogs */
      dialog: {
        confirmDialog: false,
        title: "",
        confirm: false,
        status: "",
        item: {},
      },
    };
  },

  /* methods */
  methods: {


    downloadPDF(){
        window.open("/api/admin/purpose/details/pdf/download/" + this.$route.params.slug,"_blank");
    },
   

    getItems() {
      (this.isLoading = true),
        axios
          .get("/api/admin/purpose/details/" + this.$route.params.slug, {
            params: {
              start_date: this.start_date,
              end_date: this.end_date,
              search: this.search,
              perPage: this.pageSize,
            },
          })
          .then((resp) => {
            console.log(resp);
            if (resp.data.success == true) {
              this.purpose_details = resp.data.purpose_details;
              this.purpose_amount = resp.data.purpose_amount;
              this.isLoading = false;
            }
          })
          .catch((error) => {
            this.$toasted.show(error.response.data.message, {
              type: "warning",
              position: "top-right",
              duration: 4000,
            });
          });
    },

    getSearchItem() {
      clearTimeout(this.timeout);
      this.timeout = setTimeout(() => {
        this.getItems();
      }, this.delay);
    },

    resetItemList() {
      this.search = "";
      this.start_date = "";
      this.end_date = "";
      this.pageNumber = 1;
      this.pageSize = 10;
      this.getItems();
    },
  },

  created() {
    this.getItems();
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
  },
};
</script>
<style lang=""></style>
