Instalação das dependências

Abra o terminal e execute:

sudo apt update

sudo apt install -y apache2 mariadb-server php libapache2-mod-php php-mysql git

Baixar o projeto

git clone https://github.com/eiblame/meusistema.git
cd meusistema

Configuração do banco de dados

Inicie o MariaDB:

sudo systemctl enable --now mariadb

Importe o banco de dados:

sudo mariadb < banco.sql

Configure o usuário do banco:

sudo mariadb -e "CREATE USER IF NOT EXISTS 'sistema'@'localhost' IDENTIFIED BY 'Estoque@2026'; GRANT ALL PRIVILEGES ON mercadinho.* TO 'sistema'@'localhost'; FLUSH PRIVILEGES;"

Configuração do Apache

Inicie o Apache:

sudo systemctl enable --now apache2

Copie os arquivos PHP:

sudo mkdir -p /var/www/meusistema
sudo cp *.php /var/www/meusistema/
sudo chown -R www-data:www-data /var/www/meusistema

Acessar o sistema

Abra o navegador e acesse:

http://localhost/meusistema/
https://www.meusistema.local

Banco de dados

Nome do banco: mercadinho

O arquivo banco.sql contém a estrutura e os dados necessários para restaurar o banco de dados.

Repositório

https://github.com/eiblame/meusistema
