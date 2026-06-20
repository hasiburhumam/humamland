<template lang="">
    <div>
        <!-- ============= Section All Form Area Start =============== -->
        <section class="">
            <div class="frame-container">
                <div class="frame" ref="printcontent">
                    <img :src="static_image_url + 'static/money-receipt.png'" alt=""/>
                    <div class="id">
                        <p>{{id}}</p>
                    </div>
                    <div class="date">
                        <p>{{convertedDate}}</p>
                    </div>
                    <div class="receipt_name">
                        <p>{{receipt_name}}</p>
                    </div>
                    <div class="project_name">
                        <p>{{project_name}}</p>
                    </div>

                    <div class="amount">
                        <p>TK. {{parseInt(amount)}}</p>
                    </div>

                    <div class="balance_name">
                        <p>{{balance_name}}</p>
                    </div>

                    <div class="total_paid_amount">
                        <p>TK. {{ parseInt(total_paid_amount) }}</p>
                    </div>
                    <div class="due_amount">
                        <p>TK. {{parseInt(total_amount - total_paid_amount)}}</p>
                    </div>
                    

                </div>
                <div class="download_btn">
                    <button ref="Btn" class="btn btn-success" id="dw_bt" @click="moneyReceiptDownload">
                        <i class="fa fa-download" aria-hidden="true"></i> Download
                    </button>
                </div>
            </div>
        </section>
        <!-- ============= Section All Form Area End =============== -->
    </div>
</template>
<!-- script -->
<script>
import Form from "vform";
import { HasError } from "vform/src/components/bootstrap5";
import html2canvas from "html2canvas";
Vue.component(HasError.name, HasError);
export default {
    created() {
        this.moneyReceiptView();
        // setTimeout(() => {
        //     this.moneyReceiptDownload();
        // }, 500);
    },
    data() {
        return {
            static_image_url: this.$store.state.static_image_link,
            receipt_name: "",
            project_name: "",
            amount: 0,
            balance_name: "",
            total_paid_amount: 0,
            total_amount: 0,
            id: "",
            date: "",
            convertedDate: "",
        };
    },

    /* methods */
    methods: {
        async moneyReceiptDownload() {
            const el = this.$refs.printcontent;

            const options = {
                type: 'dataURL',
            };
            const printCanvas = await html2canvas(el, options);

            const link = document.createElement('a');
            link.setAttribute('download', 'download.png');
            link.setAttribute('href', printCanvas.toDataURL('image/png').replace('image/png', 'image/octet-stream'),);
            link.click();
        },

        moneyReceiptView() {
            axios
                .get('/api/admin/payment-wise/money/receipt/' + this.$route.params.id)
                .then(resp => {
                    console.log(resp);
                    if (resp.data.success == true) {
                        let payment = resp.data.payment;
                        this.id = payment.id;
                        this.date = payment.created_at;
                        this.receipt_name = payment.project_director.name;
                        this.project_name = payment.project_director.project.name;
                        this.amount = payment.amount;
                        this.balance_name = payment.balance.name;
                        this.total_paid_amount = payment.project_director.total_paid_amount;
                        this.total_amount = payment.project_director.total_amount;
                        this.convertDateTimeToDate();
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
        },


        convertDateTimeToDate() {
            const dateObject = new Date(this.date);
            const datePart = dateObject.toISOString().split('T')[0];
            this.convertedDate = datePart;
        },
    },

    
};
</script>
<style>
.frame{
    position: relative;
}

.id {
    position: absolute;
    top: 37.8%;
    color: #000000;
    font-size: 25px;
    left: 19%;
    font-style: italic;
}

.date {
    position: absolute;
    top: 36.6%;
    color: #000000;
    font-size: 22px;
    left: 69%;
    font-style: italic;
}

.receipt_name {
    position: absolute;
    top: 43%;
    color: #000000;
    font-size: 30px;
    left: 26%;
    font-style: italic;
}

.project_name {
    position: absolute;
    top: 51%;
    color: #000000;
    font-size: 30px;
    left: 26%;
    font-style: italic;
}

.amount {
    position: absolute;
    top: 60%;
    color: #000000;
    font-size: 20px;
    left: 26%;
    font-style: italic;
    font-weight: bold;
}

.balance_name {
    position: absolute;
    top: 60%;
    color: #000000;
    font-size: 20px;
    left: 66%;
    font-style: italic;
    font-weight: bold;
}

.total_paid_amount {
    position: absolute;
    top: 67%;
    color: #000000;
    font-size: 30px;
    left: 26%;
    font-style: italic;
}

.due_amount {
    position: absolute;
    top: 67%;
    color: #000000;
    font-size: 30px;
    left: 64%;
    font-style: italic;
}

.download_btn{
    top: 2%;
    position: absolute;
    right: 3%;
}
</style>

