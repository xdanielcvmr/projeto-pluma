📚 Projeto Pluma

Plataforma web para democratização e venda de obras de autores nacionais independentes.

Este projeto utiliza Docker e Laravel Sail, o que significa que você não precisa ter PHP, Composer, Node.js ou MySQL instalados diretamente na sua máquina principal. Tudo roda em contêineres isolados.

🚀 Pré-requisitos (Obrigatórios)

Antes de começar, certifique-se de que seu computador possui:

Windows 10/11 (atualizado).

WSL 2 instalado e configurado.

Opção A (Recomendada): Baixe Ubuntu e Windows Terminal na Microsoft Store.

Opção B (Via comando): Abra o PowerShell como Administrador e rode wsl --install.

Docker Desktop instalado e rodando.

Importante: Nas configurações do Docker Desktop > Resources > WSL Integration, garanta que a opção "Ubuntu" está marcada (ligada).

Git instalado.

⚙️ Guia de Instalação (Passo a Passo)

Abra o seu terminal WSL (Ubuntu) e siga os comandos abaixo na ordem exata.

1. Clonar o Repositório

Baixe o código para sua máquina (substitua a URL pelo seu repositório se já tiver subido):

git clone [https://github.com/seu-usuario/projeto-pluma.git](https://github.com/seu-usuario/projeto-pluma.git)
cd projeto-pluma


2. Configurar Variáveis de Ambiente

Crie o arquivo de configuração oficial a partir do exemplo:

cp .env.example .env


3. Instalar Dependências do Back-end (O Passo Principal)

Como você ainda não tem o Laravel Sail instalado, usaremos um contêiner temporário para baixar as dependências do PHP. Copie e cole este comando inteiro:

docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php82-composer:latest \
    composer install --ignore-platform-reqs


(Isso pode demorar alguns minutos, pois ele baixará todas as bibliotecas do Laravel).

4. Subir o Ambiente Docker

Agora que as dependências foram baixadas, podemos iniciar o servidor oficial:

./vendor/bin/sail up -d


Aguarde até que todos os contêineres estejam com o status "Started" ou "Healthy".

5. Gerar Chave da Aplicação

./vendor/bin/sail artisan key:generate


6. Instalar Dependências do Front-end (CSS/JS)

./vendor/bin/sail npm install
./vendor/bin/sail npm run build


7. Configurar Banco de Dados e Imagens

Este comando cria as tabelas, popula o banco com dados de teste e configura o upload de imagens:

./vendor/bin/sail artisan migrate:fresh --seed
./vendor/bin/sail artisan storage:link


🖥️ Como Acessar

O sistema está pronto! Acesse no seu navegador:

👉 http://localhost

🔐 Credenciais de Acesso (Teste)

O sistema já vem com um usuário Autor configurado:

E-mail: teste@teste.com

Senha: 12345678

Dica: Você também pode clicar em "Cadastrar" na tela de login para criar um usuário Leitor comum e testar o fluxo de compras.

🛠️ Comandos Úteis (Dia a Dia)

Parar o servidor: ./vendor/bin/sail stop

Iniciar o servidor: ./vendor/bin/sail up -d

Compilar assets (se o visual quebrar): ./vendor/bin/sail npm run build

Acessar container (SSH): ./vendor/bin/sail shell

Projeto desenvolvido para o curso de Análise e Desenvolvimento de Sistemas.