<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <title>{{ $company->title }} Sale Recipient </title>
    @php
        $general_settings = App\Models\GeneralSetting::latest()->first();    
    @endphp
    <link rel="icon" href="{{ asset('storage/'.$general_settings->favicon) }}"/>

    <style>
        * {
            font-family: 'Arial';
            font-weight: 400 !important;
        }

        #invoice-POS {
            box-shadow: 0 0 1in -0.25in rgba(0, 0, 0, 0.5);
            padding: 2mm;
            margin: 0 auto;
            /* width: 44mm; */
            width: 50mm;
            background: #FFF;
        }

        ::selection {
            background: #f31544;
            color: #FFF;
        }

        ::moz-selection {
            background: #f31544;
            color: #FFF;
        }

        h1 {
            font-size: 1.5em;
            color: #000;
        }

        h2 {
            font-size: .9em;
        }

        h3 {
            font-size: 1.2em;
            font-weight: 300;
            line-height: 2em;
        }

        p {
            font-size: .7em;
            color: #000;
            line-height: 1.2em;

        }

        #top,
        #mid,
        #bot {

            border-bottom: 1px solid #EEE;
        }

        #top {
            min-height: 100px;
        }

        #mid {
            min-height: 80px;
        }

        #bot {
            min-height: 50px;
        }

        #top .logo {
            height: 60px;
            width: 60px;
            background: url(http://michaeltruong.ca/images/logo1.png) no-repeat;
            background-size: 60px 60px;
        }

        .clientlogo {
            float: left;
            height: 60px;
            width: 60px;
            background: url(http://michaeltruong.ca/images/client.jpg) no-repeat;
            background-size: 60px 60px;
            border-radius: 50px;
        }

        .info {
            display: block;
            margin-left: 0;
        }

        .title {
            float: right;
        }

        .title p {
            text-align: right;

        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .table_heading {
            font-size: .8em;
            background: #EEE;


        }

        .tabletitle {
            font-size: .8em;
            background: #EEE;
            line-height: 4px;
        }

        .service {
            border-bottom: 1px solid #EEE;
        }

        .item {
            width: 24mm;
        }

        .itemtext {
            font-size: .7em;
            color: #000;

            font-family: 'Arial';
        }

        #legalcopy {
            margin-top: 5mm;
        }

        .btn-pr {
            text-align: right;
            display: block;
            position: fixed;
            right: 0;
            top: 280px;
        }

        .btn-pr button {
            height: 50px;
        }
    </style>

</head>

<body>

    <div class="btn-pr">
        <button class="btn btn-success text-center print-button" onclick="allPrint()" id="print"><i
                class="fa fa-print"></i></button>
    </div>
    <div id="invoice-POS">

        <center id="top">
            <img class="logo" src="{{ asset('storage/' . $company->logo) }}">
            <div class="info">
                <h2>{{ $company->name }}</h2>
            </div>
            <!--End Info-->
        </center>
        <!--End InvoiceTop-->

        <div id="mid">
            <div class="info">
                <h5 style="margin-bottom:30px">customer details</h5>
                <p style="margin-top:-20px;">
                    Phone : {{ $sale->customer->phone ?? '' }} <br />
                    Name : {{ $sale->customer->name ?? '' }} <br />
                    Address : {{ $sale->customer->address ?? '' }} <br />
                </p>
            </div>
        </div>
        <!--End Invoice Mid-->

        <div id="bot">

            <div id="table">
                <table>
                    <tr class="table_heading">
                        <td class="item">
                            <h2>Item</h2>
                        </td>
                        <td class="Hours">
                            <h2>Qty</h2>
                        </td>
                        <td>
                            <h2>Amount</h2>
                        </td>
                    </tr>

                    @foreach ($sale_items as $k => $item)
                        <tr class="service">
                            <td class="tableitem">
                                <p class="itemtext">{{ $item->product->name ?? '' }} ({{ $item->product->code ?? '' }})
                                </p>
                            </td>
                            <td class="tableitem">
                                <p class="itemtext">{{ $item->qty }} </p>
                            </td>
                            <td class="tableitem">
                                <p class="itemtext">{{ $item->price * $item->qty }}</p>
                            </td>
                        </tr>
                    @endforeach


                    <tr class="tabletitle">

                        <td colspan="2">
                            <h2>Sub Total</h2>
                        </td>
                        <td class="payment">
                            <h2>{{ $sale->total }}</h2>
                        </td>
                    </tr>

                    <tr class="tabletitle">

                        <td colspan="2">
                            <h2>Discount</h2>
                        </td>
                        <td class="payment">
                            <h2>{{ $sale->discount }}</h2>
                        </td>
                    </tr>

                    <tr class="tabletitle">

                        <td colspan="2">
                            <h2>Payable</h2>
                        </td>
                        <td class="payment">
                            <h2>{{ $sale->total - $sale->discount }}</h2>
                        </td>
                    </tr>


                    <tr class="tabletitle">

                        <td colspan="2">
                            <h2>Paid</h2>
                        </td>
                        <td class="payment">
                            <h2>{{ $sale->paid }}</h2>
                        </td>
                    </tr>


                    <tr class="tabletitle">

                        <td colspan="2">
                            <h2>Due</h2>
                        </td>
                        <td class="payment">
                            <h2>{{ $sale->total - ($sale->discount + $sale->paid) }}</h2>
                        </td>
                    </tr>

                </table>
            </div>
            <!--End Table-->

            <div id="legalcopy">
                <p class="legal"><strong>Thank you for your purchase!</strong> Location: {!! $company->address !!}
                </p>
            </div>

        </div>
        <!--End InvoiceBot-->
    </div>
    <script>
        function allPrint() {
            window.print();
        };

        window.addEventListener('DOMContentLoaded', (event) => {
            window.print();
        });
    </script>
</body>

</html>
