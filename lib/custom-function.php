<?php 
// print_r($db);
include("send_mail.php");
include("thankyou_mail_function.php");
function formatDate($date){
$dt = new DateTime($date);

// Format: 08 Sept 2025 10 PM
$formatted = $dt->format('d M Y h A');
return $formatted;
}
// Upload image to folder and return filename
function uploadImage($file, $uploadDir = "../uploads/images/") {
    if (!empty($file['name'])) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid("img_") . "." . strtolower($ext);

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $target = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            return $filename;
        }
    }
    return false;
}

// Update (replace) image → delete old file, upload new file
function updateImage($file, $oldFileName, $uploadDir = "../uploads/images/") {
    if (!empty($file['name'])) {
        // delete old file
        $oldPath = $uploadDir . $oldFileName;
        if ($oldFileName && file_exists($oldPath)) {
            unlink($oldPath);
        }
        // upload new file
        return uploadImage($file, $uploadDir);
    }
    return $oldFileName; // if no new file, keep old file
}
// Generate slug from string
function slugify($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]+/i', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

// Delete image by file name
function deleteImage($fileName, $uploadDir = "../uploads/images/") {
    $filePath = $uploadDir . $fileName;
    if ($fileName && file_exists($filePath)) {
        return unlink($filePath);
    }
    return false;
}
function uploadImageManager($file)
{
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $targetDir = "../uploads/images/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Get file extension
    $fileInfo = pathinfo($file['name']);
    $extension = isset($fileInfo['extension']) ? '.' . strtolower($fileInfo['extension']) : '';

    // ✅ File name is current timestamp
    $newFileName = time() . $extension;
    $targetFile = $targetDir . $newFileName;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        // ✅ Return only file name (not path)
        return $newFileName;
    }

    return false;
}

function updateImageManager($file, $oldImage = null)
{
    // If no new file uploaded, keep old image
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return $oldImage;
    }

    $targetDir = "../uploads/images/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Get file extension
    $fileInfo = pathinfo($file['name']);
    $extension = isset($fileInfo['extension']) ? '.' . strtolower($fileInfo['extension']) : '';

    // ✅ Generate new file name with current timestamp
    $newFileName = time() . $extension;
    $targetFile = $targetDir . $newFileName;

    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        // Delete old image if exists
        if ($oldImage && file_exists($targetDir . $oldImage) && $oldImage !== $newFileName) {
            unlink($targetDir . $oldImage);
        }

        // ✅ Return only new file name
        return $newFileName;
    }

    return $oldImage;
}

function getInitials($string) {
    // Trim and split into words
    $words = preg_split('/\s+/', trim($string));

    // If more than one word, return first letter of first and second word
    if (count($words) >= 2) {
        return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
    } 
    // If only one word, return first two letters
    else if (count($words) == 1 && strlen($words[0]) >= 2) {
        return strtoupper(substr($words[0], 0, 2));
    } 
    // Fallback (in case string is empty or one short letter)
    else {
        return strtoupper($string);
    }
}
function getRandomBootstrapColor() {
    // All standard Bootstrap 5 colors
    $colors = [
        'primary',
        'secondary',
        'success',
        'danger',
        'warning',
        'info',
        'light',
        'dark',
        'black',
        'white'
    ];

    // Pick one at random
    return $colors[array_rand($colors)];
}
function stringToArray($inputString) {
    // Explode the string into an array by comma
    $result = explode(",", $inputString);
    return $result;
}
function updateMultipleImages($files, $old_images_json = '[]', $uploadDir = '../uploads/images/')
{
    // Decode old images JSON
    $old_images = json_decode($old_images_json, true) ?: [];

    // Ensure upload directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $uploaded_images = [];

    // Loop through uploaded files
    foreach ($files['name'] as $key => $name) {
        if ($files['error'][$key] === UPLOAD_ERR_OK) {
            $tmp_name = $files['tmp_name'][$key];
            $ext = pathinfo($name, PATHINFO_EXTENSION);
            $new_name = uniqid('slider_') . '.' . $ext; // Unique name
            $destination = $uploadDir . $new_name;

            if (move_uploaded_file($tmp_name, $destination)) {
                $uploaded_images[] = $new_name;
            }
        }
    }

    // Merge old + new images
    $final_images = array_merge($old_images, $uploaded_images);

    // Return JSON array like ["image1.jpg","image2.png"]
    return json_encode($final_images);
}
function extractFirstNumber($string) {
    if (preg_match('/-?\d+(\.\d+)?/', $string, $matches)) {
        return $matches[0] + 0; // convert to int or float
    }
    return 0; // return 0 if no number found
}
function uniqueCountries($rows, $columnName = 'country') {
    $list = [];

    foreach ($rows as $row) {
        $list[] = trim($row[$columnName]);
    }

    // Remove duplicates
    $unique = array_unique($list);

    // Re-index array
    return array_values($unique);
}

