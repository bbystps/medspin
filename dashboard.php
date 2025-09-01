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
  <link rel="stylesheet" href="toastr/toastr.css">
</head>


<script src="mqtt/mqttws31.js"></script>
<?php include("mqtt/mqtt.php"); ?>

<body onload="client.connect(options);">
  <div class="container">
    <header class="header">
      <img src="img/logo.png" alt="Left Logo" class="logo" onclick="openSuccessModal()" />
      <h1 class="title">MedSpin</h1>
      <img src="img/sti.png" alt="Right Logo" class="logo" />
    </header>


    <div class="card-list">
      <!-- <div class="instruction">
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
      </div> -->

    </div>

    <footer class="footer">
      <button class="footer-button">
        <i class="settings" onclick="openChangeEmailModal()"></i><br>Settings
      </button>
      <button class="footer-button">
        <i class="add" onclick="openMedicineModal()"></i><br>Add Medicine
      </button>
      <button class="footer-button">
        <i class="history" onclick="openHistoryModal()"></i><br>History
      </button>
    </footer>


  </div>
  <?php include("modal.php"); ?>

  <script src="js/jquery.min.js"></script>
  <script src="toastr/toastr.min.js"></script>
</body>

<?php include("script_modal.php"); ?>
<script>
  $(document).ready(function() {
    initDisplay();
  });

  function initDisplay() {
    $.ajax({
      url: 'fetch_medicines.php',
      method: 'GET',
      dataType: 'json',
      success: function(data) {

        $('.card-list').empty();

        if (!data || data.length === 0) {
          $('.card-list').html('<p>No medicines scheduled.</p>');
          return;
        }

        let first = true;
        data.forEach((med, index) => {
          const card = `
            <div class="card" data-id="${med.id}">
              <img src="${med.image}" alt="Medicine" class="card-img" />
              <div class="card-description">
                <div id="card-id" hidden>${med.id}</div> 
                <div class="card-title">${med.name}</div>
                <div class="card-dosage">Dosage: ${med.dosage}</div>
                <div class="card-intake-time">Intake Time: ${med.formatted_time}</div>
              </div>
              <div class="card-options">
                <button class="card-button color-edit" onclick="openEditMedicineModal(${med.id});">Edit</button>
                <button class="card-button color-remove" onclick="openDeleteMedicineModal(${med.id});">Remove</button>
              </div>
            </div>
          `;

          if (first) {
            $('.card-list').append(`<div class="instruction">Next Medicine Intake:</div>${card}<hr><div class="instruction">Pending Medicine Intake:</div>`);
            first = false;
          } else {
            $('.card-list').append(card);
          }
        });
      },
      error: function(xhr, status, error) {
        console.error('AJAX Error:', status, error);
        $('.card-list').html('<p>Failed to load medicines. Please try again later.</p>');
      }
    });
  }
</script>

<script>
  function editMedicine(medID) {
    console.log(medID);
  }
</script>

</html>