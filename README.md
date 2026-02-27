# SymfoPop - Mercat de Segona Mà

Projecte Symfony de classe (M6.1.3) amb:
- Registre i login/logout d'usuaris
- Catàleg públic de productes
- CRUD de productes per usuari propietari
- Validacions, CSRF i control de permisos
- Fixtures (5 usuaris, 20 productes)

## Requisits
- PHP 8.0+
- Composer
- MySQL/MariaDB

## Instal·lació
1. Instal·lar dependències:
```bash
composer install
```
2. Configurar base de dades a `.env` o `.env.local`:
```dotenv
DATABASE_URL="mysql://root:@127.0.0.1:3306/symfopop?serverVersion=mariadb-10.4.32&charset=utf8mb4"
```
3. Crear base de dades:
```bash
php bin/console doctrine:database:create
```
4. Executar migracions:
```bash
php bin/console doctrine:migrations:migrate
```
5. Carregar fixtures:
```bash
php bin/console doctrine:fixtures:load
```
6. Arrencar servidor:
```bash
symfony serve
```
o bé:
```bash
php -S 127.0.0.1:8000 -t public
```

## Usuari de prova (fixtures)
- Email: `demo@symfopop.local`
- Password: `password123`

## Estructura rellevant
- `src/Controller` - Home, Product, Security, Registration
- `src/Entity` - User, Product
- `src/Form` - ProductType, RegistrationFormType
- `src/Security` - LoginFormAuthenticator
- `src/DataFixtures` - AppFixtures
- `templates` - vistes Twig amb Bootstrap 5
- `config/packages/security.yaml` - seguretat, logout, remember me, access control
