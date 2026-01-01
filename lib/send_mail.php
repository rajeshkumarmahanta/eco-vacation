<?php
function sendMail($formData, $adminEmail) {
    $subject = "New Form Submission";

    $message = "
    <html>
    <head>
        <title>New Form Submission</title>
        <style>
            body { font-family: Arial, sans-serif; color: #333; }
            .container { padding: 20px; background: #f9f9f9; border-radius: 8px; }
            h2 { color: #444; }
            table { width: 100%; border-collapse: collapse; }
            th, td { padding: 8px 12px; border: 1px solid #ddd; }
            th { background: #f1f1f1; text-align: left; }
        </style>
    </head>
    <body>
        <div class='container'>
            <h2>Form Submission Details</h2>
            <table><tbody>";

    foreach ($formData as $key => $value) {
        $message .= "
            <tr>
                <th>" . htmlspecialchars(ucwords(str_replace('_', ' ', $key))) . "</th>
                <td>" . htmlspecialchars($value) . "</td>
            </tr>";
    }

    $message .= "</tbody></table></div></body></html>";

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: Website <no-reply@" . $_SERVER['SERVER_NAME'] . ">\r\n";

    return mail($adminEmail, $subject, $message, $headers);
}
?>
