<template>
    <div>
        <section>
            <div class="auth-area">
                <v-container>
                    <v-row style="
                            justify-content: center;
                            align-items: center;
                            height: 100vh;
                        ">
                        <v-col cols="12" lg="5" xl="5" md="6">
                            <v-card class="card auth-card">
                                <div class="auth-head">
                                    <v-row>
                                        <v-col cols="7" class="auth-phone-width-text">
                                            <div color="blue-darken-3" class="py-6 px-6">
                                                <h5 class="auth-main-title text-primary text-center">
                                                    Account Register
                                                </h5>

                                            </div>
                                        </v-col>
                                        <v-col cols="5" class="align-self-end auth-phone-width-img">
                                            <img :src="static_image +
                                                'profile/1.png'
                                                " alt="" class="img-fluid" />
                                        </v-col>
                                    </v-row>
                                </div>
                                <div class="card-body py-6 px-6">
                                    <div class="auth-logo">
                                        <a href="index.html">
                                            <img :src="static_image +
                                                'logo/logo.png'
                                                " alt="" />
                                        </a>
                                    </div>
                                    <div class="p-2">
                                        <form @submit.prevent="register" @keydown="form.onKeydown($event)">
                                            <div class="form-group-content mb-3">
                                                <label class="form-group-label">Name</label>
                                                <input class="form-group-input" type="text" v-model="form.name"
                                                    placeholder="Enter name" />
                                                <has-error :form="form" field="name"></has-error>
                                            </div>

                                            <div class="form-group-content mb-3">
                                                <label class="form-group-label">Email</label>
                                                <input class="form-group-input" type="email" v-model="form.email"
                                                    placeholder="Enter Email Address" />
                                                <has-error :form="form" field="email"></has-error>
                                            </div>

                                            <div class="form-group-content">
                                                <label class="form-group-label">Password</label>
                                                <input class="form-group-input" type="password" v-model="form.password"
                                                    placeholder="********" />
                                                <has-error :form="form" field="password"></has-error>
                                            </div>

                                            <div class="form-group-content">
                                                <label class="form-group-label">Image</label>
                                                <input type="file" name="images" class="form-control img_input"
                                                    @change="uploadImage" />
                                                <!-- Preview -->
                                                <div v-if="imagePreview" class="mt-2">
                                                    <img :src="imagePreview" alt="Image Preview"
                                                        style="max-width: 200px; max-height: 200px;" />
                                                </div>
                                                <has-error :form="form" field="password"></has-error>
                                            </div>

                                            <!-- <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    id="remember-check"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="remember-check"
                                                >
                                                    Remember me
                                                </label>
                                            </div> -->

                                            <div class="mt-3 d-grid">
                                                <button class="login__button" type="submit">
                                                    <v-progress-circular v-if="loading" indeterminate color="primary"
                                                        style="
                                                            width: 20px;
                                                            height: 20px;
                                                            margin-right: 10px;
                                                        "></v-progress-circular> REGISTER
                                                </button>
                                            </div>
                                            <div class="mt-3 d-grid" style="display: flex; gap: 10px;">
                                                <p>Already have an account?</p> <router-link :to="{ name: 'member_login' }">Login</router-link>

                                            </div>

                                            <!-- <div class="mt-4 text-center">
                                                <a
                                                    href="#"
                                                    class="auth-forget-password"
                                                    ><i
                                                        class="fa-solid fa-lock"
                                                    ></i>
                                                    Forgot your password?</a
                                                >
                                            </div> -->
                                        </form>
                                    </div>
                                </div>
                            </v-card>

                            <!-- <div class="mt-5 text-center">
                                <div class="auth-footer">
                                    <p class="auth-footer-pra">
                                        Don't have an account ?
                                        <a
                                            href="register.html"
                                            class="auth-sign-up text-primary"
                                        >
                                            Signup now
                                        </a>
                                    </p>
                                    <p class="auth-footer-pra">
                                        ©
                                        {{ new Date().getFullYear() }}
                                        MIT. Crafted with
                                        <i class="fa fa-heart text-danger"></i>
                                        by Mohasagor
                                    </p>
                                </div>
                            </div> -->
                        </v-col>
                    </v-row>
                </v-container>
            </div>
        </section>
    </div>
</template>

<script>
import Form from "vform";
import { HasError } from "vform/src/components/bootstrap5";
Vue.component(HasError.name, HasError);

export default {
    data() {
        return {
            static_image: this.$store.state.static_image_link,
            valid: true,
            form: new Form({
                name: '',
                email: "",
                password: "",
                images: "",
            }),
            loading: false,
            imagePreview: null,
        };
    },

    methods: {
        register() {
            this.loading = true;

            this.form.post("/api/member/register", this.form, {
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
                .then((resp) => {
                    if (resp.data.status == true) {
                        this.$store.dispatch("member").then(() => {
                            this.$router.push({ name: "member_dashboard" });
                        });

                        this.$toasted.show(resp.data.message, {
                            type: "success",
                            position: "top-right",
                            duration: 2000,

                        });
                    } else {
                        this.$toasted.show(
                            "Your given credentials do not match our records",
                            {
                                type: "error",
                                position: "top-right",
                                duration: 2000,
                            }
                        );
                    }
                    this.loading = false;
                })
                .catch((error) => {
                    console.log(error);
                    if (error.response && error.response.data && error.response.data.errors) {
                        for (let field in error.response.data.errors) {
                            this.$toasted.show(error.response.data.errors[field][0], {
                                type: "error",
                                position: "top-right",
                                duration: 2000,
                            });
                        }
                    } else {
                        this.$toasted.show("Login failed", {
                            type: "error",
                            position: "top-right",
                            duration: 2000,
                        });
                    }
                    this.loading = false;
                });
        },

        uploadImage(e) {
            const file = e.target.files[0];
            if (!file) return;
            console.log(file);
            this.form.images = file;
            // Set preview
            this.imagePreview = URL.createObjectURL(file);
        },
    },
};
</script>
<style scoped>
.v-card {
    padding: 30px !important;
}

.invalid-feedback.d-block {
    display: block;
    text-align: left;
    font-size: 13px;
    color: red;
    font-weight: 500;
    font-style: italic;
    margin-left: 5px;
}
</style>
