<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container my-2">
    <h2>Edit user #<?= $user->id ?></h2>
    <?php include __DIR__ . '/_errors.php'; ?>
    <form action="/users/edit?id=<?= $user->id ?>" method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input value="<?= htmlspecialchars($user->email) ?>" name="email" type="email" class="form-control" id="email" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">New password</label>
            <input name="password" type="password" class="form-control" id="password" minlength="6"
                   placeholder="Leave empty to keep the current password">
        </div>
        <button class="btn btn-primary">Update</button>
        <a class="btn btn-secondary" href="/users">Cancel</a>
    </form>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