function splitDateRange($dateRange) {
    // Split string by " to "
    $parts = explode(" to ", $dateRange);

    // Return as associative array
    return [
        'start' => trim($parts[0]),
        'end'   => trim($parts[1])
    ];
}
function getNights($checkin, $checkout) {
    $start  = DateTime::createFromFormat('d-m-Y', $checkin);
    $end    = DateTime::createFromFormat('d-m-Y', $checkout);

    // Difference
    $diff = $start->diff($end);

    return $diff->days; // returns number of nights
}
function render_dynamic_form($db, $slug_or_id)
{
    // 🧩 Identify the form
    $form = is_numeric($slug_or_id)
        ? $db->forms()->where('id', $slug_or_id)->fetch()
        : $db->forms()->where('slug', $slug_or_id)->fetch();

    if (!$form) {
        echo "<div class='alert alert-danger'>Form not found.</div>";
        return;
    }

    // 🧾 Handle submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_form_id']) && $_POST['_form_id'] == $form['id']) {
        $submission = $_POST;
        unset($submission['_form_id']); // remove hidden field
        
        // Save as JSON
        $db->form_submissions()->insert([
            'form_id' => $form['id'],
            'submission_data' => json_encode($submission, JSON_UNESCAPED_UNICODE)
        ]);
        if($_POST['is_mail']==1){
                   // Send admin email
            $adminEmail = ADMIN_MAIL;
            sendMail($submission, $adminEmail);

            // Send thank-you email to user
            sendThankYouMail($submission);
        }
    
        echo "<div class='alert alert-success'>✅ Your form has been submitted successfully!</div>";
    }

    // 🧱 Fetch fields
    $fields = $db->form_fields()->where("form_id", $form['id'])->order("sort_order");
    $class_form = $form['class_form'] ?? '';
$class_below_form_1 = $form['class_below_form_1'] ?? ''; // row wrapper
$class_below_form_2 = $form['class_below_form_2'] ?? ''; // col wrapper (col-md-6 col-lg-4)
$class_upper_input_element = $form['class_upper_input_element'] ?? ''; // form-size-lg / form-fs-md
$class_upper_button = $form['class_upper_button'] ?? ''; // col class for button
$button_name = $form['button_name'] ?? '';

echo "<form method='POST' action='' class='$class_form'>";
echo "<div class='$class_below_form_1'>";

echo "<input type='hidden' name='_form_id' value='{$form['id']}'>";
echo "<input type='hidden' name='is_mail' value='{$form['is_mail']}'>";

foreach ($fields as $field) {

    $label = htmlspecialchars($field['label']);
    $name = htmlspecialchars($field['name']);
    $type = htmlspecialchars($field['type']);
    $req = $field['required'] ? 'required="true"' : '';
    $requiredMark = $field['required'] ? "<span class='text-danger'>*</span>" : "";

    echo "<div class='$class_below_form_2'>"; 
    echo "<div class='$class_upper_input_element'>"; 
    echo "<label class='form-label'>{$label} {$requiredMark}</label>";

    switch ($type) {
        case 'text':
        case 'email':
            echo "<input type='{$type}' name='{$name}' class='form-control' id='{$name}' placeholder='Enter {$label}' {$req}>";
            break;

        case 'textarea':
            echo "<textarea name='{$name}' rows='4' class='form-control' {$req}></textarea>";
            break;

        case 'select':
            $options = array_map('trim', explode(',', $field['options']));
            echo "<select name='{$name}' class='form-select' {$req}>";
            foreach ($options as $opt) {
                echo "<option value='{$opt}'>{$opt}</option>";
            }
            echo "</select>";
            break;

        case 'radio':
            $options = array_map('trim', explode(',', $field['options']));
            foreach ($options as $opt) {
                $id = $name . "_" . preg_replace('/\s+/', '_', strtolower($opt));
                echo "<div class='form-check'>";
                echo "<input class='form-check-input' type='radio' name='{$name}' id='{$id}' value='{$opt}' {$req}>";
                echo "<label class='form-check-label' for='{$id}'>{$opt}</label>";
                echo "</div>";
            }
            break;

        case 'checkbox':
            $options = array_map('trim', explode(',', $field['options']));
            foreach ($options as $opt) {
                $id = $name . "_" . preg_replace('/\s+/', '_', strtolower($opt));
                echo "<div class='form-check'>";
                echo "<input class='form-check-input' type='checkbox' name='{$name}[]' id='{$id}' value='{$opt}'>";
                echo "<label class='form-check-label' for='{$id}'>{$opt}</label>";
                echo "</div>";
            }
            break;
    }

    echo "</div></div>"; // close column + inner wrapper
}

echo "<div class='$class_upper_button'>";
echo "<button type='submit' class='btn btn-lg btn-primary w-100 mb-0'>{$button_name}</button>";
echo "</div>";

echo "</div>"; // row
echo "</form>";
}
?>