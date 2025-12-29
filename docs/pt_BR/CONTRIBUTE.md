# Contribuindo com o Aurora

Obrigado por considerar contribuir com o Aurora. Este documento fornece diretrizes e informações para ajudá-lo a contribuir de forma eficaz com este projeto.

## Sobre Este Projeto

A Plataforma Aurora é um projeto acadêmico desenvolvido como parte de um curso técnico. 

Embora aceitemos contribuições, por favor entenda que este projeto foi desenvolvido por um grupo de estudantes que ainda estão aprendendo. Os tempos de resposta podem variar, e agradecemos sua paciência.

## Começando

Antes de começar a contribuir, certifique-se de ter:

1. Lido o [Guia de Instalação](INSTALL.md) e configurado o projeto localmente com sucesso

2. Se familiarizado com a base de código existente

3. Verificado as issues existentes para ver se sua contribuição já está sendo discutida

## Formas de Contribuir

### Reportando Bugs

Se você encontrar um bug, por favor crie uma issue no GitHub com:

- Um título claro e descritivo
- Passos para reproduzir o problema
- Comportamento esperado vs. comportamento real
- Detalhes do seu ambiente (versão do PHP, versão do Laravel, SO, etc.)
- Capturas de tela, se aplicável

### Sugerindo Melhorias

Aceitamos sugestões de funcionalidades. Ao propor melhorias:

- Verifique se a funcionalidade já foi sugerida
- Explique o caso de uso e como isso beneficia os usuários
- Considere se a funcionalidade se alinha com o foco do projeto em simplicidade
- Esteja aberto à discussão sobre abordagens de implementação

### Contribuindo com Código

Agradecemos contribuições de código. Veja como começar:

1. Faça um fork do repositório

2. Crie um novo branch para sua funcionalidade ou correção de bug

3. Faça suas alterações seguindo nossos padrões de código

4. Teste suas alterações completamente

5. Envie um pull request com uma descrição clara de suas alterações

## Padrões de Código

### Padrões PHP/Laravel

Siga os padrões de código Laravel e PSR:

- Siga as convenções de nomenclatura do Laravel para controllers, models e migrations
- Escreva nomes descritivos de variáveis e funções
- Adicione comentários para lógica complexa

### Migrations de Banco de Dados

A Plataforma Aurora inclui nove migrations de banco de dados, sendo seis específicas do projeto. Essas migrations são cuidadosamente ordenadas para lidar corretamente com as dependências de tabelas.

**Regras Importantes para Migrations:**

1. **Nunca modifique migrations existentes** que já foram executadas em qualquer ambiente

2. **Nunca altere a ordem** das migrations existentes

3. **Sempre crie novas migrations** quando precisar modificar a estrutura do banco de dados

4. **Siga a convenção de nomenclatura**: utilize nomes descritivos

5. **Teste suas migrations** executando tanto os comandos `migrate` quanto `rollback`

#### Ordem e Dependências das Migrations

As migrations existentes são estruturadas para evitar erros de restrição de chave estrangeira. Ao criar novas migrations que referenciam tabelas existentes:

- Certifique-se de que sua migration é executada após as tabelas que ela referencia serem criadas

- Use restrições de chave estrangeira apropriadas com ações `onDelete` e `onUpdate` adequadas

- Teste a sequência completa de migrations a partir de um banco de dados limpo

#### Exemplo de Criação de uma Nova Migration

```bash
php artisan make:migration add_column_to_users_table
```

Sempre use nomes de migration descritivos que indiquem claramente o que a migration faz.

### Código Frontend

- Siga indentação consistente
- Mantenha o arquivo de estilos organizado
- Comente lógica JavaScript complexa
- Teste alterações de UI em diferentes tamanhos de tela

### Templates Blade

- Mantenha os templates limpos e legíveis
- Use os helpers de tradução do Laravel para todo texto voltado ao usuário

## Tradução e Localização

A Plataforma Aurora atualmente suporta dois idiomas:

- **Inglês (en)** — Idioma Padrão

- **Português Brasileiro (pt_BR)** — Idioma Secundário

### Adicionando Traduções

Se você está modificando ou adicionando funcionalidades que incluem texto voltado ao usuário:

1. Adicione chaves de tradução em todos os subdiretórios

2. Utilize o helper `trans()` para tradução

