<?php

return [

    'admin' => [
        
        'aurora' => [

            'edit' => [
                'title' => 'Gerenciamento da Plataforma',
                'general-settings' => 'Configurações Gerais',
                'platform-name' => 'Nome da Plataforma',
                'platform-name-help' => 'Este nome aparecerá na aba do navegador e em outros locais do site.',
                'platform-logo' => 'Logo da Plataforma',
                'platform-logo-help' => 'Recomendado: .PNG ou .SVG com fundo transparente, Máx. 2MB.',
                'logo-preview' => 'Pré-Visualização do Logo',
            ],

        ],

        'courses' => [

            'index' => [

                'title' => 'Gerenciamento de Cursos',

                'table' => [
                    'id' => 'ID',
                    'thumbnail' => 'Miniatura',
                    'title' => 'Título',
                    'lessons' => 'Aulas',
                    'status' => 'Status',
                    'actions' => 'Ações',
                    'published' => 'Publicado',
                    'unpublished' => 'Não Publicado',
                    'delete-confirm' => 'Tem certeza que deseja deletar este curso e todas as suas aulas? Esta ação é irreversível.',
                    'no-courses-search' => 'Nenhum Curso Encontrado Para a Busca: ":search".',
                    'no-courses-yet' => 'Nenhum Curso Adicionado Ainda.',
                ],

            ],

            'create' => [
                'title' => 'Adicionar Curso',
            ],

            'edit' => [
                'title' => 'Editar Curso',
            ],

            'show' => [
                'title' => 'Visualizar Curso',
                'subtitle' => 'Gerencie os detalhes e aulas deste curso.',
                'course-lessons' => 'Aulas do Curso',
                'no-lessons' => 'Nenhuma aula adicionada a este curso ainda.',
                'drag-drop-info' => 'Arraste e solte as aulas para reordená-las.',
                'delete-lesson-confirm' => 'Tem certeza que deseja deletar esta aula?',
                'total-lessons' => 'Total de Aulas',
            ],

            'partials' => [

                'form' => [
                    'title' => 'Título do Curso',
                    'slug' => 'Identificador',
                    'slug-help' => 'Define o endereço do curso na URL.',
                    'slug-warning' => 'Este curso tem alunos matriculados. Alterar o slug quebrará links existentes.',
                    'description' => 'Descrição',
                    'published' => 'Publicado',
                    'label-yes' => 'Sim',
                    'published-help' => 'Se marcado, o curso ficará visível para os estudantes.',
                    'label-thumbnail' => 'Miniatura',
                    'thumbnail-preview' => 'Pré-visualização da Miniatura',
                ],

            ],

        ],

        'lessons' => [

            'create' => [
                'title' => 'Adicionar Aula',
            ],

            'edit' => [
                'title' => 'Editar Aula',
            ],

            'partials' => [

                'form' => [
                    'title' => 'Título',
                    'type' => 'Tipo',
                    'text' => 'Texto',
                    'video' => 'Vídeo',
                    'text-content' => 'Conteúdo de Texto',
                    'label-thumbnail' => 'Miniatura',
                    'thumbnail-preview' => 'Thumbnail Preview',
                    'origin' => 'Origem',
                    'file' => 'Arquivo',
                    'url' => 'URL',
                    'video-file' => 'Arquivo de Vídeo',
                    'replace-video' => 'Substituir Vídeo',
                    'current-video' => 'Vídeo Atual',
                    'video-url' => 'URL do Vídeo',
                ],

            ],

        ],

        'users' => [

            'index' => [
                'title' => 'Gerenciamento de Usuários',
                'filter-role' => 'Filtrar por Cargo',
                'all-users' => 'Todos os Usuários',
                'admin' => 'Administrador',
                'student' => 'Estudante',
                'picture' => 'Foto',
                'name' => 'Nome',
                'username' => 'Nome de Usuário',
                'email' => 'E-Mail',
                'role' => 'Cargo',
                'registration-date' => 'Data de Cadastro',
                'actions' => 'Ações',
                'you' => 'Você',
                'no-permission' => 'Sem Permissão',
                'no-users-found' => 'Nenhum usuário encontrado com os filtros aplicados.',
            ],

        ],

        'dashboard' => [
            'title' => 'Painel Administrativo',
        ],

    ],

    'about' => [

        'title' => 'Sobre',
        
        'hero-heading' => 'Plataforma Aurora',
        'hero-description' => 'Um Sistema de Gerenciamento de Aprendizado — LMS — open-source desenvolvido como projeto de curso técnico, agora disponível para qualquer pessoa usar e aprender.',
        
        'origin' => [
            'title' => 'Nascido do Aprendizado',
            'description' => 'A Plataforma Aurora começou como um projeto de curso técnico focado em desenvolvimento web com Laravel. O que começou como um exercício acadêmico evoluiu para um LMS totalmente funcional que demonstra arquitetura limpa e práticas modernas de desenvolvimento. Embora originalmente educacional por natureza, a plataforma está pronta para produção e pode servir como base para treinamento corporativo ou iniciativas educacionais.',
        ],
        
        'technical' => [
            'title' => 'Construído para Simplicidade',
            'description' => 'Desenvolvido com tecnologias modernas, o Aurora enfatiza código manutenível ao invés de complexidade. Cada componente é projetado para ser compreendido e modificado, tornando-o um excelente recurso para aprendizado ou customização.',
        ],
        
        'team' => [
            'title' => 'Conheça a Equipe',
            'subtitle' => 'Os Desenvolvedores Por Trás da Plataforma Aurora.',
        ],
        
        'getting-started' => [
            'title' => 'Iniciando',
            'description' => 'Pronto para explorar o código ou implantar sua própria instância? Nossa documentação cobre tudo, desde instalação até diretrizes de contribuição.',
        ],
    ],

    'certificate' => [
    
        'verify' => [
            'title' => 'Verificar Certificado',
            'heading' => 'Verificar Autenticidade',
            'description' => 'Digite o código único do certificado para validar sua autenticidade.',
            'code-label' => 'Código do Certificado',
            'code-placeholder' => 'Digite o código do certificado',
            'button' => 'Verificar',
            'valid-certificate' => 'Certificado Válido!',
            'issued-to' => 'Este certificado foi emitido para:',
            'for-completion' => 'Pela conclusão do curso:',
            'issued-on' => 'Emitido em',
            'invalid-certificate' => 'Certificado Inválido',
            'required-field' => 'Campo Obrigatório',
        ],

    ],

    'courses' => [

        'index' => [
            'title' => 'Cursos',
            'heading' => 'Cursos',
        ],

        'show' => [
            'title' => 'Detalhes do Curso',
            'learning' => 'O Que Você Vai Aprender',
            'no-description' => 'Nenhuma descrição foi adicionada a este curso.',
            'curriculum' => 'Este curso ainda não possui um currículo.',
            'continue-learning-label' => 'Continuar aprendendo :course',
            'no-classes-yet' => 'Este curso ainda não possui aulas.',
            'unenroll' => 'Desmatricular-se',
            'unenroll-confirm' => 'Tem certeza que deseja cancelar a matrícula neste curso? Todo o seu progresso será perdido.',
            'unenroll-label' => 'Cancelar matrícula em :course',
            'enroll' => 'Matricular-se',
            'enroll-label' => 'Matricular-se em :course',
            'classes' => 'Aulas',
        ],

        'player' => [
            'title' => 'Reprodutor de Aulas',
            'sidebar-label' => 'Aulas do Curso',
            'mark-incomplete' => 'Desmarcar Como Concluída',
            'mark-complete' => 'Marcar Como Concluída',
            'video-player' => 'Reprodutor de vídeo de :lesson',
            'video-not-supported' => 'Seu navegador não suporta reprodução de vídeo.',
            'video-title' => 'Vídeo: :lesson',
            'content-unavailable' => 'Conteúdo Indisponível.',
            'previous-lesson' => 'Aula Anterior: :lesson',
            'next-lesson' => 'Próxima Aula: :lesson',
            'previous' => 'Anterior',
            'next' => 'Próxima',
        ],

        'partials' => [

            'card' => [
                'classes' => 'Aulas',
                'details' => 'Detalhes',
                'no-courses-found' => 'Nenhum Curso Encontrado',
                'no-results-for' => 'Nenhum resultado encontrado para a busca:',
                'try-adjusting' => 'Tente ajustar seus filtros de busca ou',
                'no-description' => 'Nenhuma descrição foi adicionada a este curso.',
                'clear-search' => 'limpar a busca',
                'to-see-all' => 'para ver todos os cursos.',
                'no-courses-available' => 'Nenhum Curso Disponível',
                'check-back-soon' => 'Nenhum curso foi publicado ainda. Volte em breve!',
            ],

            'sidebar' => [
                'back-to-dashboard' => 'Voltar ao painel',
                'progress-section' => 'Progresso do curso',
                'progress' => 'Progresso',
                'progress-percentage' => 'Progresso: :percentage por cento',
                'course-progress' => 'Progresso de :course: :percentage por cento',
                'lessons-list' => 'Aulas do curso',
                'course-lessons' => 'Aulas',
                'lesson-link' => ':lesson - :status - :type',
                'completed' => 'Concluída',
                'not-completed' => 'Não concluída',
                'current' => 'Aula atual',
                'not-started' => 'Não iniciada',
                'video' => 'Vídeo',
                'text' => 'Texto',
            ],

        ],

    ],

    'dashboard' => [
        'title' => 'Seu Painel',
        'profile-picture-alt' => 'Foto de Perfil de :name',
        'edit-profile-title' => 'Editar Perfil',
        'admin-panel-title' => 'Acessar Painel Administrativo',
        'my-courses-title' => 'Meus Cursos',
        'no-enrollments' => 'Você ainda não está matriculado em nenhum curso.',
        'completed-on' => 'Concluído em',
        'progress-percentage' => ':percentage% Concluído',
        'progress-label' => 'Progresso em :course: :percentage%',
        'continue-course' => 'Continuar :course',
        'no-lessons-available' => 'Este curso ainda não possui aulas disponíveis.',
        'download-certificate' => 'Baixar certificado de :course',
    ],

    'forgot' => [
        'title' => 'Esqueci a Senha',
        'heading' => 'Esqueci a Senha',
        'description' => 'Sem problemas. Insira seu endereço de email e enviaremos um link para criar uma nova senha.',
        'email' => 'E-Mail',
        'button' => 'Enviar',
        'login' => 'Entrar',
    ],

    'home' => [

        'title' => 'Home',

        'guest' => [

            'hero-heading' => 'Bem-Vindo(a) à :site_name',
            'hero-description' => 'Uma plataforma de cursos gratuita e open-source. Comece sua jornada de aprendizado hoje mesmo!',
            'create-account' => 'Criar Conta',
            
            'for-businesses-title' => 'Para Empresas',
            'for-businesses-description' => 'Treine sua equipe com uma plataforma auto-hospedada. Cursos personalizados, sem mensalidades, controle total.',

            'for-developers-title' => 'Para Desenvolvedores',
            'for-developers-description' => 'Base de código Laravel completa e documentada. Open-source, customizável, pronta para ser adaptada às suas necessidades.',
            
            'featured-courses-title' => 'Cursos em Destaque',
            'no-courses-heading' => 'Nenhum curso foi publicado ainda.',
            'no-courses-description' => 'Bem-vindo à sua plataforma de cursos! Faça login como administrador para começar a criar e publicar seus cursos.',

        ],

        'user' => [

            'greeting' => 'Olá, Estudante!',
            'continue-watching-prompt' => 'Continue de onde você parou!',
            'continue-watching-title' => 'Continue Aprendendo: :course',
            'continue-watching-description' => 'Retorne à aula e continue sua jornada de aprendizado.',

            'not-enrolled' => 'Você não está matriculado em nenhum curso: explore os cursos disponíveis e comece a aprender.',
            
            'my-courses-title' => 'Meus Cursos',
            'not-enrolled-any' => 'Você ainda não está matriculado em nenhum curso.',
            'progress-label' => 'Progresso',
            'no-lessons-available' => 'Este curso ainda não possui aulas disponíveis.',
            
            'discover-title' => 'Descubra Novos Cursos',
            'all-enrolled' => 'Você está matriculado em todos os cursos disponíveis.',
            'no-published-courses' => 'Nenhum curso foi publicado ainda. Volte em breve!',
        ],

    ],

    'login' => [
        'title' => 'Login',
        'heading' => 'Entrar',
        'email' => 'E-Mail',
        'password' => 'Senha',
        'forgot' => 'Esqueci a Senha',
        'button' => 'Entrar',
        'register' => 'Cadastrar',
    ],

    'profile' => [
        'title' => 'Editar Perfil',
        'back-to-dashboard' => 'Voltar ao Painel',
        'profile-picture-alt' => 'Foto de perfil de :name',
        'profile-section' => 'Perfil',
        'name' => 'Nome',
        'username' => 'Nome de Usuário',
        'email' => 'E-Mail',
        'picture' => 'Foto de Perfil',
        'picture-preview-alt' => 'Pré-visualização da foto',
        'picture-help' => 'Formatos aceitos: JPG, PNG, WebP. Máximo 2MB.',
        'password-section' => 'Senha',
        'current-password' => 'Senha Atual',
        'new-password' => 'Nova Senha',
        'confirm-password' => 'Confirmar Senha',
        'password-requirements' => 'Mínimo de 8 caracteres.',
        'account-section' => 'Conta',
        'danger-zone' => 'Zona de Perigo',
        'delete-warning' => 'Uma vez que sua conta for excluída, todos os seus recursos e dados serão permanentemente removidos.',
        'delete-confirm-title' => 'Tem certeza?',
        'delete-confirm-text' => 'Esta ação não pode ser desfeita. Digite sua senha para confirmar.',
        'password' => 'Senha',
    ],

    'register' => [
        'title' => 'Cadastro',
        'heading' => 'Cadastrar',
        'name' => 'Nome',
        'email' => 'E-Mail',
        'password' => 'Senha',
        'confirm' => 'Confirmar Senha',
        'button' => 'Cadastrar',
        'login' => 'Entrar',
    ],

    'reset' => [
        'title' => 'Redefinir Senha',
        'heading' => 'Redefinir Senha',
        'email' => 'E-Mail',
        'password' => 'Nova Senha',
        'confirm' => 'Confirmar Senha',
        'button' => 'Redefinir Senha',
    ],

];