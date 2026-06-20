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
                                    <div
                                        class="form-top-title"
                                    >
                                        <router-link
                                            :to="{
                                                name: 'admin_client_list',
                                            }"
                                        >
                                            <button class="create__button">
                                                <i
                                                    class="fa-solid fa-list fa-fade mr-1"
                                                ></i>
                                                Client List
                                            </button>
                                        </router-link>
                                    </div>
                                </v-col>
                            </v-row>
                            <!-- end Heading -->

                            <!-- Body -->
                            <v-progress-linear
                                indeterminate
                                color="cyan"
                                v-if="loading"
                            ></v-progress-linear>
                            <form
                                @submit.prevent="update()"
                                v-else
                            >
                                <div class="form-body">
                                    <v-row class="justify-center">
                                        <v-col md="12" cols="12">
                                            <div class="custom__card">
                                                <div class="custom__card_body">
                                                    <v-row
                                                        class="form_custom_row"
                                                    >
                                                        <v-col>
                                                            <label for="">
                                                                Name
                                                                <span
                                                                    class="req_star"
                                                                    >*</span
                                                                ></label
                                                            >
                                                            <v-text-field
                                                                v-model="
                                                                    form.name
                                                                "
                                                                dense
                                                                outlined
                                                                placeholder="Name..."
                                                                required
                                                            ></v-text-field>
                                                            <has-error
                                                                :form="form"
                                                                field="name"
                                                            ></has-error>
                                                        </v-col>


                                                        <v-col>
                                                            <label for="">
                                                                Phone
                                                                <span
                                                                    class="req_star"
                                                                    >*</span
                                                                ></label
                                                            >
                                                            <v-text-field
                                                                v-model="
                                                                    form.phone
                                                                "
                                                                dense
                                                                outlined
                                                                placeholder="Phone..."
                                                                required
                                                                
                                                            ></v-text-field>
                                                            <has-error
                                                                :form="form"
                                                                field="phone"
                                                            ></has-error>
                                                        </v-col>

                                                        
                                                    </v-row>

                                                    <v-row
                                                        class="form_custom_row"
                                                    >
                                                        <v-col>
                                                            <label for="">
                                                                Address
                                                                <span
                                                                    class="req_star"
                                                                    >*</span
                                                                ></label
                                                            >
                                                            <v-text-field
                                                                v-model="
                                                                    form.address
                                                                "
                                                                dense
                                                                outlined
                                                                placeholder="Address..."
                                                                required
                                                            ></v-text-field>
                                                            <has-error
                                                                :form="form"
                                                                field="address"
                                                            ></has-error>
                                                        </v-col>

                                                        
                                                    </v-row>
                                                    <v-row>
                                                        <v-col>
                                                            <label for="">
                                                                Comment
                                                            </label>
                                                            <v-textarea
                                                                v-model="
                                                                    form.comment
                                                                "
                                                                dense
                                                                outlined
                                                                placeholder="comment..."
                                                                required
                                                            ></v-textarea>
                                                            <has-error
                                                                :form="form"
                                                                field="comment"
                                                            ></has-error>
                                                        </v-col>
                                                    </v-row>
                                                </div>
                                            </div>
                                        </v-col>
                                    </v-row>
                                </div>

                                <div class="text-center pb-5 mt-5">
                                    <button
                                        :disabled="form.busy"
                                        type="submit"
                                        class="create__button submit_button"
                                    >
                                        <i
                                            class="fa fa-spin fa-spinner"
                                            v-if="form.busy"
                                        ></i
                                        >SAVE
                                    </button>
                                </div>
                            </form>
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
import Vue from "vue";
import Form from "vform";
import { HasError } from "vform/src/components/bootstrap5";
Vue.component(HasError.name, HasError);

export default {
 created(){
    this.editClient();
 },
  data() {
    return {
      form: new Form({
        name: "",
        phone: "",
        comment: "",
        address: "",
      }),
      loading: true,
    };
  },

  methods: {

    editClient(){
        axios
        .get('/api/admin/client/edit/' + this.$route.params.id)
        .then((resp)=>{
            console.log(resp);
            if(resp.data.status){
                let client = resp.data.client;
                this.form.name = client.name;
                this.form.phone = client.phone;
                this.form.address = client.address;
                this.form.comment = client.comment;
                this.loading = false;
            }
        })
    },

    update() {
      this.form
        .post("/api/admin/client/update/" + this.$route.params.id)
        .then((resp) => {
          console.log(resp);
          if (resp.data.status) {
            this.$toasted.show(resp.data.message, {
              type: "success",
              position: "top-center",
              duration: 4000,
            });
            this.$router.push({
              name: "admin_client_list",
            });
          }
        })
        .catch((error) => {
          console.log(error);
          this.error = error;
        });
    },

    

   
  },

  
};
</script>
<style lang="scss" scoped>


.v_check {
  display: inline-block;
  margin: 0px 10px 5px;
  padding: 3px;
}
</style>
