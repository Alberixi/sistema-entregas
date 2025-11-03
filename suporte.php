<?php
include __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h2>📞 Suporte Técnico</h2>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <div>
            <h3>🛠️ Canais de Atendimento</h3>
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div style="padding: 1.5rem; background: var(--card-bg); border-radius: 10px; border-left: 4px solid #3498db;">
                    <div style="font-weight: bold; margin-bottom: 0.5rem;">📧 E-mail</div>
                    <div>suporte@sistemaentregas.com</div>
                    <small style="color: #666;">Resposta em até 2 horas úteis</small>
                </div>

                <div style="padding: 1.5rem; background: var(--card-bg); border-radius: 10px; border-left: 4px solid #27ae60;">
                    <div style="font-weight: bold; margin-bottom: 0.5rem;">📞 Telefone</div>
                    <div>(11) 4004-1234</div>
                    <small style="color: #666;">Segunda a Sexta, 8h às 18h</small>
                </div>

                <div style="padding: 1.5rem; background: var(--card-bg); border-radius: 10px; border-left: 4px solid #e74c3c;">
                    <div style="font-weight: bold; margin-bottom: 0.5rem;">💬 Chat Online</div>
                    <div>Disponível 24/7</div>
                    <small style="color: #666;">Atendimento instantâneo</small>
                </div>
            </div>
        </div>

        <div>
            <h3>📝 Enviar Mensagem</h3>
            <form method="POST" action="processar_contato.php">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Seu Nome:</label>
                    <input type="text" name="nome" required style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; background: var(--card-bg); color: var(--text-color);">
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">E-mail:</label>
                    <input type="email" name="email" required style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; background: var(--card-bg); color: var(--text-color);">
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Assunto:</label>
                    <select name="assunto" required style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; background: var(--card-bg); color: var(--text-color);">
                        <option value="">Selecione o assunto...</option>
                        <option value="problema_tecnico">Problema Técnico</option>
                        <option value="duvida">Dúvida</option>
                        <option value="sugestao">Sugestão</option>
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
    <h3>❓ Perguntas Frequentes</h3>
    <div style="display: flex; flex-direction: column; gap: 1rem;">
        <div style="padding: 1rem; background: var(--card-bg); border-radius: 8px; border: 1px solid var(--border-color);">
            <div style="font-weight: bold; margin-bottom: 0.5rem;">Como adicionar um novo motoboy?</div>
            <div style="color: #666;">Acesse a página "Motoboys" e utilize o formulário de cadastro para adicionar novos entregadores ao sistema.</div>
        </div>

        <div style="padding: 1rem; background: var(--card-bg); border-radius: 8px; border: 1px solid var(--border-color);">
            <div style="font-weight: bold; margin-bottom: 0.5rem;">Como alterar o status de um pedido?</div>
            <div style="color: #666;">Na página "Pedidos", clique em "Editar" no pedido desejado e selecione o novo status no formulário.</div>
        </div>

        <div style="padding: 1rem; background: var(--card-bg); border-radius: 8px; border: 1px solid var(--border-color);">
            <div style="font-weight: bold; margin-bottom: 0.5rem;">Posso exportar meus relatórios?</div>
            <div style="color: #666;">Sim! Acesse a página "Relatórios" e clique no botão flutuante de download para exportar em Excel.</div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>