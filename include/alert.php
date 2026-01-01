<?php
if (isset($_COOKIE['alert_data'])) {
    $alert = json_decode($_COOKIE['alert_data'], true);
    $color = $alert['color'];
    $msg = $alert['msg'];

    echo "<div class='alert alert-$color alert-dismissible fade show mt-3' role='alert'>
            $msg
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
          </div>";
}
?>