</main>
<footer class="pied">
    <div class="colonnes-pied">
        <div>
            <strong><?= NOM_SITE ?></strong>
            <p><?= SLOGAN ?>.</p>
        </div>
        <div>
            <strong>Le site</strong>
            <ul>
                <?php foreach ($menu as $fichier => $libelle): ?>
                    <li><a href="<?= $fichier ?>"><?= $libelle ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <strong>Projet</strong>
            <p>Agence imaginaire, réalisée pour le module Développement Web.</p>
        </div>
    </div>
    <p class="copyright">&copy; <?= date('Y') ?> — <?= NOM_SITE ?></p>
</footer>
</body>
</html>
