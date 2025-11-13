<?php
$title = 'Insert New Record';
include 'includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-lg-8 col-xl-6">

    <!-- CARD: INSERT FORM -->
    <div class="card shadow-lg mb-4">
      <div class="card-body">
        <h2 class="mb-4">Insert New Record</h2>

        <form action="receive.php" method="POST">
          <!-- Email -->
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input required type="email" name="email" class="form-control">
          </div>

          <!-- Address -->
          <div class="mb-3">
            <label class="form-label">Address</label>
            <input required type="text" name="address" class="form-control">
          </div>

          <div class="row">
            <!-- City -->
            <div class="col-md-4 mb-3">
              <label class="form-label">City</label>
              <input required type="text" name="city" class="form-control">
            </div>

            <!-- Province -->
            <div class="col-md-4 mb-3">
              <label class="form-label">Province</label>
              <select required name="province" class="form-select">
                <option value="">Choose...</option>
                <option>Ontario</option>
                <option>Quebec</option>
                <option>Alberta</option>
                <option>British Columbia</option>
                <option>Manitoba</option>
              </select>
            </div>

            <!-- Area / Postal Code -->
            <div class="col-md-4 mb-3">
              <label class="form-label">Area Code</label>
              <input required type="text" name="postalcode" class="form-control">
            </div>
          </div>

          <button type="submit" class="btn btn-primary mt-2">Submit</button>
        </form>
      </div>
    </div>

    <!-- BIG BLUE VIEW RECORDS BUTTON -->
    <div class="mb-2">
      <a href="view.php"
         class="btn w-100"
         style="background-color:#00cfff; color:white; font-weight:500;">
        View Records
      </a>
    </div>

    <!-- LAB 8: PRIMARY KEY + DELETE BUTTON -->
    <form action="delete.php" method="POST" class="row g-0">
      <!-- Light-green primary key box -->
      <div class="col-md-3">
        <input type="number"
               name="client_id"
               min="1"
               required
               class="form-control border-0 rounded-0 rounded-start"
               placeholder="Primary Key"
               style="background-color:#c6f7b0; height:48px;">
      </div>

      <!-- Red delete button -->
      <div class="col-md-9">
        <button type="submit"
                class="btn w-100 text-white border-0 rounded-0 rounded-end"
                style="background-color:#d9534f; height:48px;">
          To delete a record, click this button
        </button>
      </div>
    </form>

  </div>
</div>

<?php include 'includes/footer.php'; ?>
