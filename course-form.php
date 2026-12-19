<?php
/* Shared form for add.php and edit.php.
   Needs: $values, $errors, $levels, $submitLabel, optional $currentImage */
?>
<?php if ($errors): ?>
    <div class="errors" role="alert">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="crud-form">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" maxlength="100" required
           value="<?= e($values['title']) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= e($values['description']) ?></textarea>

    <label for="level_id">Level</label>
    <select id="level_id" name="level_id" required>
        <option value="">Choose a level</option>
        <?php foreach ($levels as $level): ?>
            <option value="<?= e($level['level_id']) ?>"
                <?= (string) $level['level_id'] === (string) $values['level_id'] ? 'selected' : '' ?>>
                <?= e($level['level_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="length_weeks">Length (weeks)</label>
    <input type="number" id="length_weeks" name="length_weeks" min="1" max="52" required
           value="<?= e($values['length_weeks']) ?>">

    <label for="alt">Image description (alt text)</label>
    <input type="text" id="alt" name="alt" maxlength="255"
           value="<?= e($values['alt']) ?>">

    <?php if (!empty($currentImage) && ($src = courseImageSrc($currentImage))): ?>
        <p>Current image:</p>
        <img src="<?= e($src) ?>" alt="Current course image" class="current-image">
    <?php endif; ?>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">

    <p>
        <button type="submit"><?= e($submitLabel) ?></button>
        <a href="index.php">Cancel</a>
    </p>
</form>
