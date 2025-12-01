# 📚 Projeto Pluma

Plataforma web para democratização e venda de obras de autores nacionais independentes.

Este projeto utiliza **Docker** e **Laravel Sail**, o que significa que você **não precisa instalar PHP, Composer, Node.js ou MySQL** diretamente na sua máquina.  
Tudo roda em contêineres isolados.

---

## 🚀 Pré-requisitos (Obrigatórios)

Antes de começar, certifique-se de que seu computador possui:

-   **Windows 10/11 (atualizado)**
-   **WSL 2 instalado e configurado**

### Opção A (Recomendada)

Instale via Microsoft Store:

-   Ubuntu
-   Windows Terminal

### Opção B (Via terminal)

No PowerShell como Administrador:

```bash
wsl --install
```

---

-   **Docker Desktop instalado e rodando**

    > Vá em:  
    > _Docker Desktop > Settings > Resources > WSL Integration_  
    > Garanta que **Ubuntu** está marcado.

-   **Git instalado**

---

## ⚙️ Guia de Instalação (Passo a Passo)

Abra o terminal **Ubuntu (WSL)** e execute os comandos **na ordem abaixo**.

---

## 1. Clonar o Repositório

```bash
git clone https://github.com/seu-usuario/projeto-pluma.git
cd projeto-pluma
```

---

## 2. Configurar Variáveis de Ambiente

```bash
cp .env.example .env
```

---

## 3. Instalar Dependências do Back-end (Laravel)

Como o Laravel Sail ainda não está disponível, use um contêiner temporário para instalar as dependências:

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php82-composer:latest \
    composer install --ignore-platform-reqs
```

---

## 4. Subir o Ambiente Docker

```bash
./vendor/bin/sail up -d
```

Aguarde os contêineres ficarem **Started** ou **Healthy**.

---

## 5. Gerar a Chave da Aplicação

```bash
./vendor/bin/sail artisan key:generate
```

---

## 6. Instalar Dependências do Front-end (CSS/JS)

```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

---

## 7. Configurar Banco de Dados e Imagens

```bash
./vendor/bin/sail artisan migrate:fresh --seed
./vendor/bin/sail artisan storage:link
```

---

# 🖥️ Como Acessar

Acesse no navegador:

👉 **http://localhost:3333**

---

# 🔐 Credenciais de Acesso (Ambiente de Testes)

**Autor Padrão**12345678

-   **E-mail:** teste@teste.com
-   **Senha:** 12345678

Você também pode criar um usuário **Leitor**, clicando em _Cadastrar_ na tela de login.

---

# 🛠️ Comandos Úteis

**Parar servidor**

```bash
./vendor/bin/sail stop
```

**Iniciar servidor**

```bash
./vendor/bin/sail up -d
```

**Recompilar assets**

```bash
./vendor/bin/sail npm run build
```

**Acessar container (modo shell)**

```bash
./vendor/bin/sail shell
```

---

# 📘 Sobre o Projeto

Projeto desenvolvido para o curso de **Análise e Desenvolvimento de Sistemas**, com foco na democratização da publicação e venda de obras de autores nacionais independentes.

---
