<?php
$messages = [
    'invalid' => 'Vigane e-post või liiga lühike parool (vähemalt 6 märki).',
    'taken' => 'Selle e-postiga kasutaja on juba olemas.',
];
if (!empty($error) && isset($messages[$error])): ?>
    <div class="alert alert-danger"><?= $messages[$error] ?></div>
<?php endif; ?>
