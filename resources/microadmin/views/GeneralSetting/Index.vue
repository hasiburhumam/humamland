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
                                        General Setting
                                    </h3>
                                </div>
                            </v-col>
                        </v-row>
                        <!-- end Heading -->

                        <!-- Body -->
                        <v-progress-linear indeterminate color="cyan" v-if="loading"></v-progress-linear>
                        <form @submit.prevent="generalInfoStore()" @keydown="form.onKeydown($event)" enctype="multipart/form-data" v-else>
                            <div class="form-body">
                                <v-row class="justify-center">
                                    <v-col md="12" cols="12">
                                        <div class="custom__card">
                                            <div class="custom__card_body">
                                                <v-row class="form_custom_row">
                                                    <v-col>
                                                        <label for="">Title
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.title" dense outlined placeholder="Title..."></v-text-field>
                                                        <has-error :form="form" field="title"></has-error>
                                                    </v-col>
                                                    <v-col>
                                                        <label for="">Office Time
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.office_time" dense outlined placeholder="Office Time..."></v-text-field>
                                                        <has-error :form="form" field="office_time"></has-error>
                                                    </v-col>
                                                </v-row>

                                                <v-row class="form_custom_row">
                                                    <v-col>
                                                        <label for="">Contact Number
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.contact_number" dense outlined placeholder="01XXXXXXXX"></v-text-field>
                                                        <has-error :form="form" field="contact_number"></has-error>
                                                    </v-col>
                                                    <v-col>
                                                        <label for="">Contact Email
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.contact_email" type="email" dense outlined placeholder="example@gmail.com"></v-text-field>
                                                        <has-error :form="form" field="contact_email"></has-error>
                                                    </v-col>
                                                </v-row>

                                                <v-row class="form_custom_row">
                                                    <v-col>
                                                        <label for="">Contact Address
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.contact_address" dense outlined placeholder="Contact Address"></v-text-field>
                                                        <has-error :form="form" field="contact_address"></has-error>
                                                    </v-col>
                                                    <v-col>
                                                        <label for="">About Us
                                                            <span class="req_star">*</span></label>
                                                        <v-textarea v-model="form.about_us" dense outlined placeholder="About Us"></v-textarea>
                                                        <has-error :form="form" field="about_us"></has-error>
                                                    </v-col>

                                                </v-row>

                                                <!-- Socials Part -->
                                                <h4 class="mt-3 mb-2">
                                                    Social Link
                                                </h4>

                                                <v-row class="form_custom_row">
                                                    <v-col>
                                                        <label for=""> Google map
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.google_map" dense outlined placeholder="https://example.com"></v-text-field>
                                                        <has-error :form="form" field="google_map"></has-error>
                                                    </v-col>
                                                    <v-col>
                                                        <label for=""> website_link
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.website_link" dense outlined placeholder="https://example.com"></v-text-field>
                                                        <has-error :form="form" field="website_link"></has-error>
                                                    </v-col>
                                                
                                                </v-row>

                                                <v-row class="form_custom_row">
                                                    <v-col>
                                                        <label for="">Facebook Url
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.facebook_url" dense outlined placeholder="https://example.com"></v-text-field>
                                                        <has-error :form="form" field="facebook_url"></has-error>
                                                    </v-col>
                                                    <v-col>
                                                        <label for="">Twitter Url
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.twitter_url" dense outlined placeholder="https://example.com"></v-text-field>
                                                        <has-error :form="form" field="twitter_url"></has-error>
                                                    </v-col>
                                                </v-row>

                                                <v-row class="form_custom_row">
                                                    <v-col>
                                                        <label for="">Linkedin Url
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.linkedin_url" dense outlined placeholder="https://example.com"></v-text-field>
                                                        <has-error :form="form" field="linkedin_url"></has-error>
                                                    </v-col>
                                                    <v-col>
                                                        <label for="">Youtube
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.youtube_url" dense outlined placeholder="https://example.com"></v-text-field>
                                                        <has-error :form="form" field="youtube_url"></has-error>
                                                    </v-col>
                                                    <v-col>
                                                        <label for="">Instagram Url
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.instagram_url" dense outlined placeholder="https://example.com"></v-text-field>
                                                        <has-error :form="form" field="instagram_url"></has-error>
                                                    </v-col>
                                                </v-row>

                                                <v-row class="form_custom_row">
                                                    <v-col>
                                                        <label for="">Completed Projects
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.completed_projects" dense outlined placeholder="https://example.com"></v-text-field>
                                                        <has-error :form="form" field="completed_projects"></has-error>
                                                    </v-col>
                                                    <v-col>
                                                        <label for="">On Going Projects
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.on_going_projects" dense outlined placeholder="https://example.com"></v-text-field>
                                                        <has-error :form="form" field="on_going_projects"></has-error>
                                                    </v-col>
                                                    <v-col>
                                                        <label for="">Upcoming Projects
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.upcoming_projects" dense outlined placeholder="https://example.com"></v-text-field>
                                                        <has-error :form="form" field="upcoming_projects"></has-error>
                                                    </v-col>
                                                    <v-col>
                                                        <label for="">Units Handovered
                                                            <span class="req_star">*</span></label>
                                                        <v-text-field v-model="form.units_hand_overed" dense outlined placeholder="https://example.com"></v-text-field>
                                                        <has-error :form="form" field="units_hand_overed"></has-error>
                                                    </v-col>
                                                </v-row>

                                                <div class="text-center pb-5 mt-5">
                                                    <button :disabled="form.busy" type="submit" class="create__button submit_button">
                                                        <i class="fa fa-spin fa-spinner" v-if="form.busy"></i>SAVE
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </v-col>
                                </v-row>
                            </div>
                        </form>

                        <v-row style="margin-top: 15px">
                            <!-- main logo -->
                            <v-col>
                                <v-progress-linear indeterminate color="cyan" v-if="loading"></v-progress-linear>
                                <form @submit.prevent="fileUpload()" @keydown="fileForm.onKeydown($event)" enctype="multipart/form-data" v-else>
                                    <div class="form-body">
                                        <v-row class="justify-center">
                                            <v-col md="4" cols="6">
                                                <div class="custom__card">
                                                    <div class="custom__card_body">
                                                        <div class="mb-2">
                                                            <label for="">Logo
                                                                <span class="req_star">*</span></label>
                                                            <div class="image_box_wrapper">
                                                                <input type="file" name="main_logo" class="custom__form__control" @change="uploadLogo" prepend-icon="mdi-file-image">
                                                            </div>
                                                        </div>

                                                        <div class="mb-2">
                                                            <img :src="preview_main_logo" class="preview_image" alt="Main Logo">
                                                        </div>

                                                    </div>
                                                </div>
                                            </v-col>
                                            
                                            <v-col md="4" cols="6">
                                                <div class="custom__card">
                                                    <div class="custom__card_body">
                                                        <div class="mb-2">
                                                            <label for="">Fav Icon
                                                                <span class="req_star">*</span></label>
                                                            <div class="image_box_wrapper">
                                                                <input type="file" class="custom__form__control" @change="uploadFavIcon" prepend-icon="mdi-file-image">
                                                            </div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <img :src="preview_favicon" class="preview_image" alt="Main Logo">
                                                        </div>

                                                    </div>
                                                </div>
                                            </v-col>
                                        </v-row>

                                        <v-row>
                                            <v-col>
                                                <div class="text-center pb-5 mt-5">
                                                    <button :disabled="fileForm.busy" type="submit" class="create__button submit_button">
                                                        <i class="fa fa-spin fa-spinner" v-if="fileForm.busy"></i>SAVE
                                                    </button>
                                                </div>
                                            </v-col>
                                        </v-row>
                                    </div>
                                </form>
                            </v-col>
                        </v-row>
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
import ClassicEditor from "@ckeditor/ckeditor5-build-classic";
import { HasError } from "vform/src/components/bootstrap5";
import axios from "axios";
Vue.component(HasError.name, HasError);

