<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card shadow">
                <div class="card-header text-center">
                    <h3>Créer un compte</h3>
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

                    <form action="/inscription" method="POST">

                        <div class="mb-3">
                            <label for="name" class="form-label">Nom</label>
                            <input type="text" name="name" id="name"
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="first_name" class="form-label">Prénom</label>
                            <input type="text" name="first_name" id="first_name"
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse e-mail</label>
                            <input type="email" name="email" id="email"
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="tel" name="phone" id="phone"
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="city" class="form-label">Ville</label>
                            <input type="text" name="city" id="city"
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" name="password" id="password"
                                   class="form-control" required minlength="8">
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">
                                Confirmer le mot de passe
                            </label>
                            <input type="password" name="password_confirmation"
                                   id="password_confirmation"
                                   class="form-control" required minlength="8">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            S'inscrire
                        </button>

                    </form>

                    <div class="text-center mt-3">
                        <p>Vous avez déjà un compte ?
                            <a href="/connexion">Se connecter</a>
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
