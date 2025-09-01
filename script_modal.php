<!-- Modal Script Start -->
<script>
  function openChangeEmailModal() {
    const modal = document.getElementById('ChangeEmailModal');
    const input = document.getElementById('userEmail');

    // Optional: clear while loading
    input.value = '';

    $.getJSON('get_email.php')
      .done(function(response) {
        input.value = response.email || '';
        modal.style.display = 'flex';
      })
      .fail(function(xhr, status, error) {
        console.error('Error:', error);
        alert('An error occurred while fetching user data');
      });
  }

  function closeChangeEmailModal() {
    const ChangeEmailModal = document.getElementById('ChangeEmailModal');
    ChangeEmailModal.style.display = 'none';
  }

  function confirmChangeEmailModal() {
    const newEmail = document.getElementById('userEmail').value.trim();
    console.log("New Email to set:", newEmail);

    $.ajax({
      type: "POST",
      url: "update_email.php",
      data: {
        email: newEmail
      },
      dataType: 'json',
      success: function(response) {
        console.log("Response from server:", response);
        if (response.success) {
          closeChangeEmailModal();
          $("#promptSuccessSM").text("Email updated successfully!");
          openSuccessModal();
        } else {
          closeChangeEmailModal();
          $("#promptErrorSM").text("Failed to update email");
          openErrorModal();
        }
      }
    })
  }

  // MEDICINE
  function openMedicineModal() {
    $("#MedicineFORM")[0].reset();
    const MedicineModal = document.getElementById('MedicineModal');
    MedicineModal.style.display = 'flex';
  }

  function closeMedicineModal() {
    const MedicineModal = document.getElementById('MedicineModal');
    MedicineModal.style.display = 'none';
  }

  function confirmMedicineModal() {
    var form = $('#MedicineFORM')[0];
    var data = new FormData(form);
    console.log("Sending form data:", [...data.entries()]);

    $.ajax({
      type: "POST",
      enctype: 'multipart/form-data',
      url: "add_new_medicine.php",
      data: data,
      processData: false,
      contentType: false,
      cache: false,
      success: function(data) {
        try {
          // If the data is already a JSON object, you don't need to parse it.
          // But if it's a string, you can parse it using JSON.parse()
          var responseData = typeof data === 'string' ? JSON.parse(data) : data;

          // Access the parsed data
          if (responseData.status === 'success') {
            console.log(responseData.message); // Outputs: Device added and tables created successfully
            closeMedicineModal();
            $("#promptSuccessSM").text("Medicine Added.");
            initDisplay();
            openSuccessModal();
            // Call a function to refresh the dropdown with updated sensor IDs
          } else {
            console.log("Error:", responseData.message);
            closeMedicineModal();
            $("#promptErrorSM").text("Failed to Add Medicine");
            openErrorModal();
          }
        } catch (e) {
          console.error("Parsing error:", e);
          closeMedicineModal();
          $("#promptErrorSM").text("Failed to Add Medicine");
          openErrorModal();
        }
      },
      error: function(xhr, status, error) {
        console.error(xhr.responseText);
        closeMedicineModal();
        $("#promptErrorSM").text("Failed to Add Medicine");
        openErrorModal();
      }
    })
  }


  // EDIT
  function openEditMedicineModal(medID) {
    $("#MedicineFORM")[0].reset();
    $.ajax({
      url: 'get_medicine_data.php', // Path to your PHP script
      type: 'GET',
      data: {
        id: medID
      }, // Send the user ID
      dataType: 'json',
      success: function(response) {
        console.log(response);
        document.getElementById("edit_medicine_id").value = response.id || ""; // Populate name
        document.getElementById("edit_medicine_name").value = response.name || ""; // Populate name
        document.getElementById("edit_dosage").value = response.dosage || ""; // Populate age
        document.getElementById("edit_intake_time").value = response.formatted_time || ""; // Populate gender
        document.getElementById("existing_image_path").value = response.image || "";
        document.getElementById("medicine_image_preview").src = response.image || "";
      },
      error: function(xhr, status, error) {
        console.error("Error:", error);
        alert('An error occurred while fetching user data');
      }
    });
    const EditMedicineModal = document.getElementById('EditMedicineModal');
    EditMedicineModal.style.display = 'flex';
  }

  function closeEditMedicineModal() {
    const EditMedicineModal = document.getElementById('EditMedicineModal');
    EditMedicineModal.style.display = 'none';
  }

  function confirmEditMedicineModal() {
    var form = $('#EditMedicineFORM')[0];
    var data = new FormData(form);
    console.log("Sending form data:", [...data.entries()]);

    $.ajax({
      type: "POST",
      enctype: 'multipart/form-data',
      url: "update_medicine_data.php",
      data: data,
      processData: false,
      contentType: false,
      cache: false,
      success: function(data) {
        try {
          // If the data is already a JSON object, you don't need to parse it.
          // But if it's a string, you can parse it using JSON.parse()
          var responseData = typeof data === 'string' ? JSON.parse(data) : data;

          // Access the parsed data
          if (responseData.status === 'success') {
            console.log(responseData.message); // Outputs: Device added and tables created successfully
            closeEditMedicineModal();
            $("#promptSuccessSM").text("Medicine Updated.");
            initDisplay();
            openSuccessModal();
            // Call a function to refresh the dropdown with updated sensor IDs
          } else {
            console.log("Error:", responseData.message);
            closeEditMedicineModal();
            $("#promptErrorSM").text("Failed to Update Medicine");
            openErrorModal();
          }
        } catch (e) {
          console.error("Parsing error:", e);
          closeEditMedicineModal();
          $("#promptErrorSM").text("Failed to Update Medicine");
          openErrorModal();
        }
      },
      error: function(xhr, status, error) {
        console.error(xhr.responseText);
        closeEditMedicineModal();
        $("#promptErrorSM").text("Failed to Update Medicine");
        openErrorModal();
      }
    })
  }



  // EDIT
  function openDeleteMedicineModal(medID) {
    $("#MedicineFORM")[0].reset();
    $.ajax({
      url: 'get_medicine_data.php', // Path to your PHP script
      type: 'GET',
      data: {
        id: medID
      }, // Send the user ID
      dataType: 'json',
      success: function(response) {
        console.log(response);
        document.getElementById("delete_medicine_id").value = response.id || ""; // Populate name
        document.getElementById("delete_medicine_name").value = response.name || ""; // Populate name
        document.getElementById("delete_dosage").value = response.dosage || ""; // Populate age
        document.getElementById("delete_intake_time").value = response.formatted_time || ""; // Populate gender
        document.getElementById("existing_image_path_del").value = response.image || "";
        document.getElementById("medicine_image_preview_del").src = response.image || "";
      },
      error: function(xhr, status, error) {
        console.error("Error:", error);
        alert('An error occurred while fetching user data');
      }
    });
    const DeleteMedicineModal = document.getElementById('DeleteMedicineModal');
    DeleteMedicineModal.style.display = 'flex';
  }

  function closeDeleteMedicineModal() {
    const DeleteMedicineModal = document.getElementById('DeleteMedicineModal');
    DeleteMedicineModal.style.display = 'none';
  }

  function confirmDeleteMedicineModal() {
    var form = $('#DeleteMeMedicineFORM')[0];
    var data = new FormData(form);
    console.log("Sending form data:", [...data.entries()]);

    $.ajax({
      type: "POST",
      enctype: 'multipart/form-data',
      url: "delete_medicine_data.php",
      data: data,
      processData: false,
      contentType: false,
      cache: false,
      success: function(data) {
        try {
          // If the data is already a JSON object, you don't need to parse it.
          // But if it's a string, you can parse it using JSON.parse()
          var responseData = typeof data === 'string' ? JSON.parse(data) : data;

          // Access the parsed data
          if (responseData.status === 'success') {
            console.log(responseData.message); // Outputs: Device added and tables created successfully
            closeDeleteMedicineModal();
            $("#promptSuccessSM").text("Medicine Deleted.");
            initDisplay();
            openSuccessModal();
            // Call a function to refresh the dropdown with updated sensor IDs
          } else {
            console.log("Error:", responseData.message);
            closeDeleteMedicineModal();
            $("#promptErrorSM").text("Failed to Delete Medicine");
            openErrorModal();
          }
        } catch (e) {
          console.error("Parsing error:", e);
          closeDeleteMedicineModal();
          $("#promptErrorSM").text("Failed to Delete Medicine");
          openErrorModal();
        }
      },
      error: function(xhr, status, error) {
        console.error(xhr.responseText);
        closeDeleteMedicineModal();
        $("#promptErrorSM").text("Failed to Delete Medicine");
        openErrorModal();
      }
    })
  }

  // History Intake Logs
  function closeHistoryModal() {
    const HistoryModal = document.getElementById('HistoryModal');
    HistoryModal.style.display = 'none';
  }

  let historyData = [];
  const rowsPerPage = 10;
  let currentPage = 1;

  function openHistoryModal() {
    fetchPillHistory();
    const HistoryModal = document.getElementById("HistoryModal");
    HistoryModal.style.display = "flex";
  }

  function fetchPillHistory() {
    $.ajax({
      url: "get_pill_history.php",
      type: "GET",
      dataType: "json",
      success: function(response) {
        if (response.error) {
          console.error("Error fetching data:", response.error);
          return;
        }
        historyData = response;
        renderTable();
      },
      error: function(xhr, status, error) {
        console.error("AJAX Error:", status, error);
      },
    });
  }

  function renderTable() {
    const tbody = document.getElementById("historyTableBody");
    tbody.innerHTML = "";

    let start = (currentPage - 1) * rowsPerPage;
    let end = start + rowsPerPage;
    let paginatedData = historyData.slice(start, end);

    paginatedData.forEach((entry) => {
      let row = `<tr>
        <td>${entry.name}</td>
        <td>${entry.intake_time}</td>
        <td>${entry.dosage}</td>
        <td>${entry.time_taken}</td>
      </tr>`;
      tbody.innerHTML += row;
    });

    updatePaginationControls();
  }

  function updatePaginationControls() {
    document.getElementById("pageIndicator").textContent = `Page ${currentPage}`;
    document.getElementById("prevPage").disabled = currentPage === 1;
    document.getElementById("nextPage").disabled = currentPage * rowsPerPage >= historyData.length;
  }

  document.getElementById("prevPage").addEventListener("click", function() {
    if (currentPage > 1) {
      currentPage--;
      renderTable();
    }
  });

  document.getElementById("nextPage").addEventListener("click", function() {
    if (currentPage * rowsPerPage < historyData.length) {
      currentPage++;
      renderTable();
    }
  });

  // MODAL PROMPT
  function openSuccessModal() {
    const successModal = document.getElementById('successModal');
    successModal.style.display = 'flex';
  }

  function closeSuccessModal() {
    const successModal = document.getElementById('successModal');
    successModal.style.display = 'none';
  }

  function openErrorModal() {
    const errorModal = document.getElementById('errorModal');
    errorModal.style.display = 'flex';
  }

  function closeErrorModal() {
    const errorModal = document.getElementById('errorModal');
    errorModal.style.display = 'none';
  }
</script>
<!-- Modal Script End -->