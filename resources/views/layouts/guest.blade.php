<!DOCTYPE html>
<html>
<head>
    <title>Auth | Placement System</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Inter, sans-serif;
        }

        body{
            background:#f5f5f5;
            color:#111;
        }

        .auth-wrapper{
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
            padding:20px;
        }

        .card{
            background:white;
            border-radius:18px;
            padding:25px;
            width:100%;
            max-width:420px;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);
        }

        input{
            width:100%;
            padding:12px;
            border:1px solid #ddd;
            border-radius:10px;
            margin-top:6px;
            margin-bottom:14px;
        }

        label{
            font-size:14px;
            font-weight:600;
        }

        .btn{
            width:100%;
            padding:12px;
            border:none;
            border-radius:10px;
            background:black;
            color:white;
            font-weight:600;
            cursor:pointer;
        }

        .btn:hover{
            opacity:0.9;
        }

        .link{
            text-align:center;
            margin-top:15px;
            font-size:13px;
            color:gray;
        }

        .title{
            text-align:center;
            margin-bottom:20px;
        }

        .title h2{
            font-size:22px;
            font-weight:700;
        }

        .title p{
            font-size:14px;
            color:gray;
        }

        @media(max-width:500px){
            .card{
                padding:20px;
            }
        }
    </style>
</head>

<body>

<div class="auth-wrapper">
    {{ $slot }}
</div>

</body>
</html>