3. Mantenha os arquivos de tradução organizados por contexto

### Configuração de Idioma

O idioma do sistema é definido no arquivo `.env`:

```env
APP_LOCALE=pt_BR          # Opções atuais: en, pt_BR
APP_FALLBACK_LOCALE=en
```

Ao adicionar suporte para novo idioma:

1. Crie um novo diretório em `lang/` com o código do locale

2. Copie a estrutura de `lang/en/`

3. Traduza todas as chaves

4. Atualize a documentação para refletir o suporte ao novo idioma

## Testes

Antes de enviar sua contribuição:

1. **Testes Manuais**: Teste toda funcionalidade afetada por suas alterações

2. **Testes Cross-browser**: Certifique-se de que alterações de UI funcionam nos principais navegadores

3. **Testes de Banco de Dados**: Execute migrations e seeders em um banco de dados limpo

4. **Testes de Erro**: Teste cenários de erro e casos extremos

Embora atualmente não tenhamos testes automatizados, encorajamos os contribuidores a escrever testes se se sentirem confortáveis para isso.

## Processo de Pull Request

1. **Nomenclatura de Branch**: Use nomes de branch descritivos como `feature/course-tags` ou `bugfix/login-error`

2. **Mensagens de Commit**: Escreva mensagens de commit claras:

   - Use tempo presente ("Add feature" não "Added feature")
   - Seja descritivo, mas conciso

3. **Descrição do Pull Request**: Inclua:

   - Quais alterações foram feitas
   - Por que as alterações foram necessárias
   - Como testar as alterações
   - Capturas de tela para alterações de UI

4. **Processo de Revisão**:

   - Seja receptivo ao feedback
   - Faça as alterações solicitadas prontamente
   - Faça perguntas se não entender o feedback

## Estrutura do Projeto

Entender a estrutura do projeto ajudará você a navegar pela base de código:

```
aurora/
├── app/
│   ├── Console/              # Comandos
│   ├── Http/
│   │   ├── Controllers/      # Controllers
│   │   │   ├── Admin/
│   │   │   └── Auth/
│   │   │   └── Course/
│   │   │   └── Home/
│   │   │   └── User/
│   │   ├── Middleware/       # Middlewares
│   │   ├── Requests/         # Requests
│   │   │   ├── Admin/
│   │   │   └── Auth/
│   │   │   └── User/
│   ├── Models/               # Models
│   ├── Providers/            # Providers
│   ├── Rules/                # Rules
│   ├── Services/             # Services
│   ├── Traits/               # Traits
│   └── helpers.php           # Helpers
├── database/
│   ├── factories/            # Factories
│   └── migrations/           # Migrations
│   └── seeders/              # Seeders
├── docs/                     # Manual Aurora
│   ├── assets/
│   └── en/
│   └── pt_BR/
├── lang/                     # Arquivos de Tradução
│   ├── en/
│   └── pt_BR/
├── public/                   # Assets Públicos
├── resources/
│   ├── assets/
│   │   └── fonts/ 
│   ├── css/                  # Folhas de Estilo
│   ├── js/                   # Arquivos de Scripts
│   └── views/                # Templates Blade
│       ├── admin/
│       └── aurora/           # Componentes Reutilizáveis
│       └── auth/
│       └── courses/
│       └── home/
│       └── layouts/
│       └── user/
├── routes/                   # Rotas da Aplicação
│   ├── web/
│   │   ├── admin.php
│   │   └── auth.php
│   │   └── guest.php
│   │   └── public.php
│   └── web.php
└── screenshots/              # Screenshots do Projeto
```

## Código de Conduta

### Seja Respeitoso

- Trate todos os contribuidores com respeito
- Seja construtivo no feedback
- Aceite que todos estamos aprendendo
- Lembre-se de que o inglês pode não ser o primeiro idioma de todos

### Seja Paciente

- Os tempos de resposta podem variar
- Nem todas as sugestões podem ser implementadas
- Algumas discussões podem levar tempo para chegar a um consenso

## Licença

Ao contribuir com a Plataforma Aurora, você concorda que suas contribuições serão licenciadas sob a **Licença MIT**.

## Adicional

**Lembre-se**: Este projeto valoriza simplicidade e manutenibilidade. Em caso de dúvida, escolha a solução mais simples que seja mais fácil para os outros entenderem e manterem.