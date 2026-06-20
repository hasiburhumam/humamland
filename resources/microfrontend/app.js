require("./bootstrap");
window.Vue = require("vue").default;
import Toasted from "vue-toasted";

Vue.component("contact-form", require("./components/ContactForm.vue").default);
Vue.component(
    "mail-submit-form",
    require("./components/MailSubmitted.vue").default
);
Vue.use(Toasted);

const app = new Vue({}).$mount("#app");
