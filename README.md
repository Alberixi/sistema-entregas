# 🚚 Sistema de Entregas

> **"Conhecimento não é crime, mas saiba usá-lo com sabedoria."**  
> **"Desistir é um sentimento. Persistir é uma escolha."**  
> — Criação De Ronnie Para Renato Burguer 💙

Este é um sistema completo, moderno e responsivo para **gestão de entregas**, ideal para pizzarias, lanchonetes, farmácias, deliverys locais ou qualquer negócio que precise organizar pedidos e motoboys.

Construído com **PHP puro, HTML5, CSS3 e JavaScript**, roda até em ambientes modestos — porque **tecnologia deve ser acessível a todos**, independentemente de hardware ou origem.

---

## 🌟 Recursos

- 📊 **Dashboard** com estatísticas em tempo real  
- 📦 **Gestão de pedidos**: criar, editar, excluir, alterar status  
- 🏍️ **Cadastro e controle de motoboys** (ativos/inativos)  
- 📈 **Relatórios detalhados** com opção de exportação (CSV/Excel)  
- ⚙️ **Configurações** flexíveis  
- 🌓 **Modo claro, escuro e neutro** (com ícones personalizados)  
- 🔒 **Favicon SVG** e título animado na aba do navegador  
- 📱 **Totalmente responsivo** — funciona em celulares, tablets e desktops  
- 🛡️ **Sem frameworks pesados** — leve, rápido e compatível com servidores simples (XAMPP, WAMP, hospedagem compartilhada)

---

## 📁 Estrutura do Projeto


Plano de Evolução do Sistema de Entregas

 Fase 1: Preparação para Produção (Online)
Meta: tornar o sistema estável, seguro e acessível ao público 

[ ] Hospedagem online
Recomendar hospedagem acessível (ex: Hostinger, InfinityFree, ou VPS básico)
Incluir guia: "Como subir seu sistema em 5 passos"
Forçar HTTPS via .htaccess (com redirect automático)
[ ] Backup Automático
Criar script backup.php (com proteção por senha ou IP)
Gerar .sql compactado com data/hora
Opcional: envio por email ou armazenamento em pastas seguras
⚠️ Sempre lembre no README: "Backups manuais ainda são essenciais!"
✅ Fase 2: Segurança e Controle de Acesso
Meta: proteger dados e permitir múltiplos usuários 

[ ] Sistema de Login e Usuários
Tabela usuarios com: nome, email, senha (hash segura com password_hash)
Níveis de acesso: admin, operador, motoboy (leitura limitada)
Proteção contra força bruta (bloqueio por IP após 5 tentativas)
Logout com destruição de sessão completa
[ ] Proteger todas as páginas com verificação de login
Incluir auth.php no header.php
Redirecionar para login.php se não autenticado
✅ Fase 3: Comunicação e Integração
Meta: conectar seu sistema ao mundo real 

[ ] Notificações por E-mail
Usar PHPMailer (com SMTP)
Eventos: novo pedido, pedido entregue, motoboy inativo
Template simples e personalizável
⚠️ Incluir aviso: "Configure credenciais de e-mail com cuidado!"
[ ] API REST Básica (JSON)
Endpoints: /api/pedidos, /api/motoboys
Autenticação por token simples (ou chave estática inicial)
Permitir: listar, criar, atualizar status
Ótimo para futuros apps ou integração com WhatsApp/Webhook
✅ Fase 4: Expansão e Acessibilidade
Meta: levar o sistema para os bolsos dos usuários 

[ ] App Mobile Simples (PWA ou nativo)
Opção 1 (recomendada): Transformar em PWA (Progressive Web App)
Adicionar manifest.json e service-worker.js
Funciona offline, instala no celular como app
Zero custo, máximo alcance
Opção 2: App Flutter/React Native (se comunidade crescer)
[ ] Interface para Motoboy (página dedicada)
Login exclusivo para motoboys
Ver apenas seus pedidos
Botão "Aceitar entrega", "Entregue", com GPS opcional (geolocalização via JS)# sistema-entregas
# sistema-entregas
