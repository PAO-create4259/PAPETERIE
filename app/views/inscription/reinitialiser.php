<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header text-center">
                    <h3>Réinitialiser le mot de passe</h3>
                </div>

                <div class="card-body">

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success">
                            <?= htmlspecialchars($success) ?>
                        </div>
                    <?php endif; ?>

                    <form action="/reinitialiser" method="POST">

                        <input type="hidden" name="token"
                               value="<?= htmlspecialchars($token ?? '') ?>">

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Nouveau mot de passe
                            </label>
                            <input type="password" name="password"
                                   id="password" class="form-control"
                                   required minlength="8">
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">
                                Confirmer le nouveau mot de passe
                            </label>
                            <input type="password" name="password_confirmation"
                                   id="password_confirmation"
                                   class="form-control"
                                   required minlength="8">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Modifier le mot de passe
                        </button>

                    </form>

                    <div class="text-center mt-3">
                        <a href="/connexion">Retour à la connexion</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
