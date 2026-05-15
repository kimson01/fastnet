<!DOCTYPE html>
<html>
<head>

    <title>

        Print Voucher

    </title>

    <style>

        body{
            font-family: Arial;
            background:#f5f5f5;
            padding:40px;
        }

        .voucher{

            width:350px;

            background:white;

            border-radius:10px;

            padding:30px;

            margin:auto;

            text-align:center;

            border:2px dashed #333;
        }

        .title{

            font-size:28px;

            font-weight:bold;

            margin-bottom:10px;
        }

        .code{

            font-size:32px;

            font-weight:bold;

            letter-spacing:3px;

            margin:25px 0;

            color:#198754;
        }

        .info{

            margin:10px 0;

            font-size:16px;
        }

        .footer{

            margin-top:25px;

            font-size:14px;

            color:#777;
        }

        button{

            margin-top:20px;

            padding:12px 25px;

            border:none;

            background:#198754;

            color:white;

            border-radius:5px;

            cursor:pointer;
        }

        @media print {

            button{
                display:none;
            }

            body{
                background:white;
            }
        }

    </style>

</head>

<body>

<div class="voucher">

    <div class="title">

        FastNet ISP

    </div>

    <p>

        Internet Access Voucher

    </p>

    <div class="code">

        {{ $voucher->code }}

    </div>

    <div class="info">

        <strong>Package:</strong>

        {{ $voucher->package->name }}

    </div>

    <div class="info">

        <strong>Duration:</strong>

        {{ $voucher->package->duration_hours }}
        Hours

    </div>

    <div class="info">

        <strong>Status:</strong>

        {{ ucfirst($voucher->status) }}

    </div>

    <div class="info">

        <strong>Expires:</strong>

        {{ $voucher->expires_at }}

    </div>

    <div class="footer">

        Powered by FastNet ISP

    </div>

    <button onclick="window.print()">

        Print Voucher

    </button>

</div>

</body>
</html>