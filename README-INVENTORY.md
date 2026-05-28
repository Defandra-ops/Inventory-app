Inventory & Money Management scaffold

Quick setup

1. Run migrations:

```bash
php artisan migrate
```

2. Example API endpoints (prefixed with `/api`):

- `GET /api/products`
- `POST /api/products` {name, sku, price, quantity}
- `GET /api/accounts`
- `POST /api/accounts` {name, balance}
- `POST /api/accounts/{account}/transactions` {type: credit|debit, amount, description}

Notes

- This adds migrations, Eloquent models, and simple JSON API controllers to get started.
- You can expand with seeders, authentication, and frontend views as needed.
