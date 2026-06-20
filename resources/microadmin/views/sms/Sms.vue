<template lang="">
    <div>
        <!-- ============= Section All Form Area Start =============== -->
        <section class="">
            <div class="form-area">
                <div class="section-container">
                    <v-row>
                        <v-col lg="12" xl="12" md="12">
                            <v-row class="align-items-center">
                                <v-col cols="12" md="6" lg="6">
                                    <div class="form-top-title">
                                        <h3>
                                            <i class="fa-solid fa-globe"></i>
                                            SMS CAMPAIGN
                                        </h3>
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
                                @submit.prevent="store()"
                                @keydown="form.onKeydown($event)"
                                enctype="multipart/form-data"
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
                                                                MESSAGE
                                                                <span
                                                                    class="req_star"
                                                                    >*</span
                                                                ></label
                                                            >
                                                            <v-text-field @keyup="counter"
                                                                v-model="
                                                                    form.message
                                                                "
                                                                dense
                                                                outlined
                                                                placeholder="message..."
                                                                required
                                                            ></v-text-field>
                                                            <span style="float: right; margin-top: 10px" class="bg-info"
                                                                >{{ total_char }}</span
                                                                >
                                                            <has-error
                                                                :form="form"
                                                                field="message"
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
  data() {
    return {
      form: new Form({
        message: "",
      }),
      /* Loading Property */
      loading: true,
      total_char: "0",
    };
  },

  methods: {

    counter() {
      this.total_char = this.form.message.length;
    },


    store() {
      this.form
        .post("/api/admin/send/message/to/director")
        .then((resp) => {
          console.log(resp);
          if (resp.data.status == true) {
            this.$toasted.show(resp.data.message, {
              type: "success",
              position: "top-center",
              duration: 4000,
            });
          this.form.message = "";
          }
        })
        .catch((error) => {
          console.log(error);
          this.error = error;
        });
    },
  },

  created() {
    setTimeout(() => {
      this.loading = false;
    }, 500);
  },
};
</script>
<style lang="scss" scoped>
input.p_img_upload_field {
  display: none;
}

img.plus_img {
  width: 100px;
}

.v_check {
  display: inline-block;
  margin: 0px 10px 5px;
  padding: 3px;
}
</style>
