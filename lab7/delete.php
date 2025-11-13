<?php
// show errors while developing
ini_set('display_errors', 1);
error_reporting(E_ALL);

$title = 'Delete Record';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/db/conn.php';

?>

<div class="row justify-content-center mt-4">
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body">

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // get the id from the form
            $id = $_POST['client_id'] ?? '';

            // simple check
            if ($id === '' || !ctype_digit($id)) {
                echo "<div class='alert alert-danger'>Invalid ID.</div>";
            } else {
                $id = (int)$id;

                // prepared statement for safety
                $stmt = mysqli_prepare($conn,
                    "DELETE FROM client_info WHERE client_id = ?"
                );

                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "i", $id);
                    mysqli_stmt_execute($stmt);

                    $affected = mysqli_stmt_affected_rows($stmt);

                    if ($affected > 0) {
                        echo "<div class='alert alert-success'>Record with ID <strong>{$id}</strong> was deleted.</div>";
                    } else {
                        echo "<div class='alert alert-warning'>No record found with ID <strong>{$id}</strong>.</div>";
                    }

                    mysqli_stmt_close($stmt);
                } else {
                    echo "<div class='alert alert-danger'>Database error: "
                       . htmlspecialchars(mysqli_error($conn)) . "</div>";
                }
            }

        } else {
            echo "<div class='alert alert-warning'>No ID provided.</div>";
        }

        mysqli_close($conn);
        ?>

        <div class="d-grid gap-2 mt-3">
          <a href="view.php" class="btn btn-primary">Back to Records</a>
          <a href="index.php" class="btn btn-secondary">Back to Insert Form</a>
        </div>

      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
