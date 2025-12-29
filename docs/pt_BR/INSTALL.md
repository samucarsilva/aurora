# Guia de Instalação

Este guia fornece instruções detalhadas para instalar e configurar a Plataforma Aurora.

## Requisitos do Sistema

Antes de instalar a Plataforma Aurora, certifique-se de que seu sistema atende aos seguintes requisitos:

- **PHP**: 8.2 ou Superior
- **Composer**: Última Versão Estável
- **NodeJS**: 18.x ou Superior
- **NPM**: Vem com Node.js
- **MySQL**: 8.0 ou Superior
- **Servidor Web**: Apache ou Nginx

### Extensões PHP Necessárias

Certifique-se de que as seguintes extensões PHP estão instaladas e habilitadas:

- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- PDO MySQL
- Tokenizer
- XML

## Etapas de Instalação

### 1. Clonar o Repositório

```bash
git clone https://github.com/samucarsilva/aurora.git

cd aurora
```

### 2. Instalar Dependências

Instale as dependências PHP usando Composer:

```bash
composer install
```

Instale as dependências JavaScript usando npm:

```bash
npm install
```

### 3. Configuração do Ambiente

Crie seu arquivo de configuração de ambiente:

```bash
cp .env.example .env
```

Abra o arquivo `.env` e configure as seguintes configurações essenciais:

#### Configuração do Banco de Dados

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aurora
DB_USERNAME=nomeBanco
DB_PASSWORD=senhaBanco
```

#### Configurações da Aplicação

```env
APP_NAME="Aurora"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

#### Configuração de Email (Necessário para redefinição de senha e notificações)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtpHost
MAIL_PORT=587
MAIL_USERNAME=seuEmail@exemplo.com
MAIL_PASSWORD=suaSenha
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@aurora.com
MAIL_FROM_NAME="${APP_NAME}"
```

#### Configuração de Idioma

A Plataforma Aurora suporta dois idiomas. Defina seu idioma padrão preferido:

```env
APP_LOCALE=pt_BR             # Options: en, pt_BR
APP_FALLBACK_LOCALE=en
```

### 4. Gerar Chave da Aplicação

```bash
php artisan key:generate
```

### 5. Configuração do Banco de Dados

Crie o banco de dados especificado em seu arquivo `.env`, depois execute as migrations e seeders:

```bash
php artisan migrate --seed
```

Este comando vai:

- Criar todas as tabelas necessárias no banco de dados
- Popular o banco de dados com dados de exemplo
- Criar uma conta padrão de Super Admin

### 6. Configuração de Armazenamento

Crie o link simbólico para armazenamento de arquivos:

```bash
php artisan storage:link
```

Isso permite que a aplicação sirva arquivos enviados (miniaturas de cursos, fotos de perfil de usuários, etc.).

### 7. Compilar Assets do Frontend

Para desenvolvimento:

```bash
npm run dev
```

Para produção:

```bash
npm run build
```

### 8. Iniciar o Servidor de Desenvolvimento

```bash
php artisan serve
```

A aplicação estará disponível em `http://localhost:8000`.

## Configuração Pós-Instalação

### Configuração do Super Admin

A Plataforma Aurora possui um sistema de permissões baseado em funções com dois tipos de administradores:

**Super Admin**

- Tem acesso e controle completo sobre todo o sistema
- Pode gerenciar todos os usuários, incluindo outros administradores
- Não pode ser rebaixado ou excluído por outros admins
- Definido por endereço de email no arquivo `.env`

**Admin Regular**

- Pode gerenciar cursos, aulas e usuários regulares
- Não pode gerenciar ou visualizar a conta do Super Admin
- Pode ser promovido ou rebaixado pelo Super Admin

#### Configurando o Super Admin

O Super Admin é identificado pelo seu endereço de email. Defina isso em seu arquivo `.env`:

```env
SUPER_ADMIN_EMAIL="admin@aurora.com"
```

Quando você executa o seeder do banco de dados, um usuário com este email será criado automaticamente como Super Admin. As credenciais padrão do seeder são:

- **Email**: admin@aurora.com

- **Senha**: password

**Aviso de Segurança**: Altere a senha do Super Admin imediatamente após o primeiro login.

### Adicionando Administradores Adicionais

Você pode promover usuários existentes ao status de administrador ou criar novas contas de admin usando o comando interativo:

```bash
php artisan aurora:admin
```

Este comando irá guiá-lo através do processo de criação de uma nova conta de administrador com prompts passo a passo.

#### Diretrizes de Senha para Administradores

Por motivos de segurança, as senhas de administrador devem:

- Ter pelo menos 20 caracteres
- Incluir letras maiúsculas e minúsculas
- Incluir números
- Incluir caracteres especiais

**Nota**: Isso consiste apenas num conselho. A senha mínima exigida para administradores equivale a 12 caracteres.

### Personalização da Marca

Após a instalação, você pode personalizar a marca da plataforma através do painel administrativo:

1. Faça login como Super Admin

2. Navegue até Aurora

3. Atualize o nome do site

4. Faça upload de uma logo personalizada

## Solução de Problemas

### Problemas Comuns

**Falha na Conexão com o Banco de Dados**

Se você ver um erro de conexão com o banco de dados, verifique:

- MySQL está em execução
- Credenciais do banco de dados no `.env` estão corretas
- O banco de dados especificado existe
- O usuário do banco de dados tem permissões adequadas

**Erros de Permissão de Armazenamento**

Se você encontrar erros de upload de arquivos:

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```
Crie o link simbólico para armazenamento de arquivos:

**Nota**: Recomenda-se criar o link simbólico para a pasta `storage/` no **prompt de comando**, com privilégios de administrador.

**Assets Não Estão Carregando**

Se os arquivos CSS/JS não estão carregando:

```bash
npm run build
php artisan optimize:clear
```

**Erros de Migration**

A Plataforma Aurora inclui nove migrations, sendo seis específicas deste projeto. As migrations são cuidadosamente ordenadas para lidar com dependências de tabelas. Se você encontrar erros de migration:

1. Certifique-se de que seu banco de dados está vazio antes de executar as migrations

2. Não modifique a ordem das migrations existentes

3. Se você precisar adicionar colunas a tabelas existentes, crie uma nova migration em vez de modificar as existentes

## Implantação em Produção

Para ambientes de produção, são necessárias etapas adicionais:

1. Defina `APP_ENV=production` e `APP_DEBUG=false` no `.env`

2. Configure um servidor web adequado (Apache/Nginx)

3. Defina permissões de arquivo apropriadas

4. Habilite HTTPS

5. Configure um banco de dados pronto para produção

6. Configure procedimentos adequados de backup

7. Configure workers de fila para jobs em segundo plano

8. Habilite cache com Redis ou Memcached

Instruções detalhadas de implantação em produção estão além do escopo deste guia. Consulte a documentação de implantação do Laravel para orientação abrangente.

## Próximos Passos

Uma vez concluída a instalação:

1. Altere a senha padrão do Super Admin

2. Configure as definições de email para funcionalidade de redefinição de senha

3. Personalize a marca da plataforma

4. Crie seu primeiro curso

5. Revise as configurações de segurança

Para informações sobre como contribuir com o projeto, consulte [CONTRIBUTE.md](CONTRIBUTE.md).