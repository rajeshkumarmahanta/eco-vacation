<?php
include("conn.php");
include("check-login.php");
include("include/redirect.php");

$forms = $db->forms();
if (isset($_GET['form_id'])) {
    $form_id = $_GET['form_id'];
    $form = $db->forms()->where("id", $form_id)->fetch();
    $submissions = $db->form_submissions()->where("form_id", $form_id);
}

// ✅ CREATE FORM
if (isset($_POST['create_form']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = $_POST['name'];
        $class_form = $_POST['class_form'];
        $class_below_form_1 = $_POST['class_below_form_1'];
        $class_below_form_2 = $_POST['class_below_form_2'];
        $class_upper_input_element = $_POST['class_upper_input_element'];
        $class_upper_button = $_POST['class_upper_button'];
        $button_name = $_POST['button_name'];
        $is_mail = $_POST['is_mail'] ?? 0;
        $slug = strtolower(str_replace(' ', '-', $name));

        $insert = $db->forms()->insert([
            "name" => $name,
            "class_form" => $class_form,
            "class_below_form_1" => $class_below_form_1,
            "class_below_form_2" => $class_below_form_2,
            "class_upper_input_element" => $class_upper_input_element,
            "class_upper_button" => $class_upper_button,
            "button_name" => $button_name,
            "slug" => $slug,
            "is_mail"=>$is_mail
        ]);

        $cookie = [
            'color' => $insert ? 'success' : 'danger',
            'msg'   => $insert ? "Form '$name' created successfully!" : 'Failed to create form.'
        ];
        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
        redirectTo("create_form.php");
    } catch (Exception $e) {
        $cookie = ['color' => 'info', 'msg' => $e->getMessage()];
        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
        redirectTo("create_form.php");
    }
}

// ✅ ADD FIELD
if (isset($_POST['add_field']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $form_id = $_POST['form_id'];
        $label = $_POST['label'];
        $name = strtolower(str_replace(' ', '_', $label));
        $type = $_POST['type'];
        $options = $_POST['options'] ?? '';
        $required = isset($_POST['required']) ? 1 : 0;

        $insert = $db->form_fields()->insert([
            "form_id" => $form_id,
            "label" => $label,
            "name" => $name,
            "type" => $type,
            "options" => $options,
            "required" => $required
        ]);

        $cookie = [
            'color' => $insert ? 'success' : 'danger',
            'msg'   => $insert ? "Field added successfully!" : 'Failed to add field.'
        ];
        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
        redirectTo("create_form.php?pageview=add_field");
    } catch (Exception $e) {
        $cookie = ['color' => 'info', 'msg' => $e->getMessage()];
        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
        redirectTo("create_form.php");
    }
}

