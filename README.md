
# Top5 Backend (Laravel 11 + Sanctum)

## Como rodar (Docker)

1. Crie e suba os containers:
```bash
docker compose build
docker compose up -d
```

2. Entre no container `app` e rode as migrações/seeders:
```bash
docker exec -it t5-backend-app bash
php artisan migrate --force
php artisan db:seed --force
exit
```

3. A API estará em: `http://localhost:8080`

### Endpoints principais

- `GET /api/health`
- `GET /api/tracks/top5` — top 5 músicas
- `GET /api/tracks?per_page=10` — lista da 6ª em diante, com paginação
- `POST /api/suggestions` — cria sugestão `{ title, youtube_url }`
- `POST /api/login` + `POST /api/logout` — autenticação de sessão via Sanctum
- Protegidos: CRUD `/api/tracks`, moderação de sugestões

### Testes
```bash
docker exec -it t5-backend-app bash
php artisan test
```


## Usuário admin (seed)

O projeto agora inclui um *seeder* que cria um usuário administrador:

- **Email:** `admin@example.com`
- **Senha:** `password123`

Após subir os containers e rodar as migrations/seeders (veja acima), o login pode ser feito na rota `/admin` do frontend.
Se quiser recriar apenas o admin sem recriar o banco inteiro:
```bash
docker exec -it t5-backend-app bash
php artisan db:seed --class=Database\Seeders\AdminUserSeeder --force
```

**Atenção:** Troque essa senha em produção. Ela existe apenas para facilitar testes locais.
