<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="admin container">
<h1><?= isset($error) ? 'Error' : 'Create Product' ?></h1>
<?php if (!empty($error)): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" action="/admin/product/store" enctype="multipart/form-data" data-validate="true">
  <?= \Csrf::inputField('admin_product_store') ?>
  <div class="field"><label>Title: <input type="text" name="title" data-required="true"></label></div>
  <div class="field"><label>Slug: <input type="text" name="slug"></label></div>
  <div class="field"><label>Price (INR): <input type="number" step="0.01" name="price" value="0.00"></label></div>
  <div class="field"><label>Short description:<br><textarea name="short_description"></textarea></label></div>
  <div class="field"><label>Description:<br><textarea name="description"></textarea></label></div>
  <div class="field"><label>Files: <input type="file" name="files[]" multiple></label></div>
  <div class="field"><label>Active: <input type="checkbox" name="is_active" checked></label></div>
  <button type="submit">Create</button>
</form>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>