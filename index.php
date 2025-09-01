<!DOCTYPE html>
<html lang="en">

<link href="css/style.css" rel="stylesheet">
<link href="css/montserrat.css" rel='stylesheet'>

<link rel="manifest" href="/medmate/manifest.json">
<title>MedMate</title>

<body>
  <div class="container">
    <div class="main">
      <div class="title">MedSpin</div>
      <div class="logo"><img src="img/logo.png" alt=""></div>
      <div class="description">A smart medicine container that rotates to dispense pills on schedule.</div>
    </div>
    <div class="start">
      <button onclick="gotoDashboard();">START</button>
    </div>
  </div>

  <?php include("service.php"); ?>

</body>

<script>
  function gotoDashboard() {
    window.location.replace("dashboard.php");
  }
</script>

</html>