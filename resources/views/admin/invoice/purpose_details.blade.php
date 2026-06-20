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

    <title> Client PDF </title>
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
        }


        .address {
            line-height: 0.4;
            text-align: center;
        }

        .logo {
            font-size: 32px;
            font-weight: bolder;
        }

        .p-h {
            text-align: center;
            text-transform: uppercase;
            font-weight: bold;
            font-size: 16px;
        }


        th {
            border: 1px solid #000;
            padding: 2px;
        }
    </style>

    @php
        $general_settings = App\Models\GeneralSetting::latest()->first();
    @endphp
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="address">
                <p class="logo" style="margin-bottom: 5px;">
                    <img width="100px" height="100px" src="{{ asset('storage/' . $general_settings->logo) }} " />
                </p>
                <p class="logo" style="margin-bottom: 25px;"> {{$general_settings->title}} </p>
                <p class="address_line">
                    {!! $general_settings->contact_address !!}
                </p>
                <h3>{{$purpose->title}}</h3>
                <h3>Total: {{ $amount }} TK</h3>

                <h4 class="address_line">
                    Date: {{ \Carbon\Carbon::now()->format('d M Y') }}
                </h4>


            </div>

            <div class="col-lg-12">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Comment</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($purpose_details as $k => $item)
                            <tr>
                                <td>{{ $k + 1 }}</td>
                                <td>{{ $item->created_at }}</td>
                                <td>{{ $item->comments }}</td>
                                <td>{{ $item->amount }}</td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>

</html>
