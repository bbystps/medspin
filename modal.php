<!-- Success Modal -->
<div id="successModal" class="modal">
  <div class="modal-content modal-lg">
    <div class="modal-center">
      <i class="ep--success-filled"></i>
      <h3 id="promptSuccess">Success!</h3>
      <h4 id="promptSuccessSM"></h4>
      <button onclick="closeSuccessModal();">OK</button>
    </div>
  </div>
</div>
<!-- Error Modal -->
<div id="errorModal" class="modal">
  <div class="modal-content modal-lg">
    <div class="modal-center">
      <i class="material-symbols--error"></i>
      <h3 id="promptError">Failed!</h3>
      <h4 id="promptErrorSM"></h4>
      <button onclick="closeErrorModal()">OK</button>
    </div>
  </div>
</div>


<!-- Change Email Modal -->
<div id="ChangeEmailModal" class="modal">
  <div class="modal-content modal-md">
    <div id="modalPillTypetoChange" hidden></div>
    <div class="modal-header">Change Email <span id="modalPillNametoChange"></span>?</div>
    <div class="modal-body">
      <div class="user-input-row">
        <div class="user-row">
          <label for="userEmail">New Email Adress</label>
          <input type="text" id="userEmail" name="userEmail"></input>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn-color-white" onclick="closeChangeEmailModal();">Cancel</button>
      <button class="btn-color-blue" onclick="confirmChangeEmailModal();">Confirm</button>
    </div>
  </div>
</div>


<!-- Medicine Modal -->
<div id="MedicineModal" class="modal">
  <div class="modal-content modal-lg">
    <div class="modal-header">Medicine Details</div>
    <div class="modal-body">
      <form id="MedicineFORM" enctype="multipart/form-data">

        <div class="user-input">
          <label for="medicine_name">Medicine Name</label>
          <input id="medicine_name" name="medicine_name" value="">
        </div>
        <div class="user-input mt-10">
          <label for="dosage">Dosage</label>
          <input id="dosage" name="dosage" value="">
        </div>
        <div class="user-input mt-10">
          <label for="intake_time">Intake Time</label>
          <input type="time" id="intake_time" name="intake_time" value="">
        </div>

        <div class="user-input mt-10">
          <label for="medicine_image">Medicine Image</label>
          <input type="file" id="medicine_image" name="medicine_image" accept="image/*">
        </div>
      </form>
    </div>

    <div class="modal-footer">
      <button class="btn-color-white" onclick="closeMedicineModal();">Cancel</button>
      <button id="confirmBtn" class="btn-color-green" onclick="confirmMedicineModal()">Confirm</button>
    </div>
  </div>
</div>

<!-- Medicine Modal -->
<div id="EditMedicineModal" class="modal">
  <div class="modal-content modal-lg">
    <div class="modal-header">Medicine Details</div>
    <div class="modal-body">
      <form id="EditMedicineFORM" enctype="multipart/form-data">
        <input id="edit_medicine_id" name="edit_medicine_id" value="" hidden>
        <div class="user-input">
          <label for="edit_medicine_name">Medicine Name</label>
          <input id="edit_medicine_name" name="edit_medicine_name" value="">
        </div>
        <div class="user-input mt-10">
          <label for="edit_dosage">Dosage</label>
          <input id="edit_dosage" name="edit_dosage" value="">
        </div>
        <div class="user-input mt-10">
          <label for="edit_intake_time">Intake Time</label>
          <input type="time" id="edit_intake_time" name="edit_intake_time" value="">
        </div>
        <div class="user-input mt-10">
          <label for="edit_medicine_image">Medicine Image</label>
          <input type="hidden" id="existing_image_path" name="existing_image_path" value="">
          <input type="file" id="edit_medicine_image" name="edit_medicine_image" accept="image/*">
          <img id="medicine_image_preview" src="" alt="Current Image" style="margin-top:10px; max-height: 120px;">
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn-color-white" onclick="closeEditMedicineModal();">Cancel</button>
      <button id="confirmBtn" class="btn-color-green" onclick="confirmEditMedicineModal()">Confirm</button>
    </div>
  </div>
</div>

<!-- Delete Medicine Modal -->
<div id="DeleteMedicineModal" class="modal">
  <div class="modal-content modal-lg">
    <div class="modal-header">Remove this medicine?</div>
    <div class="modal-body">
      <form id="DeleteMeMedicineFORM" enctype="multipart/form-data">
        <input id="delete_medicine_id" name="delete_medicine_id" value="" hidden>
        <div class="user-input">
          <label for="delete_medicine_name">Medicine Name</label>
          <input id="delete_medicine_name" name="delete_medicine_name" value="">
        </div>
        <div class="user-input mt-10">
          <label for="delete_dosage">Dosage</label>
          <input id="delete_dosage" name="delete_dosage" value="">
        </div>
        <div class="user-input mt-10">
          <label for="delete_intake_time">Intake Time</label>
          <input type="time" id="delete_intake_time" name="delete_intake_time" value="">
        </div>

        <div class="user-input mt-10">
          <label for="delete_medicine_image">Medicine Image</label>
          <input type="hidden" id="existing_image_path_del" name="existing_image_path_del" value="">
          <input type="file" id="delete_medicine_image" name="delete_medicine_image" accept="image/*">
          <img id="medicine_image_preview_del" src="" alt="Current Image" style="margin-top:10px; max-height: 120px;">
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn-color-white" onclick="closeDeleteMedicineModal();">Cancel</button>
      <button id="confirmBtn" class="btn-color-green" onclick="confirmDeleteMedicineModal()">Confirm</button>
    </div>
  </div>
</div>

<!-- History of Medicine Modal -->
<div id="HistoryModal" class="modal">
  <div class="modal-content modal-lg">
    <div class="modal-header">History of Medicine</div>
    <div class="modal-body">
      <table class="styled-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Intake Time</th>
            <th>Dosage</th>
            <th>Date Taken</th>
          </tr>
        </thead>
        <tbody id="historyTableBody">
          <!-- Data will be inserted here -->
        </tbody>
      </table>
      <div class="d-flex justify-content-between">
        <button id="prevPage" class="btn btn-secondary" disabled>Previous</button>
        <span id="pageIndicator">Page 1</span>
        <button id="nextPage" class="btn btn-secondary">Next</button>
      </div>
    </div>

    <div class="modal-footer">
      <button class="btn-color-white" onclick="closeHistoryModal();">Close</button>
    </div>
  </div>
</div>