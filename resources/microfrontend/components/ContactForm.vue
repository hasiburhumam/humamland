<template lang="">
    <div>
        <div class="container section_padding_top">
            <div class="row">
                <div class="col-md-8 col-sm-12 m-auto">
                    <div class="contact-us-form">
                        <form
                            @submit.prevent="store()"
                            @keydown="form.onKeydown($event)"
                            enctype="multipart/form-data"
                        >
                            <div class="row">
                                <div class="col-md-12 mb-2">
                                    <div class="contact-us-form-item">
                                        <input
                                            type="text"
                                            placeholder="Name"
                                            v-model="form.name"
                                        />
                                        <has-error
                                            :form="form"
                                            field="name"
                                        ></has-error>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <div class="contact-us-form-item">
                                        <input
                                            type="number"
                                            placeholder="01XXXXXXXXX"
                                            v-model="form.phone"
                                        />
                                        <has-error
                                            :form="form"
                                            field="phone"
                                        ></has-error>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <div class="contact-us-form-item">
                                        <input
                                            type="email"
                                            placeholder="example@gmail.com"
                                            v-model="form.email"
                                        />
                                        <has-error
                                            :form="form"
                                            field="email"
                                        ></has-error>
                                    </div>
                                </div>
                                <div class="col-sm-12 mb-2">
                                    <div class="contact-us-form-item">
                                        <textarea
                                            placeholder="Message"
                                            v-model="form.message"
                                        ></textarea>
                                        <has-error
                                            :form="form"
                                            field="message"
                                        ></has-error>
                                    </div>
                                </div>
                                <div class="col-sm-12 mb-2">
                                    <div class="contact-us-form-btn">
                                        <button
                                            type="submit"
                                            class="contact-us-form-btn-link"
                                            :disabled="form.busy"
                                        >
                                            <i
                                                class="fa fa-spin fa-spinner"
                                                v-if="form.busy"
                                            ></i
                                            >Submit
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- col end -->
            </div>
            <!-- row end -->
        </div>
        <!-- container end -->
    </div>
</template>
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
                message: "",
            }),
        };
    },

    methods: {
        store() {
            this.form
                .post("/contact-data/store")
                .then((resp) => {
                    console.log(resp);
                    if (resp.data.status == true) {
                        this.$toasted.show(resp.data.message, {
                            type: "success",
                            position: "top-right",
                            duration: 4000,
                        });
                        this.form.name = "";
                        this.form.email = "";
                        this.form.phone = "";
                        this.form.message = "";
                        setInterval(() => {
                            window.location = "/";
                        }, 1000);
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
<style lang=""></style>
