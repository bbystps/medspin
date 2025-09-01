<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MedSpin</title>

  <link href="css/dashboard.css" rel="stylesheet">
  <link href="css/montserrat.css" rel='stylesheet'>
  <link href="css/icon.css" rel='stylesheet'>
  <link href="css/element.css" rel='stylesheet'>
</head>

<body>
  <div class="container">
    <header class="header">
      <img src="img/logo.png" alt="Left Logo" class="logo" />
      <h1 class="title">MedSpin</h1>
      <img src="img/sti.png" alt="Right Logo" class="logo" />
    </header>


    <div class="card-list">
      <div class="instruction">
        Next Medicine Intake:
      </div>
      <div class="card">
        <img src="img/biogesic.png" alt="Medicine" class="card-img" />
        <div class="card-description">
          <div class="card-title">Biogesic</div>
          <div class="card-dosage">Dosage: 500mg</div>
          <div class="card-intake-time">Intake Time: 08/20/25 <br> Wednesday 8:00AM</div>
        </div>
        <div class="card-options">
          <button class="card-button color-edit">Edit</button>
          <button class="card-button color-remove">Remove</button>
        </div>
      </div>
      <hr>
      <div class="instruction">
        Pending Medicine Intake:
      </div>
      <div class="card">
        <img src="img/neozep.png" alt="Medicine" class="card-img" />
        <div class="card-description">
          <div class="card-title">Neozep</div>
          <div class="card-dosage">Dosage: 500mg</div>
          <div class="card-intake-time">Intake Time: 08/20/25 <br> Wednesday 10:00AM</div>
        </div>
        <div class="card-options">
          <button class="card-button color-edit">Edit</button>
          <button class="card-button color-remove">Remove</button>
        </div>
      </div>

      <div class="card">
        <img src="img/vitamine.png" alt="Medicine" class="card-img" />
        <div class="card-description">
          <div class="card-title">Vitamin E</div>
          <div class="card-dosage">Dosage: 400mg</div>
          <div class="card-intake-time">Intake Time: 08/20/25 <br> Wednesday 11:30AM</div>
        </div>
        <div class="card-options">
          <button class="card-button color-edit">Edit</button>
          <button class="card-button color-remove">Remove</button>
        </div>
      </div>

    </div>

    <footer class="footer">
      <button class="footer-button">
        <i class="settings"></i><br>Settings
      </button>
      <button class="footer-button">
        <i class="add"></i><br>Add Medicine
      </button>
      <button class="footer-button">
        <i class="history"></i><br>History
      </button>
    </footer>


  </div>

  <script src="js/jquery.min.js"></script>
</body>

</html>