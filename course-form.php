<?php
// course-form.php: the form used by add.php and edit.php.
// Needs: $values, $errors, $levels, $buttonText. Optional: $currentImage
?>
<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= e($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="100"
         value="<?= e($values['title']) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="3" maxlength="255"><?= e($values['description']) ?></textarea>

  <label for="level_id">Level</label>
  <select id="level_id" name="level_id">
    <option value="">Choose a level</option>
    <?php foreach ($levels as $level): ?>
      <option value="<?= (int) $level['level_id'] ?>"
        <?= (string) $level['level_id'] === (string) $values['level_id'] ? 'selected' : '' ?>>
        <?= e($level['level_name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="length_weeks">Length (weeks)</label>
  <input type="number" id="length_weeks" name="length_weeks" min="1" max="52"
         value="<?= e($values['length_weeks']) ?>">

  <label for="link">Link (optional)</label>
  <input type="text" id="link" name="link" maxlength="255"
         placeholder="https://..." value="<?= e($values['link']) ?>">

  <label for="link_text">Link text (optional)</label>
  <input type="text" id="link_text" name="link_text" maxlength="60"
         placeholder="Open course" value="<?= e($values['link_text']) ?>">

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <?php if (!empty($currentImage)): ?>
    <img class="current-image" src="<?= e(imageSrc($currentImage)) ?>" alt="Current course image">
    <small>Choose a new file to replace it, or leave this empty to keep it.</small>
  <?php endif; ?>
  <input type="file" id="file" name="file"
         accept="image/jpeg,image/png,image/webp">

  <button type="submit" class="btn"><?= e($buttonText) ?></button>
  <a href="index.php">Cancel</a>
</form>