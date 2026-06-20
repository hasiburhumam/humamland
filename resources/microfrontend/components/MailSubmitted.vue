<template>
    <div>
        <form @submit.prevent="store()" @keydown="form.onKeydown($event)">
            <div class="subscription_input_btn">
                <div class="subscription_input">
                    <input
                        type="email"
                        required
                        :placeholder="
                            language == 'english'
                                ? 'Enter Your E-mail Address...'
                                : 'আপনার ই-মেইল ​​ঠিকানা লিখুন'
                        "
                        v-model="form.email"
                    />
                    <has-error :form="form" field="email"></has-error>
                </div>
                <div class="subscription_btn">
                    <button class="subscription_btn_link">
                        <span
                            >{{
                                language == "english" ? "Subscribe" : "সদস্যতা"
                            }}
                        </span>
                        <span><i class="fa-solid fa-arrow-right"></i></span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>

<script>
import Vue from "vue";
import Form from "vform";
import { HasError } from "vform/src/components/bootstrap5";
Vue.component(HasError.name, HasError);
export default {
    props: ["language"],
    data() {
        return {
            form: new Form({
                email: "",
                ip_address: "",
            }),
        };
    },

    methods: {
        store() {
            this.form
                .post("/news-latter/email/store")
                .then((resp) => {
                    console.log(resp);
                    if (resp.data.status == true) {
                        this.form.email = "";
                        this.form.ip_address = "";
                        this.$toasted.show(resp.data.message, {
                            type: "success",
                            position: "top-right",
                            duration: 4000,
                        });
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.error = error;
                });
        },
        getIPAddress() {
            // Use a public IP address API service
            fetch("https://api.ipify.org?format=json")
                .then((response) => response.json())
                .then((data) => {
                    this.form.ip_address = data.ip;
                })
                .catch((error) => {
                    console.error("Error:", error);
                });
        },
    },

    mounted() {
        this.getIPAddress();
    },
};
</script>

<style scoped>
.invalid-feedback {
    color: #fff !important;
}
</style>
