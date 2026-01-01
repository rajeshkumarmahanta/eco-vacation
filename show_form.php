<?php
include("conn.php");

$slug = $_GET['form'] ?? 'contact_form';
$form = $db->forms()->where("slug", $slug)->fetch();

if (!$form) {
    die("Form not found!");
}

$fields = $db->form_fields()->where("form_id", $form["id"])->order("sort_order");
?>

<form action="submit_form.php" method="POST">
  <input type="hidden" name="form_id" value="<?= $form['id'] ?>">

  <?php foreach($fields as $field): ?>
    <div>
      <label><?= htmlspecialchars($field['label']) ?><?= $field['required'] ? '*' : '' ?></label>

      <?php if ($field['type'] === 'text' || $field['type'] === 'email'): ?>
        <input type="<?= $field['type'] ?>" name="<?= $field['name'] ?>" <?= $field['required'] ? 'required' : '' ?>>
      
      <?php elseif ($field['type'] === 'textarea'): ?>
        <textarea name="<?= $field['name'] ?>" <?= $field['required'] ? 'required' : '' ?>></textarea>

      <?php elseif (in_array($field['type'], ['select','radio','checkbox'])): ?>
        <?php $options = explode(',', $field['options']); ?>

        <?php if ($field['type'] === 'select'): ?>
          <select name="<?= $field['name'] ?>" <?= $field['required'] ? 'required' : '' ?>>
            <?php foreach($options as $option): ?>
              <option value="<?= trim($option) ?>"><?= trim($option) ?></option>
            <?php endforeach; ?>
          </select>
        <?php else: ?>
          <?php foreach($options as $option): ?>
            <label>
              <input type="<?= $field['type'] ?>" 
                     name="<?= $field['name'] ?><?= $field['type'] === 'checkbox' ? '[]' : '' ?>" 
                     value="<?= trim($option) ?>">
              <?= trim($option) ?>
            </label>
          <?php endforeach; ?>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

  <button type="submit">Submit</button>
</form>
