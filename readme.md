# E-Commerce Backend

API/Backend do projeto de e-commerce da escola feito em **Laravel**.

---

## 👥 Integrantes
* Vitor
* Teodoro
* Gabriel
* Beatriz
* João P. Moro
* João Rafael
* Felipe

---

## 🛠️ Tecnologias
* PHP / Laravel / Filament
* MySQL

## Como rodar

Precisa de PHP 8.2 ou mais (com a extensao zip ligada), Composer e Git.

```bash
git clone https://github.com/joao-moro-giordani/ecommerce-saas-backend.git
cd ecommerce-saas-backend
composer install
cp .env.example .env
php artisan key:generate
```

Configure o banco no `.env` e depois:

```bash
php artisan migrate
php artisan make:filament-user
php artisan serve
```

O painel fica em `http://127.0.0.1:8000/store-admin`.

Para entrar, o usuario precisa estar ligado a uma loja ativa. Pra testar, crie uma pelo `php artisan tinker`:

```php
$store = \App\Models\Store::forceCreate(['name' => 'Loja Teste', 'currency' => 'BRL', 'status' => 'active']);
\App\Models\User::first()->stores()->attach($store->id, ['role' => 'owner', 'status' => 'active']);
```

Testes: `php artisan test`

## Telas

- Catalogo: Categorias e Produtos
- Vendas: Clientes
- Estoque: Insumos (tecidos, aviamentos, material de calçado e embalagens). Dá pra cadastrar, editar, excluir e restaurar. O estoque fica em vermelho quando está abaixo do mínimo.
