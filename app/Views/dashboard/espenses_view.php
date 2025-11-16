<?= $this->extend('dashboard/dashboard_layout') ?>

<?= $this->section('content') ?>
<div class="container">
<?php if (isset($is_list_view) && $is_list_view): ?>
    <?php if (!empty($espances)): ?>
    <?php endIf; ?>
<?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  

</script>
<?= $this->endSection() ?>