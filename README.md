# ⚡ Webhook Playground (Laravel 11 + Tailwind CSS)

O **Webhook Playground** é uma aplicação inspirada em ferramentas como o Webhook.site. Ela permite que desenvolvedores gerem endpoints temporários e exclusivos para receber, inspecionar e debugar requisições `POST` (webhooks) em tempo real.

---

## 🚀 Funcionalidades

- 🔑 **Sessões Únicas via UUID:** Cada usuário recebe uma URL de teste isolada.
- 📥 **Captura e Inspeção de Payloads:** Exibição do JSON bruto e metadados (headers, horário, origem).
- 🔔 **Integração com Discord:** Notificação em tempo real enviada para canais do Discord via Webhooks.
- 🖥️ **Dashboard Responsivo:** Interface escura estilo IDE desenvolvida com Blade e Tailwind CSS.

---

## 🛠️ Tecnologias Utilizadas

- **Backend:** PHP 8.3 / Laravel 13
- **Banco de Dados:** MySQL
- **Front-end:** Laravel Blade + Tailwind CSS (CDN)
- **Ferramentas de Teste:** Postman