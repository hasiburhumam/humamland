<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

    <title> {{$data['project']->name}} </title>
    <style>
        body {
            margin-top: 20px;
        }

        * {
            margin: 0;
            padding: 0;
        }



        table {
            border: 1px solid #000;
            padding: 10px 10px;
        }

        td {
            border: 1px solid #ddd;
            padding: 5px 5px;
            text-align: center;
        }


        .address {
            line-height: 0.4;
            text-align: center;
        }

        .logo {
            font-size: 32px;
            font-weight: bolder;
            margin-top: 20px;
        }

        .p-h {
            text-align: center;
            text-transform: uppercase;
            font-weight: bold;
            font-size: 16px;
        }
        .table>thead{
            text-align: center;
        }


        th {
            border: 1px solid #000;
            padding: 2px;
        }


    </style>
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="address">
                <p class="logo"> {{$data['project']->name}}  </p>
            </div>

            <div class="col-lg-12">
                <span style="margin-bottom: 10px; display: block;">
                    <span>Total Sale Value: <strong>{{ $data['total_sale_value'] }}</strong> </span>
                    <span>Received Amoun: <strong>{{ $data['received_amount'] }}</strong></span>
                    <span>Due Amount: <strong>{{ $data['due_amount'] }}</strong></span>
                </span>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>SL NO</th>
                            <th>IMAGE</th>
                            <th>Share Holder </th>
                            <th>Share</th>
                            <th>Total Amount</th>
                            <th>Total Paid</th>
                            <th>Total Due</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['share_holder_lists'] as $k => $item)
                            <tr>
                                <td>{{ $k + 1 }}</td>
                                <td style="padding: 1px;">
                                    <img width="60px" height="60px" src="{{ asset('storage/' . $item->image) }} " />
                                </td>
                                <td>
                                    <p style="margin-bottom: 0px;">{{ $item->name }} </p>
                                    <p style="margin-bottom: 0px;">{{ $item->phone }} </p>
                                </td>
                                <td>
                                    <p>{{ $item->share_qty }} </p>
                                </td>
                                <td>
                                    <p>{{ $item->total_amount }} </p>
                                </td>
                                <td>
                                    <p>{{ $item->total_paid_amount }} </p>
                                </td>
                                <td>
                                    <p>{{ $item->total_amount - $item->total_paid_amount }} </p>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
