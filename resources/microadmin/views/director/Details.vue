<template lang="">
    <div>
        <!-- ============= Section All Form Area Start =============== -->
        <section class="">
            <div class="form-area">
                <div class="section-container">
                    <v-row>
                        <v-col lg="12" xl="12" md="12">
                            <v-row class="align-items-center mb-5">
                                <v-col>
                                    <div class="project__director__details">
                                        <div class="form-body">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-lg-4"><p>Project Name : <strong class="ml-3" v-if="director.project">{{ director.project.name }} </strong></p></div>
                                                    <div class="col-lg-4"><p>Share Qty : <strong class="ml-3" v-if="director.project">{{ director.share_qty }} </strong></p></div>
                                                    <div class="col-lg-4"><p>Share Value : <strong class="ml-3" v-if="director.project">{{ director.share_value }}</strong></p></div>
                                                </div>
                                              
                                            </div>
                                            <v-row class="align-items-center">
                                                <v-col>
                                                    <ul class="mt-3 mb-2">
                                                        <li><h4>Share Holder</h4></li>
                                                        <hr>
                                                    </ul>
                                                    <ul>
                                                        <li>
                                                            <v-row>
                                                                <v-col md="2">Name : </v-col>
                                                                <v-col md="10"><strong class="ml-3">{{ director.name }}</strong></v-col>
                                                            </v-row>
                                                        </li>
                                                        <li>
                                                            <v-row>
                                                                <v-col md="2">Phone : </v-col>
                                                                <v-col md="10"><strong class="ml-3">{{ director.phone }}</strong></v-col>
                                                            </v-row>
                                                        </li>
                                                        <li>
                                                            <v-row>
                                                                <v-col md="2">Email : </v-col>
                                                                <v-col md="10"><strong class="ml-3">{{ director.email }}</strong></v-col>
                                                            </v-row>
                                                        </li>
                                                        <li>
                                                            <v-row>
                                                                <v-col md="2">Address : </v-col>
                                                                <v-col md="10"><strong class="ml-3">{{ director.address }}</strong></v-col>
                                                            </v-row>
                                                        </li>
                                                    </ul>
                                                </v-col>
                                                <v-col>
                                                    <ul class="project__details__account">
                                                        <li>
                                                            <v-row>
                                                                <v-col md="4" class="text-right">Total Amount : </v-col>
                                                                <v-col md="6"><strong class="ml-3">{{ director.total_amount }}</strong></v-col>
                                                            </v-row>
                                                        </li>
                                                        <li>
                                                            <v-row>
                                                                <v-col md="4" class="text-right">Total Paid Amount : </v-col>
                                                                <v-col md="6"><strong class="ml-3">{{ director.total_paid_amount }}</strong></v-col>
                                                            </v-row>
                                                        </li>
                                                        <li>
                                                            <v-row>
                                                                <v-col md="4" class="text-right">Total Refund Amount : </v-col>
                                                                <v-col md="6"><strong class="ml-3">{{ director.total_refund_amount }}</strong></v-col>
                                                            </v-row>
                                                        </li>
                                                        <li>
                                                            <v-row>
                                                                <v-col md="4" class="text-right">Total Payable Amount : </v-col>
                                                                <v-col md="6"><strong class="ml-3">{{ parseInt(director.total_amount) - parseInt(director.total_paid_amount) }}</strong></v-col>
                                                            </v-row>
                                                        </li>
                                                    </ul>
                                                </v-col>
                                            </v-row>
                                        </div>
                                        
                                    </div>
                                </v-col>
                            </v-row>
                            <!-- end Heading -->

                            <!-- Body -->
                            <div class="table-responsive">
                                <div class="form-body">
                                    <v-row class="mb-2">
                                        <v-col cols="12" lg="12" md="12" sm="12">
                                            <div class="status__button">    
                                                <button class="bg-success action_button" @click="receivePayment()"> <i class="fa-solid fa-plus"></i> Receive Payment</button>
                                                <button class="action_button bg-warning" @click="refundPayment()"> <i class="fa-solid fa-minus"></i> Refund Payment</button>
                                                <button :class="status == 'payment' ? 'active' : '' "  @click="statusChange('payment')">Payment History</button>
                                                <button :class="status == 'refund' ? 'active' : '' "  @click="statusChange('refund')">Refund History</button>
                                            </div>
                                        </v-col>
                                    </v-row>

                                    <hr class="bg-success">

                                    <v-row v-if="status == 'payment'" class="mt-3">
                                        <v-col>
                                            <h4 class="mb-3">Payment History</h4>
                                            <v-data-table
                                                :headers="paymentHeader"
                                                :items="payment_list"
                                                :items-per-page="30"
                                                :loading="isLoading"
                                                loading-text="Loading... Please wait"
                                                class="elevation-1"
                                            >
                                                <template v-slot:item.insertBy="{ item }">
                                                    <span v-if="item.creator">{{ item.creator.name }}</span>
                                                </template>

                                                <template v-slot:item.sn="{ index }">
                                                    {{ index + 1 }}
                                                </template>

                                                <template v-slot:item.creditIn="{ item }">
                                                    <span v-if="item.balance">{{ item.balance.name }}</span>
                                                </template>

                                                <template v-slot:item.insertBy="{ item }">
                                                    <span style="display: flex; justify-content: center;">
                                                        <div>
                                                            <p>{{item.creator.name}}</p>
                                                        </div>
                                                        <div style="margin-left: 10px">
                                                            <router-link
                                                                class="btn btn-primary btn-sm"
                                                                :to="{
                                                                    name: 'admin_money_receipt',
                                                                    params: {
                                                                        id: item.id
                                                                    },
                                                                }"
                                                                target="_blank"
                                                            >
                                                                <i class="fa fa-eye" style="color: #fff"></i>
                                                            </router-link>
                                                        </div>
                                                    </span>
                                                    
                                                </template>
                                            </v-data-table>
                                        </v-col>
                                    </v-row>

                                    <v-row v-if="status == 'refund'" class="mt-3">
                                        <v-col>
                                            <h4 class="mb-3">Refund History</h4>
                                            <v-data-table
                                                :headers="refundHeader"
                                                :items="refund_list"
                                                :items-per-page="30"
                                                :loading="isLoading"
                                                loading-text="Loading... Please wait"
                                                class="elevation-1"
                                            >
                                                <template v-slot:item.insertBy="{ item }">
                                                <span v-if="item.creator">{{ item.creator.name }}</span>
                                                </template> 
                                                <template v-slot:item.creditIn="{ item }">
                                                <span v-if="item.balance">{{ item.balance.name }}</span>
                                                </template> 
                                            </v-data-table>
                                        </v-col>
                                    </v-row>
                                    
                                </div>
                            </div>
                        </v-col>
                    </v-row>
                </div>
            </div>
        </section>

        <!-- ============= Section All Form Area End =============== -->

        <!-- ============= Payment Receive =============== -->
        <!-- dialog -->
        <v-dialog
            v-model="create_dialog"
            persistent
            max-width="600px"
        >
            <v-card>
                <v-card-title>
                    <span class="text-h5">
                        Payment Receive
                    </span>
                </v-card-title>
                <form
                    @submit.prevent="paymentStore()"
                    @keydown="form.onKeydown($event)"
                    enctype="multipart/form-data"
                    ref="create_dialog"
                >
                    <v-card-text class="custom_popup_card">
                        <v-container class="custom_popup_container">
                            <v-row>
                                <v-col cols="12">
                                    <label for=""
                                        >Balance
                                        <span class="req_star"
                                            >*</span
                                        ></label
                                    >
                                    <v-autocomplete
                                        :items="balance_list"
                                        item-value="id"
                                        item-key="id"
                                        v-model="form.balance_id"
                                        outlined
                                        item-text="name"
                                        dense
                                        placeholder="Search Balance ..."
                                        required
                                    >
                                        <template #item="{ item }">
                                            <div>
                                                {{ item.name }}
                                                (
                                                {{ item.amount }}
                                                )
                                            </div>
                                        </template>
                                    </v-autocomplete>
                                </v-col>

                                <v-col cols="12">
                                    <label for=""
                                        >Amount
                                        <span class="req_star"
                                            >*</span
                                        ></label
                                    >
                                    <v-text-field
                                        dense
                                        outlined
                                        placeholder="e.g 1000"
                                        required
                                        type="number"
                                        v-model="form.amount"
                                    ></v-text-field>
                                </v-col>

                                <!-- <v-col cols="12">
                                    <label for=""
                                        >Transaction ID</label
                                    >
                                    <v-textarea
                                        dense
                                        outlined
                                        placeholder="comment"
                                        v-model="form.trx_id"
                                    >
                                    </v-textarea>
                                </v-col> -->

                                <v-col cols="12">
                                    <label for=""
                                        >Comment</label
                                    >
                                    <v-textarea
                                        dense
                                        outlined
                                        placeholder="comment"
                                        v-model="form.comment"
                                    >
                                    </v-textarea>
                                </v-col>
                            </v-row>
                        </v-container>
                    </v-card-text>
                    <v-card-actions class="justify-center">
                        <v-btn
                            class=""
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
        <!-- ============= Refund Payment =============== -->
        <!-- dialog -->
        <v-dialog
            v-model="create_refund_dialog"
            persistent
            max-width="600px"
        >
            <v-card>
                <v-card-title>
                    <span class="text-h5">
                        Refund Payment
                    </span>
                </v-card-title>
                <form
                    @submit.prevent="refundStore()"
                    @keydown="refund_form.onKeydown($event)"
                    enctype="multipart/form-data"
                    ref="create_refund_dialog"
                >
                    <v-card-text class="custom_popup_card">
                        <v-container class="custom_popup_container">
                            <v-row>
                                <v-col cols="12">
                                    <label for=""
                                        >Balance
                                        <span class="req_star"
                                            >*</span
                                        ></label
                                    >
                                    <v-autocomplete
                                        :items="balance_list"
                                        item-value="id"
                                        item-key="id"
                                        v-model="refund_form.balance_id"
                                        outlined
                                        item-text="name"
                                        dense
                                        placeholder="Search Balance ..."
                                        required
                                    >
                                        <template #item="{ item }">
                                            <div>
                                                {{ item.name }}
                                                (
                                                {{ item.amount }}
                                                )
                                            </div>
                                        </template>
                                    </v-autocomplete>
                                </v-col>

                                <v-col cols="12">
                                    <label for=""
                                        >Amount
                                        <span class="req_star"
                                            >*</span
                                        ></label
                                    >
                                    <v-text-field
                                        dense
                                        outlined
                                        placeholder="e.g 1000"
                                        required
                                        type="number"
                                        v-model="refund_form.amount"
                                    ></v-text-field>
                                </v-col>

                                <!-- <v-col cols="12">
                                    <label for=""
                                        >Transaction ID</label
                                    >
                                    <v-textarea
                                        dense
                                        outlined
                                        placeholder="comment"
                                        v-model="refund_form.trx_id"
                                    >
                                    </v-textarea>
                                </v-col> -->

                                <v-col cols="12">
                                    <label for=""
                                        >Comment</label
                                    >
                                    <v-textarea
                                        dense
                                        outlined
                                        placeholder="comment"
                                        v-model="refund_form.comment"
                                    >
                                    </v-textarea>
                                </v-col>
                            </v-row>
                        </v-container>
                    </v-card-text>
                    <v-card-actions class="justify-center">
                        <v-btn
                            class=""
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
                            @click="create_refund_dialog = false"
                        >
                            Close
                        </v-btn>
                    </v-card-actions>
                </form>
            </v-card>
        </v-dialog>
        <!-- dialog -->



        <!-- ============= Section All Form Area End =============== -->
    </div>
