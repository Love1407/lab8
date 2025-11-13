<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$title = 'Client Records';
include 'includes/header.php';
include 'db/conn.php';
?>

<div class="row justify-content-center mt-5">
  <div class="col-lg-10">
    <div class="card shadow-lg">
      <div class="card-header bg-dark text-white">
        <h2 class="m-0">Client Records</h2>
      </div>
      <div class="card-body">

        <?php
        $sql = "SELECT * FROM client_info ORDER BY client_id DESC";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
          echo "<div class='table-responsive'>";
          echo "<table class='table table-striped table-bordered text-center mb-4'>";
          echo "<thead class='table-dark'>
                  <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>Province</th>
                    <th>Postal Code</th>
                  </tr>
                </thead>
                <tbody>";

          while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$row['client_id']}</td>";
            echo "<td>{$row['email']}</td>";
            echo "<td>{$row['address']}</td>";
            echo "<td>{$row['city']}</td>";
            echo "<td>{$row['province']}</td>";
            echo "<td>{$row['postalcode']}</td>";
            echo "</tr>";
          }

          echo "</tbody></table></div>";
        } else {
          echo "<p class='text-center text-danger fs-4 mb-0'>No records found.</p>";
        }

        mysqli_close($conn);
        ?>

        <a href="index.php"
           class="btn w-100 mt-3"
           style="background-color:#6c757d; color:white; font-size:1.2rem;">
          Back
        </a>

      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
