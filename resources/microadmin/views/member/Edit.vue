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
                                            Create Member
                                        </h3>
                                    </div>
                                </v-col>

                                <v-col cols="12" md="6" lg="6">
                                    <div
                                        class="d-flex justify-end align-items-center mt-2"
                                    >
                                        <router-link
                                            :to="{
                                                name: 'admin_team_member_list',
                                            }"
                                        >
                                            <button class="create__button">
                                                <i
                                                    class="fa-solid fa-list fa-fade mr-1"
                                                ></i>
                                                Back Member List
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
                                                            ></v-text-field>
                                                            <has-error
                                                                :form="form"
                                                                field="name"
                                                            ></has-error>
                                                        </v-col>

                                                        <v-col>
                                                            <label for=""
                                                                >Phone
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
                                                                Designation
                                                                <span
                                                                    class="req_star"
                                                                    >*</span
                                                                ></label
                                                            >
                                                            <v-text-field
                                                                v-model="
                                                                    form.designation
                                                                "
                                                                dense
                                                                outlined
                                                                placeholder="Designation..."
                                                            ></v-text-field>
                                                            <has-error
                                                                :form="form"
                                                                field="designation"
                                                            ></has-error>
                                                        </v-col>
                                                    </v-row>

                                                    <v-row
                                                        class="form_custom_row"
                                                    >
                                                        <v-col>
                                                            <label for=""
                                                                >Email</label
                                                            >
                                                            <v-text-field
                                                                v-model="
                                                                    form.email
                                                                "
                                                                dense
                                                                outlined
                                                                placeholder="Email..."
                                                            ></v-text-field>
                                                            <has-error
                                                                :form="form"
                                                                field="email"
                                                            ></has-error>
                                                        </v-col>

                                                        <v-col>
                                                            <label for=""
                                                                >Address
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
                                                            ></v-text-field>
                                                            <has-error
                                                                :form="form"
                                                                field="address"
                                                            ></has-error>
                                                        </v-col>
                                                    </v-row>

                                                    <v-row
                                                        class="form_custom_row"
                                                    >
                                                        <v-col cols="6" lg="6">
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
                                                                    <img
                                                                        :src="
                                                                            form.imageUrl
                                                                        "
                                                                        v-if="
                                                                            form.imageUrl
                                                                        "
                                                                        class="preview_image"
                                                                    />
                                                                </div>
                                                            </div>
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
                name: "",
                phone: "",
                email: "",
                designation: "",
                address: "",
                /* =================== Image Process =================== */
                imageUrl: "",
                imageFile: null,
                imageName: "",
            }),
            item_id: "",
            base_url: this.$store.state.image_base_link,
            /* Loading Property */
            loading: true,
        };
    },

    methods: {
        findItem() {
            this.loading = true;
            axios
                .get("/api/admin/team-members/" + this.$route.params.id)
                .then((resp) => {
                    console.log(resp);
                    if (resp.data.status == true) {
                        let item = resp.data.item;
                        this.item_id = item.id;
                        this.form.name = item.name;
                        this.form.phone = item.phone;
                        this.form.email = item.email;
                        this.form.designation = item.designation;
                        this.form.address = item.address;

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
                .post("/api/admin/team-members/" + this.$route.params.id)
                .then((resp) => {
                    console.log(resp);
                    if (resp.data.status == true) {
                        this.$toasted.show(resp.data.message, {
                            type: "success",
                            position: "top-center",
                            duration: 4000,
                        });
                        this.$router.push({
                            name: "admin_team_member_list",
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
        this.findItem();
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
