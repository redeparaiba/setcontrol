# SetCon - Sistema de Gestão de Equipamentos de Vídeo

<p align="center">
  <img src="https://laravel.com/img/logomark.min.svg" width="100" alt="Laravel Logo">
</p>

## Sobre o Projeto

O **SetCon** é um sistema web robusto para gestão de equipamentos de vídeo, desenvolvido em Laravel 12 com o template administrativo AdminLTE. O sistema permite controle completo de equipamentos, kits, reservas, manutenções e usuários.

### Funcionalidades Principais

- ✅ Sistema de autenticação com níveis de acesso (Root, Admin, User)
- ✅ Cadastro e gerenciamento de equipamentos
- ✅ Criação de kits (conjuntos de equipamentos)
- ✅ Sistema de reservas com verificação de conflitos
- ✅ Controle de manutenção e problemas
- ✅ Dashboard com estatísticas e gráficos
- ✅ Histórico completo de uso
- ✅ Logs de atividade (auditoria)

## Stack Tecnológica

| Tecnologia | Versão |
|------------|--------|
| Laravel | 12.x |
| PHP | 8.3+ |
| MySQL | 8.0+ |
| AdminLTE | 3.2.x |
| Laravel Breeze | 2.x |
| Bootstrap | 4.6 |

## Instalação Rápida

```bash
# Clonar repositório
git clone https://github.com/sua-empresa/setcon.git
cd setcon

# Instalar dependências
composer install
npm install

# Configurar ambiente
cp .env.example .env
php artisan key:generate

# Configurar banco de dados no .env
# DB_DATABASE=setcon
# DB_USERNAME=seu_usuario
# DB_PASSWORD=sua_senha

# Executar migrations e seeders
php artisan migrate --seed

# Criar link simbólico
php artisan storage:link

# Compilar assets
npm run build

# Iniciar servidor de desenvolvimento
php artisan serve
```

## Ambiente local com Docker

O `docker-compose.yml` sobe Nginx, PHP 8.4, MySQL 8.4 e o worker da fila. O `.env` do WAMP continua valendo no host: dentro dos containers a conexão aponta para o MySQL do Compose (`DB_HOST=mysql`). `vendor` e `node_modules` ficam em volumes do Docker, então a instalação do Windows não é substituída.

### Pré-requisitos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) em execução
- [GNU Make](https://www.gnu.org/software/make/) disponível no terminal (`make --version`)

### Subir

1. Abra um terminal na raiz do projeto (`C:\wamp\www\SetCon`).
2. Suba os containers:

```bash
make up
```

3. Aguarde a primeira subida. Ela instala as dependências PHP e Node, gera a `APP_KEY` se estiver vazia, roda as migrations e executa os seeders se ainda não houver usuários. Isso pode levar alguns minutos.
4. Abra [http://localhost:8080](http://localhost:8080) e entre com um dos usuários padrão abaixo.

O MySQL do Compose fica publicado em `127.0.0.1:3307` (banco `setcon`, usuário `setcon`, senha `setcon`; root `root`), na porta 3307 para não disputar com o MySQL do WAMP.

### Derrubar

```bash
make down
```

Os containers param e o volume do banco é preservado. Na próxima `make up`, os dados continuam lá.

Para apagar também o banco:

```bash
docker compose down -v
```

### Comandos úteis

```bash
docker compose exec app php artisan test
docker compose exec app php artisan migrate
docker compose logs -f app queue
```

Assets com recarregamento:

```bash
docker compose --profile dev up -d --build
```

## Usuários Padrão

Após a instalação, os seguintes usuários estão disponíveis:

| Usuário | E-mail | Senha | Nível |
|---------|--------|-------|-------|
| Root | root@setcon.local | password | Root |
| Admin | admin@setcon.local | password | Admin |
| User | user@setcon.local | password | User |

> ⚠️ **Importante:** Altere as senhas padrão após a instalação!

## Estrutura do Projeto

```
setcon/
├── app/
│   ├── Http/Controllers/    # Controllers da aplicação
│   ├── Models/              # Modelos Eloquent
│   ├── Policies/            # Políticas de autorização
│   └── Services/            # Camada de serviços
├── database/
│   ├── migrations/          # Migrations do banco
│   └── seeders/             # Seeders de dados
├── resources/views/         # Views Blade
├── routes/                  # Arquivos de rotas
├── tests/                   # Testes automatizados
└── .docs/                   # Documentação
```

## Documentação

A documentação completa está disponível na pasta `.docs/`:

- [Documentação Técnica](.docs/DOCUMENTACAO_TECNICA.md)
- [Manual do Usuário](.docs/MANUAL_DO_USUARIO.md)
- [Guia de Instalação](.docs/GUIA_DE_INSTALACAO.md)

## Testes

```bash
# Executar todos os testes
php artisan test

# Executar apenas testes unitários
php artisan test --filter=Unit

# Executar teste específico
php artisan test --filter=UserServiceTest
```

## Comandos Úteis

```bash
# Limpar todos os caches
php artisan optimize:clear

# Otimizar para produção
php artisan optimize

# Modo de manutenção
php artisan down --message="Em manutenção"
php artisan up
```

## Contribuição

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## Licença

Este projeto está licenciado sob a MIT License.

## Suporte

Para suporte, entre em contato através de suporte@empresa.com.br

---

**SetCon** - Desenvolvido com ❤️ usando Laravel
