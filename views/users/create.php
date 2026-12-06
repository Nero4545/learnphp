<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container my-2">
    <h2>New user</h2>
    <?php include __DIR__ . '/_errors.php'; ?>
    <form action="/users" method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input name="email" type="email" class="form-control" id="email" placeholder="name@example.com" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input name="password" type="password" class="form-control" id="password" minlength="6" required>
        </div>
        <button class="btn btn-primary">Create</button>
        <a class="btn btn-secondary" href="/users">Cancel</a>
    </form>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
