<?php
function sendThankYouMail($formData) {
    if (empty($formData['email'])) {
        return false; // user email is required
    }

    $userEmail = $formData['email'];
    $userName  = isset($formData['name']) ? $formData['name'] : 'User';

    // Subject
    $subjectUser = "Thank You for Contacting Us!";

    // Build HTML message
    $messageUser = "
    <html>
    <head>
        <title>Thank You</title>
        <style>
            body { font-family: Arial, sans-serif; color: #333; }
            .container { padding: 20px; background: #f9f9f9; border-radius: 8px; }
            h2 { color: #444; }
            p { line-height: 1.6; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th, td { padding: 6px 10px; border: 1px solid #ddd; text-align: left; }
            th { background: #f1f1f1; }
            .footer { font-size: 13px; color: #777; margin-top: 20px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <h2>Hello " . htmlspecialchars($userName) . ",</h2>
            <p>Thank you for reaching out to us. We have received your message and will get back to you soon.</p>
            <p>Here’s a summary of your submission:</p>
            <table>";

    // Show submitted data
    foreach ($formData as $key => $value) {
        $messageUser .= "
                <tr>
                    <th>" . htmlspecialchars(ucwords(str_replace('_', ' ', $key))) . "</th>
                    <td>" . htmlspecialchars($value) . "</td>
                </tr>";
    }

    $messageUser .= "
            </table>
            <p class='footer'>Best regards,<br>Team " . htmlspecialchars($_SERVER['SERVER_NAME']) . "</p>
        </div>
    </body>
    </html>";

    // Headers
    $headersUser  = "MIME-Version: 1.0\r\n";
    $headersUser .= "Content-type: text/html; charset=UTF-8\r\n";
    $headersUser .= "From: Support <no-reply@" . $_SERVER['SERVER_NAME'] . ">\r\n";

    // Send email
    return mail($userEmail, $subjectUser, $messageUser, $headersUser);
}
?>
