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
                                            Edit Project
                                        </h3>
                                    </div>
                                </v-col>

                                <v-col cols="12" md="6" lg="6">
                                    <div
                                        class="d-flex justify-end align-items-center mt-2"
                                    >
                                        <router-link
                                            :to="{
                                                name: 'admin_project_list',
                                            }"
                                        >
                                            <button class="create__button">
                                                <i
                                                    class="fa-solid fa-list fa-fade mr-1"
                                                ></i>
                                                Back Project List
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
                                                            Category
                                                            <span
                                                                class="req_star"
                                                                >*</span
                                                            ></label
                                                        >
                                                        <v-autocomplete
                                                            placeholder="Select Category"
                                                            v-model="
                                                                form.category_id
                                                            "
                                                            :items="categoryList"
                                                            item-text="name"
                                                            item-value="id"
                                                            item-key="id"
                                                            dense
                                                            outlined
                                                            
                                                            required
                                                        ></v-autocomplete>
                                                        <has-error
                                                            :form="form"
                                                            field="category_id"
                                                        ></has-error>
                                                    </v-col>

                                                        <v-col>
                                                            <label for="">
                                                                Project Name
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
                                                        
                                                    </v-row>

                                                    <v-row
                                                        class="form_custom_row"
                                                    >
                                                        <v-col>
                                                            <label for=""
                                                                >Start Date</label
                                                            >
                                                            <v-text-field
                                                                v-model="
                                                                    form.start_date
                                                                "
                                                                dense
                                                                outlined
                                                                type="date"
                                                            ></v-text-field>
                                                            <has-error
                                                                :form="form"
                                                                field="start_date"
                                                            ></has-error>
                                                        </v-col>
                                                        <v-col>
                                                            <label for=""
                                                                >End Date</label
                                                            >
                                                            <v-text-field
                                                                v-model="
                                                                    form.deadline_date
                                                                "
                                                                dense
                                                                outlined
                                                                type="date"
                                                            ></v-text-field>
                                                            <has-error
                                                                :form="form"
                                                                field="deadline_date"
                                                            ></has-error>
                                                        </v-col>

                                                        
                                                    </v-row>

                                                    <v-row
                                                        class="form_custom_row"
                                                    >
                                                        <v-col>
                                                            <label for=""
                                                                >Description
                                                                <span
                                                                    class="req_star"
                                                                    >*</span
                                                                ></label
                                                            >
                                                            <ckeditor :editor="editor" :class="{
                                                                'is-invalid': form.errors.has(
                                                                    'description'
                                                                ),
                                                            }" v-model="form.description" :config="editorConfig"></ckeditor>



                                                            <has-error
                                                                :form="form"
                                                                field="description"
                                                            ></has-error>
                                                        </v-col>
                                                    </v-row>

                                                    <v-row
                                                        class="form_custom_row"
                                                    >
                                                        <v-col>
                                                            <label for="">
                                                                Share Qty
                                                                <span
                                                                    class="req_star"
                                                                    >*</span
                                                                ></label
                                                            >
                                                            <v-text-field
                                                                v-model="form.share_qty"
                                                                dense
                                                                outlined
                                                                placeholder="50"
                                                                required
                                                            ></v-text-field>
                                                            <has-error
                                                                :form="form"
                                                                field="share_qty"
                                                            ></has-error>
                                                        </v-col>
                                                       
                                                            <v-col
                                                            >
                                                            <label for="">
                                                                Status
                                                                <span
                                                                    class="req_star"
                                                                    >*</span
                                                                ></label
                                                            >
                                                                <v-select
                                                                :items="show"
                                                                dense
                                                                outlined
                                                                v-model="form.show"
                                                                label="Select Status"
                                                                ></v-select>
                                                            </v-col>
                                                    </v-row>

                                                    <v-row>
                                                        <v-col>
                                                            <div class="mb-2">
                                                                <label for=""
                                                                    >Image
                                                                    <span
                                                                        class="req_star"
                                                                        >*</span
                                                                    ></label
                                                                >
                                                                <div
                                                                    class="image_box_wrapper"
                                                                >
                                                                    <v-text-field
                                                                        label="Select Image"
                                                                        @click="
                                                                            pickFile
                                                                        "
                                                                        v-model="
                                                                            form.imageName
                                                                        "
                                                                        dense
                                                                        outlined
                                                                        prepend-icon="mdi-file-image"
                                                                    ></v-text-field>
                                                                    <input
                                                                        type="file"
                                                                        style="
                                                                            display: none;
                                                                        "
                                                                        ref="image"
                                                                        accept="image/jpeg, image/jpg, image/png"
                                                                        @change="
                                                                            onFilePicked
                                                                        "
                                                                    />
                                                                    <br />
                                                                   

                                                                   
                                                                </div>
                                                            </div>
                                                        </v-col>
                                                        <v-col>
                                                            <img
                                                                        :src="
                                                                            form.imageUrl
                                                                        "
                                                                        v-if="
                                                                            form.imageUrl
                                                                        "
                                                                        class="preview_image"
                                                                    />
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
import ClassicEditor from "@ckeditor/ckeditor5-build-classic";
Vue.component(HasError.name, HasError);

