<p align="center">
  <img src="docs/assets/logo/aurora-logo-white.png" alt="Aurora Logo" width="240">
</p>

<p align="center">
  Um Sistema de Gerenciamento de Aprendizado — LMS — open-source desenvolvido com Laravel.
</p>

<p align="center">
  <a href="#sobre-o-aurora"> Sobre </a> ▪
  <a href="#funcionalidades"> Funcionalidades </a> ▪
  <a href="#tecnologias"> Tecnologias </a> ▪
  <a href="#instalação"> Instalação </a> ▪
  <a href="#uso"> Uso </a> ▪
  <a href="#contribuindo"> Contribuindo </a> ▪
  <a href="#licença"> Licença </a>
</p>

<p align="center">
  <a href="README.md"> Read in English </a>
</p>

## Sobre o Aurora

A Plataforma Aurora é um Sistema de Gestão de Aprendizagem — LMS — auto-hospedável, construído com Laravel como um projeto acadêmico. Foi desenvolvido por um grupo de estudantes como nosso projeto final, focando nos recursos essenciais de um LMS.

**O Que o Aurora Oferece**: O ciclo fundamental do aprendizado online: administradores podem criar cursos e organizar aulas, usuários podem se matricular e acompanhar seu progresso, e o sistema gera certificados após a conclusão do curso. Inclui controle de acesso baseado em funções (RBAC), personalização da marca da plataforma e suporte bilíngue.

**Casos de Uso Ideais**:

- Pequenas e médias empresas implementando programas básicos de treinamento de funcionários;

- Criadores de cursos individuais lançando conteúdo educacional;

- Instituições de ensino com necessidades diretas de entrega de cursos;

- Desenvolvedores buscando uma base de código Laravel para aprender ou usar como base;

- Entidades que precisam de uma fundação personalizável para seus requisitos específicos de LMS.

**Escopo do Projeto**: Este é um **LMS Fundamental** — ele lida com os fluxos de trabalho principais de gestão de aprendizagem de forma eficaz, mas não inclui recursos corporativos avançados como análises detalhadas — analytics —, ferramentas de avaliação ou relatórios complexos. O painel administrativo inclui um espaço reservado para futura implementação de análises; ferramentas de avaliamento — exames — estavam planejadas, mas se encontram atualmente fora do escopo.

**Fundação Técnica**: A base de código enfatiza a manutenibilidade e busca seguir as melhores práticas do Laravel. Todos os arquivos foram criados especificamente para este projeto, facilitando o entendimento da arquitetura completa do sistema sem a necessidade de navegar por código legado ou abstrações desnecessárias.

**Código Aberto**: Embora criado originalmente como um exercício acadêmico, o Aurora é compartilhado sob a licença MIT. Isso significa que você pode usar livremente, modificar e implantar — comercialmente ou não. O projeto serve tanto como um sistema funcional quanto como um recurso de aprendizado para entender a arquitetura de um LMS.

**Status Atual**: O Aurora é funcional e pode ser implantado para uso em produção em contextos apropriados. Melhorias futuras são possíveis, mas não garantidas.

## Funcionalidades

**Gerenciamento de Cursos**

- Criar e organizar cursos com múltiplas aulas
- Suporte para aulas em vídeo (upload ou embed de plataformas como YouTube)
- Conteúdo de aula baseado em texto
- Ordenação e organização de aulas

**Sistema de Usuários**

- Registro e autenticação de usuários
- Funcionalidade de redefinição de senha
- Controle de acesso baseado em cargos
- Gerenciamento de perfil de usuário

**Experiência de Aprendizado**

- Sistema de matrícula em cursos
- Acompanhamento de progresso por curso
- Marcar aulas como concluídas
- Geração de certificado ao completar o curso

**Administração**

- Painel administrativo para gerenciar cursos, aulas e usuários
- Personalização de marca da plataforma (logo e nome do site)
- Gerenciamento de usuários com atribuição de funções
- Função de Super Admin para gerenciar outros administradores

## Tecnologias

**Frontend**

- Blade Template
- Bootstrap 5
- Vite
- JavaScript

**Backend**

- PHP 8.2+
- Laravel 12
- MySQL

## Instalação

#### Requisitos

- PHP 8.2 ou Superior
- Composer
- NodeJS 18+ e NPM
- MySQL 8.0+

#### Configurando

1. Clone o repositório:

```bash
git clone https://github.com/samucarsilva/aurora.git

cd aurora
```

2. Instale as dependências PHP:

```bash
composer install
```

3. Instale as dependências JS:

```bash
npm install
```

4. Crie seu arquivo de ambiente:

```bash
cp .env.example .env
```

5. Configure seu arquivo `.env` com suas credenciais de banco de dados:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=database
DB_USERNAME=username
DB_PASSWORD=password
```

6. Gere a chave do aplicativo:

```bash
php artisan key:generate
```

7. Execute as migrations e popule o banco de dados:

```bash
php artisan migrate --seed
```

8. Crie o link simbólico para storage:

```bash
php artisan storage:link
```

9. Compile os assets do fron-tend:

```bash
npm run build
```

10. Inicie o servidor de desenvolvimento:
```bash
php artisan serve
```

#### Credenciais de Admin

Após popular o banco, você pode fazer login com:

- **Email**: Verifique o seeder para as credenciais padrão de admin

- **Senha**: Verifique o seeder para as credenciais padrão de admin

**Importante**: Altere estas credenciais imediatamente após o primeiro login.

## Uso

Instruções detalhadas de uso podem ser encontradas no [manual de instalação](docs/pt_BR/INSTALL.md).

**Nota**: Este é um projeto acadêmico. Embora funcional, pode não estar pronto para produção em ambientes corporativos de alto tráfego sem endurecimento adicional de segurança e otimização.

## Contribuindo

Este projeto foi criado como exercício acadêmico, mas contribuições são bem-vindas. Se você encontrar bugs ou quiser sugerir melhorias, sinta-se à vontade para abrir uma issue ou enviar um **pull request**.

Observe que os tempos de resposta podem variar.

## Licença

Este projeto está licenciado sob a **Licença MIT** — veja o arquivo [LICENSE](LICENSE.md) para detalhes.