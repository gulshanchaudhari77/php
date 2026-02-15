<?php
$weather = null;
$error = null;

if (isset($_GET['city'])) {
    $city = $_GET['city'];
    $apiKey = "7099799265ebc20f77bb37e5ed46c7d1"; 
    $url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";

    $response = @file_get_contents($url);

    if ($response) {
        $data = json_decode($response, true);

        if ($data['cod'] == 200) {
            $weat  her = $data;
        } else {
              
            $error = "City not found!";
        }
    } else {
        $error = "API not responding!";
    }
}
?> 

<!DOCTYPE html>
<html>
<head>
    <title>Simple PHP Weather App</title>
    <style>
        body {
            font-family: Arial;
            background: #e3f2fd;
        }
        .box {
            width: 350px;
            margin: 80px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        input {
            padding: 8px;
            width: 80%;
        }
        button {
            padding: 8px 15px;
            margin-top: 10px;
            background: #2196f3;
            color: white;
            border: none;
            cursor: pointer;
        }
        .temp {
            font-size: 35px;
            margin: 10px 0;
        }
    </style>
</head>
<body>

<div class="box">
    <h2> Weather App</h2>

    <form method="GET">
        <input type="text" name="city" placeholder="Enter city name" required>
        <br>
        <button type="submit">Check Weather</button>
    </form>

    <?php if ($weather): ?>
        <h3><?php echo $weather['name']; ?></h3>
        <div class="temp"><?php echo $weather['main']['temp']; ?> °C</div>
        <p><?php echo $weather['weather'][0]['description']; ?></p>
        <p>Humidity: <?php echo $weather['main']['humidity']; ?>%</p>
        <p>Wind: <?php echo $weather['wind']['speed']; ?> m/s</p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>
</div>

</body>
</html>
