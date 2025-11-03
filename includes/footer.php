<?php
// includes/footer.php
?>

</div>
</main>

<footer style="background: var(--secondary-color); color: white; text-align: center; padding: 2rem; margin-top: 3rem;">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <p>&copy; <?php echo date('Y'); ?> <?php echo $_SESSION['empresa_nome'] ?? 'Sistema de Entregas'; ?>. Todos os direitos reservados.</p>
            </div>
            <div style="display: flex; gap: 1rem;">
                <a href="suporte.php" style="color: white; text-decoration: none;">📞 Suporte</a>
                <a href="contato.php" style="color: white; text-decoration: none;">📧 Contato</a>
                <a href="privacidade.php" style="color: white; text-decoration: none;">🔒 Privacidade</a>
            </div>
        </div>
    </div>
</footer>

<script>
    // ══════════════════════════════════════════════════════════════════════
    // Sistema de Entregas – Scripts Unificados
    // Autor: Renato Burguer 💙 | "Conhecimento não é crime, mas saiba usá-lo com sabedoria."
    // Persistir é uma escolha. Este projeto é livre para uso e aprendizado.
    // Nota: Não me responsabilizo por uso indevido. Contribuições educativas são bem-vindas!
    // ══════════════════════════════════════════════════════════════════════

    document.addEventListener('DOMContentLoaded', function() {
        // ─── Efeito de digitação no logo ───────────────────────────────────
        const logo = document.querySelector('.logo-text');
        if (logo) {
            const text = logo.textContent;
            logo.textContent = '';
            let i = 0;

            function typeWriter() {
                if (i < text.length) {
                    logo.textContent += text.charAt(i);
                    i++;
                    setTimeout(typeWriter, 100);
                }
            }
            typeWriter();
        }

        // ─── Animação de cards ao aparecer na tela ────────────────────────
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        });

        document.querySelectorAll('.card').forEach(card => {
            card.style.animationPlayState = 'paused';
            observer.observe(card);
        });

        // ─── Mensagem de sucesso (contato, etc.) ──────────────────────────
        <?php if (isset($_SESSION['contato_sucesso'])): ?>
            alert('<?php echo $_SESSION['mensagem_contato']; ?>');
            <?php unset($_SESSION['contato_sucesso'], $_SESSION['mensagem_contato']); ?>
        <?php endif; ?>
    });

    // ─── Efeito "Gangorra" no <title> (funciona em segundo plano) ────────
    (function() {
        const baseText = "Sistema de Entregas";
        const padding = "          "; // 10 espaços
        let position = 0;
        let direction = 1;
        const maxPos = padding.length;
        let intervalId = null;

        function animateTitle() {
            const full = padding + baseText + padding;
            document.title = full.substring(position, position + baseText.length);
            position += direction;
            if (position <= 0 || position >= maxPos) direction *= -1;
        }

        // Inicia ANTES do DOMContentLoaded para funcionar imediatamente
        intervalId = setInterval(animateTitle, 300);

        // Limpeza ao sair
        window.addEventListener('beforeunload', () => {
            if (intervalId) clearInterval(intervalId);
            document.title = baseText;
        });
    })();
</script>

</body>

</html>