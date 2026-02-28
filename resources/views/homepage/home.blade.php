<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="margin:0; height:100vh; display:flex; justify-content:center; align-items:center; background:url('assets/unduhan.gif') center/cover no-repeat; font-family:'Press Start 2P', cursive;">

    <div style="
    background: hsla(0, 100%, 100%, 0.35);
    padding: 30px 70px;
    border-radius: 25px;
    text-align: center;
    width: 600px;
    height: 350px;">
        <div style="display:flex; justify-content:center; gap:-50px; transform: translateY(-50px);; top: -20px;">
            <a href="{{ route('employee.create') }}" style="
                background: url('{{ asset('assets/btn_new.png') }}') no-repeat center/contain;
                width: 500px;
                height: 250px;
                display:flex;
                align-items:center;
                justify-content:center;
                color:white;
                text-decoration:none;
                font-size:14px;
                margin-top: 200px;
            ">
            </a>
            <a href="{{ route('employee.index') }}" style="
                background: url('{{ asset('assets/btn_list.png') }}') no-repeat center/contain;
                width: 500px;
                height: 250px;
                display:flex;
                align-items:center;
                justify-content:center;
                color:white;
                text-decoration:none;
                font-size:14px;
                margin-top:200px;
            ">
            </a>
        </div>
    </div>
</body>