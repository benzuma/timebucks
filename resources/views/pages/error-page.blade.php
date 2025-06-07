<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> {{ $data['message'] }} </title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body class=" w-full items-center  inline-flex flex-col min-h-screen justify-center">
    <div style="  font-size: 100px; " class=" text-[#7d71f7]  tracking-wider font-bold">{{ $data['code'] }}</div>
    <div class=" uppercase  font-bold text-lg">{{ $data['message'] }}</div>
</body>

</html>
