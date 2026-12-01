# Tio dos Carros

Trabalho Prático 01 de Programação Web - Servidor I (CTeSP DWDM, ISLA Gaia, 2026-2027).

- **Aluno:** João Coelho
- **Número:** 22507479
- **Tema:** Stand automóvel

## Requisitos

PHP 8.3 ou superior (com `pdo_sqlite` e `sqlite3`), Composer e Git.
O Node.js não é necessário. A base de dados é SQLite, por isso não é preciso
instalar nenhum servidor de base de dados.

### Verificar o que está instalado

```powershell
php -v
composer -V
git --version
php -m | findstr sqlite
```

O último comando deve mostrar `pdo_sqlite` e `sqlite3`.

### Instalar o que faltar

**PowerShell**

- PHP e Composer:

  ```powershell
  Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.4'))
  ```

- Git:

 ```powershell
 winget install --id Git.Git -e
 ```

Depois de instalar, abre um terminal novo.

## Como pôr o projeto a correr

```powershell
git clone https://github.com/joaomicaelo95-byte/pws1-tp01-StandAutomovel.git
cd pws1-tp01-StandAutomovel
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File
php artisan migrate:fresh --seed
php artisan serve
```

Abrir <http://localhost:8000> no navegador.

O `New-Item` cria a base de dados (um ficheiro SQLite, que não vai para o GitHub).

## Uso de IA

Usei o Claude para me ajudar ao longo do trabalho:

- planear a estrutura do site (páginas, rotas, tabelas e relação entre elas)
- perceber e corrigir erros (ViaturaController.php, Models\Marca.php, Models\Viaturas.php, views\inicio.blade.php, views\viaturas\show.blade.php e routes\web.php)
- conectar as tabelas da base de dados e seeders
- Estilo do site (CSS)
- redigir o README.