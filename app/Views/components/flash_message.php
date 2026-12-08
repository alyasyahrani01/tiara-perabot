<?php
$session = session();
$alerts  = [
    'success' => 'success',
    'error'   => 'danger',
    'warning' => 'warning',
    'info'    => 'info',
];
$validationErrors = $session->getFlashdata('errors');
?>
<?php
$hasAlert = ! empty($validationErrors);
foreach ($alerts as $key => $class) {
    if ($session->has($key)) {
        $hasAlert = true;
    }
}
?>

<?php if ($hasAlert): ?>
    <div class="tp-container tp-flash">
        <?php foreach ($alerts as $key => $class): ?>
            <?php $message = $session->getFlashdata($key); ?>
            <?php if (! empty($message)): ?>
                <div class="alert alert-<?= $class ?> alert-dismissible fade show tp-alert" role="alert" data-autodismiss>
                    <?= esc(is_array($message) ? implode(' ', $message) : $message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if (! empty($validationErrors) && is_array($validationErrors)): ?>
            <div class="alert alert-danger alert-dismissible fade show tp-alert" role="alert">
                <strong>Mohon periksa kembali isian kamu:</strong>
                <ul class="mb-0 mt-1">
                    <?php foreach ($validationErrors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>