// ✅ DELETE FIELD (AJAX)
if (isset($_POST['delete_field']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $field_id = $_POST['field_id'];
    $deleted = $db->form_fields()->where("id", $field_id)->delete();
    echo json_encode(["status" => $deleted ? "success" : "error"]);
    exit;
}

// ✅ PREVIEW FORM (AJAX)
if (isset($_POST['preview_form']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_id = $_POST['form_id'];
    $fields = $db->form_fields()->where("form_id", $form_id)->order("sort_order");

    ob_start(); ?>
    <form>
        <?php foreach ($fields as $field): ?>
            <div style="margin-bottom:10px; border:1px solid #eee; padding:8px; border-radius:6px;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <label><strong><?= htmlspecialchars($field['label']) ?></strong><?= $field['required'] ? '*' : '' ?></label>
                    <button type="button" class="btn btn-danger"
                        onclick="deleteField(<?= $field['id'] ?>, <?= $field['form_id'] ?>)">
                        × Delete
                    </button>
                </div>

                <?php if (in_array($field['type'], ['text', 'email'])): ?>
                    <input type="<?= $field['type'] ?>" class="form-control" name="<?= $field['name'] ?>" <?= $field['required'] ? 'required' : '' ?>>

                <?php elseif ($field['type'] === 'textarea'): ?>
                    <textarea class="form-control" name="<?= $field['name'] ?>" <?= $field['required'] ? 'required' : '' ?>></textarea>

                <?php elseif (in_array($field['type'], ['select', 'radio', 'checkbox'])): ?>
                    <?php $options = explode(',', $field['options']); ?>
                    <?php if ($field['type'] === 'select'): ?>
                        <select class="form-select" name="<?= $field['name'] ?>" <?= $field['required'] ? 'required' : '' ?>>
                            <?php foreach ($options as $opt): ?>
                                <option value="<?= trim($opt) ?>"><?= trim($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <?php foreach ($options as $opt): ?>
                            <label>
                                <input type="<?= $field['type'] ?>"
                                  class="form-control"  name="<?= $field['name'] ?><?= $field['type'] === 'checkbox' ? '[]' : '' ?>"
                                    value="<?= trim($opt) ?>">
                                <?= trim($opt) ?>
                            </label>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <button class="btn btn-primary" type="submit">Submit</button>
    </form>
<?php
    echo ob_get_clean();
    exit;
}
if (isset($_GET['pageview']) && $_GET['pageview']=='delete_form') {
    try{
    $delete_id = $_GET['id'];
    
    $delete = $db->forms()->where("id", $delete_id)->delete();
    if ($delete) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Form delete successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("create_form.php");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to delete form.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("create_form.php");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("create_form.php");
}
}
if (isset($_POST['update_form']) && $_SERVER['REQUEST_METHOD']=='POST') {
try{
    $update_id = $_POST['update_id'];

$post = $db->forms()->where("id", $update_id)->fetch();
    // Insert into posts table
    $updated = $post->update([
        'name' => $_POST['name'],
        'class_form' => $_POST['class_form'],
        'class_below_form_1' => $_POST['class_below_form_1'],
        'class_below_form_2' => $_POST['class_below_form_2'],
        'class_upper_input_element' => $_POST['class_upper_input_element'],
        'class_upper_button' => $_POST['class_upper_button'],
        'button_name' => $_POST['button_name'],
    ]);
    
    if ($updated) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Form update successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("create_form.php?pageview=edit_form&&id=$update_id");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to update form.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("create_form.php?pageview=edit_form&&id=$update_id");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("create_form.php?pageview=edit_form&&id=$update_id");
}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Eco Vacations</title>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php include("include/seo.php"); ?>
    <?php include("include/stylesheet.php"); ?>
</head>

<body>

    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- Sidebar START -->
        <?php include("include/sidebar.php"); ?>
        <!-- Sidebar END -->

        <!-- Page content START -->
        <div class="page-content">

            <!-- Top bar START -->
            <?php include("include/header.php"); ?>
            <!-- Top bar END -->

            <!-- Page main content START -->
            <div class="page-content-wrapper p-xxl-4">

                <div class="row">
                    <div class="col-lg-12 mb-2">
                        <?php
                        include("include/alert.php");
                        ?>
                        <div class="card rounded-3 border p-3 pb-2">
                            <div class="card-header">
                                Create Form
                            </div>
                            <div class="offcanvas-body p-3 p-xl-0">
                                <div class="navbar navbar-expand-xl">
                                    <ul class="navbar-nav">
                                        <li class="nav-item">
                                            <a class="nav-link <?php if (empty($_GET['pageview'])) echo 'active'; ?>" href="create_form.php">
                                                <i class="bi bi-file-earmark-fill me-1"></i>Create form
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link <?php if (isset($_GET['pageview']) && $_GET['pageview'] == 'add_field') echo 'active'; ?>"
                                                href="create_form.php?pageview=add_field">
                                                <i class="bi bi-plus me-1"></i>Add field
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link <?php if (isset($_GET['pageview']) && $_GET['pageview'] == 'view_response') echo 'active'; ?>"
                                                href="create_form.php?pageview=view_response">
                                                <i class="bi bi-card-checklist me-1"></i>View Response
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- ✅ CREATE FORM -->
                            <?php if (empty($_GET['pageview'])): ?>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="name">Form Name</label>
                                            <input type="text" name="name" id="name" class="form-control" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="class_form">Class Form</label>
                                            <input type="text" class="form-control" name="class_form" id="class_form">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="class_below_form_1">Class Below Form 1</label>
                                            <input type="text" class="form-control" name="class_below_form_1" id="class_below_form_1">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="class_below_form_2">Class Below Form 2</label>
                                            <input type="text" class="form-control" name="class_below_form_2" id="class_below_form_2">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="class_upper_input_element">Class Upper Input Element</label>
                                            <input type="text" class="form-control" name="class_upper_input_element" id="class_upper_input_element">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="class_upper_button">Class Upper Button</label>
                                            <input type="text" class="form-control" name="class_upper_button" id="class_upper_button">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="button_name">Button Name</label>
                                            <input type="text" class="form-control" name="button_name" id="button_name">
                                        </div>
                                        <div class="col-md-6 d-flex align-items-center">
                                            <input type="checkbox" class="form-check me-2" name="is_mail" id="is_mail" value="0">
                                            <label for="is_mail">Is mail</label>
                                        </div>
                                        <div class="col-md-6">
                                            <button name="create_form" class="btn btn-primary mt-2" type="submit">Create Form</button>
                                        </div>
                                    </div>
                                    
                                </form>
                            </div>

                            <div class="card-body">
                                <ul>
                                <?php 
                                foreach($forms as $index=>$form){?>
                                    <li class="d-flex align-items-center justify-content-between">
                                       <div><?= ++$index.". ".$form['name'] ?>
                                       </div> 
                                       <div class="">
                                        <a href="?pageview=edit_form&&id=<?= $form['id'] ?>" class="btn btn-primary me-2">Edit</a>
                                        <a href="?pageview=delete_form&&id=<?= $form['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure to delete ?')">Delete</a>
                                       </div>
                                    </li>
                                <?php
                                }
                                ?>
                                </ul>
                            </div>
                            <?php endif; ?>
                             <?php if (!empty($_GET['pageview']) && $_GET['pageview'] == 'edit_form'): 
                            $id = $_GET['id'];
                            $form = $db->forms()->where('id',$id)->fetch();    
                            ?>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <input type="hidden" value="<?= $form['id']; ?>" name="update_id">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="name">Form Name</label>
                                            <input type="text" name="name" id="name" value="<?= $form['name'] ?>" class="form-control" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="class_form">Class Form</label>
                                            <input type="text" class="form-control" name="class_form" value="<?= $form['class_form'] ?>" id="class_form">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="class_below_form_1">Class Below Form 1</label>
                                            <input type="text" class="form-control" value="<?= $form['class_below_form_1'] ?>" name="class_below_form_1" id="class_below_form_1">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="class_below_form_2">Class Below Form 2</label>
                                            <input type="text" class="form-control" value="<?= $form['class_below_form_2'] ?>" name="class_below_form_2" id="class_below_form_2">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="class_upper_input_element">Class Upper Input Element</label>
                                            <input type="text" class="form-control" value="<?= $form['class_upper_input_element'] ?>" name="class_upper_input_element" id="class_upper_input_element">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="class_upper_button">Class Upper Button</label>
                                            <input type="text" class="form-control" value="<?= $form['class_upper_button'] ?>" name="class_upper_button" id="class_upper_button">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="button_name">Button Name</label>
                                            <input type="text" class="form-control" value="<?= $form['button_name'] ?>" name="button_name" id="button_name">
                                        </div>
                                        <div class="col-md-6 d-flex align-items-center">
                                            <input type="checkbox" class="form-check me-2" name="is_mail" id="is_mail" value="0">
                                            <label for="is_mail">Is mail</label>
                                        </div>
                                        <div class="col-md-6">
                                            <button name="update_form" class="btn btn-primary mt-2" type="submit">Create Form</button>
                                        </div>
                                    </div>
                                    
                                </form>
                            </div>
                            <?php endif ?>
                            <!-- ✅ ADD FIELD + PREVIEW -->
                            <?php if (!empty($_GET['pageview']) && $_GET['pageview'] == 'add_field'): ?>
                            <div class="card-body">
                                <form method="POST" action="" id="addFieldForm">
                                    <div class="row">
                                        <div class="col-md-6  mb-2">
                                            <label class="mb-2">Select Form</label>
                                            <select name="form_id" id="formSelect" class="form-select" required onchange="previewForm()">
                                                <option value="">-- Select Form --</option>
                                                <?php foreach ($forms as $form): ?>
                                                <option value="<?= $form['id'] ?>"><?= htmlspecialchars($form['name']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6  mb-2">
                                            <label class="mb-2">Label</label>
                                            <input type="text" class="form-control" name="label">
                                        </div>
                                        <div class="col-md-6  mb-2">
                                            <label class="mb-2">Type</label>
                                            <select name="type" class="form-select">
                                                <option value="text">Text</option>
                                                <option value="email">Email</option>
                                                <option value="textarea">Textarea</option>
                                                <option value="select">Select</option>
                                                <option value="radio">Radio</option>
                                                <option value="checkbox">Checkbox</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="mb-2">Options (comma-separated)</label>
                                            <input type="text" class="form-control" name="options" placeholder="For select, radio, checkbox">
                                        </div>
                                        <div class="col-md-6  mb-2">
                                            <label class="d-flex gap-2 mb-2"><input type="checkbox" class="form-check" name="required"> Required</label>
                                        </div>
                                    </div>
                                    <button type="submit" name="add_field" class="btn btn-primary">Add Field</button>
                                </form>

                                <hr>
                                <h4>Form Preview</h4>
                                <div id="formPreview" style="border:1px solid #ddd;padding:15px;border-radius:8px;">
                                    <em>Select a form to preview...</em>
                                </div>
                            </div>

                            <script>
                            // ✅ Show form fields (AJAX)
                            async function previewForm() {
                                const formId = document.getElementById('formSelect').value;
                                const preview = document.getElementById('formPreview');

                                if (!formId) {
                                    preview.innerHTML = '<em>Select a form to preview...</em>';
                                    return;
                                }

                                const formData = new FormData();
                                formData.append('preview_form', '1');
                                formData.append('form_id', formId);

                                const res = await fetch('', { method: 'POST', body: formData });
                                const html = await res.text();
                                preview.innerHTML = html;
                            }

                            // ✅ Delete field (AJAX)
                            async function deleteField(fieldId, formId) {
                                if (!confirm("Are you sure you want to delete this field?")) return;

                                const formData = new FormData();
                                formData.append('delete_field', '1');
                                formData.append('field_id', fieldId);

                                const res = await fetch('', { method: 'POST', body: formData });
                                const data = await res.json();

                                if (data.status === "success") {
                                    alert("Field deleted successfully!");
                                    previewForm(); // refresh preview
                                } else {
                                    alert("Failed to delete field!");
                                }
                            }

                            // ✅ Auto-refresh preview after field added
                            document.getElementById('addFieldForm').addEventListener('submit', () => {
                                setTimeout(() => previewForm(), 500);
                            });
                            </script>
                            <?php endif; ?>
                            <?php if (!empty($_GET['pageview']) && $_GET['pageview'] == 'view_response'){ ?>
                                  <form method="GET" class="mb-3">
                                    <input type="hidden" value="view_response" name="pageview">
                                    <label class="form-label">Select Form</label>
                                    <select name="form_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">-- Choose Form --</option>
                                    <?php foreach ($forms as $form): ?>
                                        <option value="<?= $form['id'] ?>" <?= isset($form_id) && $form_id == $form['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($form['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                    </select>
                                </form>
                                 <?php if (isset($submissions)): ?>
                                <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Submission Data</th>
                                        <th>Submitted At</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($submissions as $i => $s): ?>
                                        <?php $data = json_decode($s['submission_data'], true); ?>
                                        <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td>
                                            <?php foreach ($data as $key => $val): ?>
                                            <strong><?= htmlspecialchars($key) ?>:</strong>
                                            <?= is_array($val) ? implode(', ', $val) : htmlspecialchars($val) ?><br>
                                            <?php endforeach; ?>
                                        </td>
                                        <td><?= $s['submitted_at'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                                </div>
                            <?php endif; ?>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Page main content END -->
        </div>
        <!-- Page content END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <?php include("include/script.php"); ?>
    <script>
document.getElementById('is_mail').addEventListener('change', function() {
  this.value = this.checked ? 1 : 0;
});
</script>
</body>

</html>