export default {
  data() {
    return {
      form: new Form({
        category_id: "",
        name: "",
        start_date: "",
        deadline_date: "",
        description: "",
        share_qty: 0,
        /* =================== Image Process =================== */
        imageUrl: "",
        imageFile: null,
        imageName: "",
        show: "",
      }),
      categoryList: [],
      base_url: this.$store.state.image_base_link,
      /* Loading Property */
      loading: true,
      /* Editor */
      editor: ClassicEditor,
      editorConfig: {},
      /* Editor */
      show: ["on", "off"],
    };
  },

  methods: {
    getCategory() {
      (this.isLoading = true),
        axios
          .get("/api/admin/categories")
          .then((resp) => {
            console.log(resp);
            if (resp.data.status == true) {
              this.categoryList = resp.data.data_list;
              this.isLoading = false;
            }
          })
          .catch((error) => {
            console.log(error);
          });
    },
    /* Find Project Data */
    findProject() {
      this.loading = true;
      axios
        .get("/api/admin/projects/" + this.$route.params.id)
        .then((resp) => {
          console.log(resp);
          if (resp.data.status == true) {
            let item = resp.data.item;
            this.item_id = item.id;
            this.form.name = item.name;
            this.form.category_id = item.category_id;
            this.form.start_date = item.start_date;
            this.form.deadline_date = item.deadline_date;
            this.form.description = item.description;
            this.form.share_qty = item.share_qty;
            this.form.show = item.show;

            this.form.imageUrl = this.base_url + item.image;
            this.loading = false;
          }
        })
        .catch((error) => {
          console.log(error);
          this.error = error;
        });
    },

    store() {
      this.form
        .post("/api/admin/projects/" + this.$route.params.id)
        .then((resp) => {
          console.log(resp);
          if (resp.data.status == true) {
            this.$toasted.show(resp.data.message, {
              type: "success",
              position: "top-center",
              duration: 4000,
            });
            this.$router.push({
              name: "admin_project_list",
            });
          }
        })
        .catch((error) => {
          console.log(error);
          this.error = error;
        });
    },

    /* Image Upload */
    pickFile() {
      this.$refs.image.click();
    },

    onFilePicked(e) {
      const files = e.target.files;
      if (files[0] !== undefined) {
        this.form.imageName = files[0].name;
        if (this.form.imageName.lastIndexOf(".") <= 0) {
          return;
        }
        const fr = new FileReader();
        fr.readAsDataURL(files[0]);
        fr.addEventListener("load", () => {
          this.form.imageUrl = fr.result;
          this.form.imageFile = files[0];
        });
      } else {
        this.form.imageName = "";
        this.form.imageFile = "";
        this.form.imageUrl = "";
      }
    },
    /* Image Upload */
  },

  created() {
    this.getCategory();
    this.findProject();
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
