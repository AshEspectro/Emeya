<?php $settings = $settings ?? []; ?>
</main>
<footer class="site-footer">
    <div class="footer-inner">
        <p>Projet EMEYA — Une initiative portée par SILUSANGANA.</p>
        <div class="footer-links">
            <?php if (!empty($settings['facebook'])): ?>
                <a class="social-link" href="<?= h($settings['facebook']) ?>" aria-label="Facebook" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8.5h2.5V5.1c-.43-.06-1.9-.19-3.62-.19-3.58 0-6.03 2.19-6.03 6.21v3.48H3v3.81h3.85V24h4.72v-5.59h3.69l.59-3.81h-4.28v-3.1c0-1.1.31-1.85 2.43-1.85Z"/></svg>
                </a>
            <?php endif; ?>
            <?php if (!empty($settings['instagram'])): ?>
                <a class="social-link" href="<?= h($settings['instagram']) ?>" aria-label="Instagram" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.8 2h8.4A5.8 5.8 0 0 1 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8A5.8 5.8 0 0 1 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8A3.6 3.6 0 0 0 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6A3.6 3.6 0 0 0 16.4 4H7.6m9.65 1.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5M12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10m0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/></svg>
                </a>
            <?php endif; ?>
            <?php if (!empty($settings['linkedin'])): ?>
                <a class="social-link" href="<?= h($settings['linkedin']) ?>" aria-label="LinkedIn" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.98 3.5C4.98 4.88 3.86 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5ZM.34 8h4.32v14H.34V8Zm7 0h4.14v1.91h.06c.58-1.1 2-2.26 4.1-2.26 4.39 0 5.2 2.89 5.2 6.64V22h-4.32v-6.84c0-1.63-.03-3.73-2.27-3.73-2.28 0-2.63 1.78-2.63 3.62V22H7.34V8Z"/></svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
</footer>
<script src="/assets/js/main.js"></script>
</body>
</html>