export default {
    data() {
        return {
            form: new Form({
                title: "",
                contact_number: "",
                contact_email: "",
                office_time: "",
                website_link: "",
                contact_address: "",
                facebook_url: "",
                instagram_url: "",
                linkedin_url: "",
                completed_projects: "",
                on_going_projects: "",
                upcoming_projects: "",
                units_hand_overed: "",
                video_url: "",
                youtube_url: "",
                twitter_url: "",
                google_map: "",
                about_us: "",
            }),

            /* ++++++++++++++ Main Logo ++++++++++++++ */
            fileForm: new Form({
                logo: "",
                fav_icon: "",
            }),

            item_id: "",
            base_url: this.$store.state.image_base_link,
            preview_main_logo: "",
            preview_footer_logo: "",
            preview_favicon: "",
            /* Loading Property */
            loading: true,
            /* Editor */
            editor: ClassicEditor,
            editorConfig: {},
            /* Editor */
        };
    },

    methods: {
        /* Find Data */
        findData() {
            this.loading = true;
            axios
                .get("/api/admin/general-settings")
                .then((resp) => {
                    console.log(resp);
                    if (resp.data.status == true) {
                        let item = resp.data.general_settings;

                        this.item_id = item.id;

                        (this.form.title = item.title),
                        (this.form.contact_number = item.contact_number),
                        (this.form.contact_email = item.contact_email),
                        (this.form.office_time = item.office_time),
                        (this.form.website_link = item.website_link),
                        (this.form.contact_address = item.contact_address),
                        (this.form.facebook_url = item.facebook_url),
                        (this.form.twitter_url = item.twitter_url),
                        (this.form.instagram_url = item.instagram_url),
                        (this.form.linkedin_url = item.linkedin_url),
                        (this.form.video_url = item.video_url),
                        (this.form.youtube_url = item.youtube_url),
                        (this.form.google_map = item.google_map),
                        (this.form.about_us = item.about_us),
                        (this.form.completed_projects = item.completed_projects),
                        (this.form.on_going_projects = item.on_going_projects),
                        (this.form.upcoming_projects = item.upcoming_projects),
                        (this.form.units_hand_overed = item.units_hand_overed),
                        (this.preview_main_logo = this.base_url + item.logo);
                        this.preview_favicon = this.base_url + item.fav_icon;

                        this.loading = false;
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.error = error;
                });
        },
        // Update General Information
        generalInfoStore() {
            this.form
                .post("/api/admin/general-settings/basic-info/update/" + this.item_id)
                .then((resp) => {
                    console.log(resp);
                    if (resp.data.status == true) {
                        this.$toasted.show(resp.data.message, {
                            type: "success",
                            position: "top-center",
                            duration: 4000,
                        });
                        location.reload();
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.error = error;
                });
        },

        fileUpload() {
            this.fileForm
                .post("/api/admin/general-settings/file/upload/" + this.item_id)
                .then((resp) => {
                    console.log(resp);
                    if (resp.data.status == true) {
                        this.$toasted.show(resp.data.message, {
                            type: "success",
                            position: "top-center",
                            duration: 4000,
                        });
                        location.reload();
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.error = error;
                });
        },

        uploadLogo(e) {
            const file = e.target.files[0];
            this.fileForm.logo = file;
        },

        

        uploadFavIcon(e) {
            const file = e.target.files[0];
            this.fileForm.fav_icon = file;
        },

        /* END METHODS */
    },

    created() {
        this.findData();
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

input.custom__form__control {
    border: 1px solid #ddd;
    width: 100%;
    padding: 5px;
    border-radius: 5px;
    margin-top: 6px;
}
</style>
