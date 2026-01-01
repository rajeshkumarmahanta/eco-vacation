<?php
include("conn.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_id = $_POST['form_id'];
    $form_data = json_encode($_POST);

    $db->form_submissions()->insert([
        "form_id" => $form_id,
        "submission_data" => $form_data
    ]);

    echo "Form submitted successfully!";
}
?>
