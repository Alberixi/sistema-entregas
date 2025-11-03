<?php
include __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h2>📧 Contato</h2>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
        <div>
            <h3>🏢 Informações de Contato</h3>
            <div style="display: flex; flex-direction: column; gap: 2rem;">
                <div>
                    <div style="font-weight: bold; margin-bottom: 0.5rem;">📍 Endereço</div>
                    <div>Rua das Entregas, 123 - Centro</div>
                    <div>São Paulo - SP, 01234-567</div>
                </div>

                <div>
                    <div style="font-weight: bold; margin-bottom: 0.5rem;">📞 Telefones</div>
                    <div>Comercial: (11) 3456-7890</div>
                    <div>Suporte: (11) 4004-1234</div>
                    <div>WhatsApp: (11) 98765-4321</div>
                </div>

                <div>
                    <div style="font-weight: bold; margin-bottom: 0.5rem;">📧 E-mails</div>
                    <div>Comercial: comercial@sistemaentregas.com</div>
                    <div>Suporte: suporte@sistemaentregas.com</div>
                    <div>Financeiro: financeiro@sistemaentregas.com</div>
                </div>

                <div>
                    <div style="font-weight: bold; margin-bottom: 0.5rem;">🕒 Horário de Atendimento</div>
                    <div>Segunda a Sexta: 8h às 18h</div>
                    <div>Sábado: 8h às 12h</div>
                </div>
            </div>
        </div>

        <div>
            <h3>💌 Envie uma Mensagem</h3>
            <form method="POST" action="processar_contato.php">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nome Completo:</label>
                    <input type="text" name="nome" required style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; background: var(--card-bg); color: var(--text-color);">
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">E-mail:</label>
                    <input type="email" name="email" required style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; background: var(--card-bg); color: var(--text-color);">
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Telefone:</label>
                    <input type="tel" name="telefone" style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; background: var(--card-bg); color: var(--text-color);">
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Departamento:</label>
                    <select name="departamento" required style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; background: var(--card-bg); color: var(--text-color);">
                        <option value="">Selecione o departamento...</option>
                        <option value="comercial">Comercial</option>
                        <option value="suporte">Suporte Técnico</option>
                        <option value="financeiro">Financeiro</option>
                        <option value="outro">Outro</option>
                    </select>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Mensagem:</label>
                    <textarea name="mensagem" required rows="6" style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; background: var(--card-bg); color: var(--text-color);"></textarea>
                </div>

                <button type="submit" class="btn" style="background: var(--primary-color);">
                    📤 Enviar Mensagem
                </button>
            </form>
        </div>
    </div>
</div>

<div class="card">
    <h3>🗺️ Nossa Localização</h3>
    <div style="background: var(--card-bg); border-radius: 10px; padding: 2rem; text-align: center; border: 1px solid var(--border-color);">
        <div style="font-size: 4rem; margin-bottom: 1rem;">🗺️</div>
        <div style="font-weight: bold; margin-bottom: 0.5rem;">Estamos localizados no coração de São Paulo</div>
        <div style="color: #181818ff; margin-bottom: 1rem;">Próximo à continuação da rua Dom Cabral fácil acesso</div>
        <div style="background: #c3c3c3; padding: 1rem; border-radius: 8px; display: inline-block;">
            <strong>Endereço:</strong> Rua Beira Linha, 174 - Centro - Belo Horizonte/MG
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>