</template>
<!-- script -->
<script>
import { Form, HasError, AlertError } from "vform";
export default {
  data() {
    return {
      loading: false,
      search: "",
      isLoading: false,
      create_dialog: false,
      create_refund_dialog: false,
      base_url: this.$store.state.image_base_link,

      director: {},
      status: "payment",

      // payment list
      payment_list: [],
      paymentHeader: [
        {
          text: "S.N",
          align: "center",
          value: "sn",
        },
        {
          text: "Date",
          align: "center",
          value: "date",
        },
        {
          text: "Comment",
          align: "center",
          value: "comment",
        },
        {
          text: "Amount",
          align: "center",
          value: "amount",
        },
        {
          text: "Insert By",
          align: "center",
          value: "insertBy",
        },
       
        
      ],
      // refund list
      refund_list: [],
      refundHeader: [
        {
          text: "Date",
          align: "center",
          value: "date",
        },
        {
          text: "Comment",
          align: "center",
          value: "comment",
        },
        {
          text: "Insert By",
          align: "center",
          value: "insertBy",
        },
        {
          text: "Credit In",
          align: "center",
          value: "creditIn",
        },
        // {
        //   text: "Transaction ID",
        //   align: "center",
        //   value: "trx_id",
        // },
        {
          text: "Amount",
          align: "center",
          value: "amount",
        },
      ],

      form: new Form({
        project_director_id: this.$route.params.id,
        balance_id: "",
        amount: "",
        comment: "",
        trx_id: "",
      }),
      refund_form: new Form({
        project_director_id: this.$route.params.id,
        balance_id: "",
        amount: "",
        comment: "",
        trx_id: "",
      }),
    };
  },

  /* methods */
  methods: {
    paymentStore() {
      this.form
        .post("/api/admin/project/director/payment/store")
        .then((resp) => {
          console.log(resp);
          if (resp.data.status == true) {
            this.$toasted.show(resp.data.message, {
              type: "success",
              position: "top-center",
              duration: 4000,
            });
            this.create_dialog = false;
            this.getItems();
            this.$store.dispatch("getBalances");
            this.$refs.create_dialog.reset();
          } else {
            this.$toasted.show(resp.data.message, {
              type: "error",
              position: "top-center",
              duration: 4000,
            });
          }
        })
        .catch((error) => {
          console.log(error);
          this.error = error;
        });
    },

    refundStore() {
        this.refund_form
        .post("/api/admin/project/director/refund/store")
        .then((resp) => {
          console.log(resp);
          if (resp.data.status == true) {
            this.$toasted.show(resp.data.message, {
              type: "success",
              position: "top-center",
              duration: 4000,
            });
            this.create_refund_dialog = false;
            this.getItems();
            this.$store.dispatch("getBalances");
            this.$refs.create_refund_dialog.reset();
          } else {
            this.$toasted.show(resp.data.message, {
              type: "error",
              position: "top-center",
              duration: 4000,
            });
          }
        })
        .catch((error) => {
          console.log(error);
          this.error = error;
        });
    },

    statusChange(status) {
      this.status = status;
    },

    receivePayment() {
      this.form.balance_id = "";
      this.form.amount = "";
      this.form.comment = "";
      this.form.trx_id = "";
      this.create_dialog = true;
    },

    refundPayment() {
      this.refund_form.balance_id = "";
      this.refund_form.amount = "";
      this.refund_form.comment = "";
      this.refund_form.trx_id = "";
      this.create_refund_dialog = true;
    },

    /* ========================= List Item ========================= */
    getItems() {
      (this.isLoading = true),
        axios
          .get("/api/admin/project/director/details/" + this.$route.params.id)
          .then((resp) => {
            console.log(resp);
            if (resp.data.status == true) {
              this.payment_list = resp.data.payment_list;
              this.refund_list = resp.data.refund_list;
              this.director = resp.data.director;
              this.isLoading = false;
            }
          })
          .catch((error) => {
            console.log(error);
          });
    },
  },

  computed: {
    balance_list() {
      return this.$store.getters.balances;
    },
  },

  created() {
    this.getItems();
    this.$store.dispatch("getBalances");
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

ul.project__details__account li {
  padding: 10px;
  border: 1px solid #ddd;
  border-bottom: 0;
}
ul.project__details__account li:last-child {
  border-bottom: 1px solid #ddd;
}

.status_background {
  padding: 5px 10px;
  border-radius: 5px;
  color: #fff;
  font-size: 13px;
  font-weight: 700;
  text-transform: uppercase;
}

.status__button button {
  display: inline-block;
  padding: 5px 15px;
  border: 1px solid #ddd;
  border-radius: 50px;
  margin: 0px 5px;
  transition: all ease 0.3s;
}

.active,
.status__button button:hover {
  background-color: #1976d2 !important;
  border-color: #1976d2 !important;
  color: #fff;
}

.action_button {
  color: #fff !important;
}
</style>
