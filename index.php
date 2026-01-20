<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Global Weather Forecast</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;600&display=swap');
  body, html { margin:0; height:100%; font-family:'Montserrat',sans-serif; overflow:hidden;}
  .bg-video { position:fixed; width:100%; height:100%; object-fit:cover; z-index:-1; animation:zoom 30s infinite alternate;}
  @keyframes zoom { from {transform:scale(1);} to {transform:scale(1.1);} }
  .weather-box {
    position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);
    background:rgba(255,255,255,0.2); backdrop-filter:blur(10px);
    padding:30px; border-radius:15px; text-align:center; color:#fff;
    box-shadow:0 10px 30px rgba(0,0,0,0.4); max-width:350px; width:90%;
  }
  .weather-box h2 { font-weight:600; margin-bottom:15px;}
  .weather-box input { width:80%; padding:10px; border:none; border-radius:5px; font-size:1rem;}
  .weather-box button {
    margin-top:15px; padding:10px 20px; border:none;
    background:#4facfe; color:#fff; font-weight:600; cursor:pointer;
    border-radius:5px; transition:.3s;
  }
  .weather-box button:hover { background:#00f2fe; }
  .weather-box p { margin:10px 0; font-size:1rem;}
</style>
</head>
<body>
  <video class="bg-video" autoplay muted loop>
    <source src="https://www.w3schools.com/howto/rain.mp4" type="video/mp4"/>
  </video>

  <div class="weather-box">
    <h2>🌦 Global Weather Checker</h2>
    <form method="POST"><input name="city" placeholder="Enter city (e.g. Bithwana)" required><br>
    <button type="submit">Get Weather</button></form>

    <?php
    if ($_SERVER['REQUEST_METHOD']=='POST') {
      $city = urlencode($_POST['city']);
      $geo = json_decode(file_get_contents("https://geocoding-api.open-meteo.com/v1/search?name={$city}&count=1"), true);
      if (!empty($geo['results'][0])) {
        $lat = $geo['results'][0]['latitude'];
        $lon = $geo['results'][0]['longitude'];
        $weather = json_decode(file_get_contents("https://api.open-meteo.com/v1/forecast?latitude={$lat}&longitude={$lon}&current_weather=true"), true);
        $cw = $weather['current_weather'];
        echo "<h3>{$geo['results'][0]['name']}, {$geo['results'][0]['country']}</h3>";
        echo "<p>🌡 Temp: {$cw['temperature']}°C</p>";
        echo "<p>💧 Wind: {$cw['windspeed']} km/h</p>";
        echo "<p>🕒 Time: {$cw['time']}</p>";
      } else {
        echo "<p style='color:#ff6b6b;margin-top:15px;'>City not found.</p>";
      }
    }
    ?>
  </div>
</body>
</html>
