<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perguntas Frequentes - Saber ON</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #0f0f0f;
            color: white;
            min-height: 100vh;
        }

        /* Header */
        .header {
            background-color: #000000;
            padding: 1rem 2rem;
            border-bottom: 1px solid #333;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #60a5fa;
        }

        .logo-badge {
            background: #3b82f6;
            color: #fff;
            padding: 0.25rem 0.5rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Navigation */
        .nav {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-item {
            color: #9ca3af;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
            padding: 0.5rem 0;
        }

        .nav-item:hover {
            color: white;
        }

        .nav-item.active {
            color: #60a5fa;
            border-bottom: 2px solid #60a5fa;
        }

        /* Header Actions */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .icon-btn {
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.375rem;
            transition: color 0.2s;
            font-size: 1.125rem;
        }

        .icon-btn:hover {
            color: white;
        }

        .user-btn {
            background: #1a1a1a;
            border: 1px solid #333;
            color: #fff;
            padding: 0.5rem 0.75rem;
            border-radius: 999px;
            display: flex;
            gap: 0.5rem;
            align-items: center;
            cursor: pointer;
        }

        .user-menu {
            position: absolute;
            right: 0;
            top: 100%;
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 0.5rem;
            min-width: 280px;
            display: none;
            box-shadow: 0 10px 25px rgba(0,0,0,.3);
            z-index: 1000;
        }

        .user-menu.active {
            display: block;
        }

        .user-menu a {
            display: block;
            padding: 1rem 1.25rem;
            color: #fff;
            text-decoration: none;
            border-bottom: 1px solid #2a2a2a;
        }

        .user-menu a:hover {
            background: #2a2a2a;
        }

        .user-menu a:last-child {
            border-bottom: none;
        }

        /* Main Content */
        .main-content {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 2rem;
            text-align: center;
        }

        /* FAQ Section */
        .faq-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .faq-item {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 0.5rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .faq-question {
            background: #374151;
            color: #e5e7eb;
            padding: 1rem 1.5rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1rem;
            font-weight: 500;
            transition: background-color 0.2s;
        }

        .faq-question:hover {
            background: #4b5563;
        }

        .faq-question.active {
            background: #4b5563;
        }

        .faq-icon {
            transition: transform 0.3s ease;
            color: #9ca3af;
        }

        .faq-question.active .faq-icon {
            transform: rotate(180deg);
        }

        .faq-answer {
            background: #1a1a1a;
            color: #e5e7eb;
            padding: 0 1.5rem;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            line-height: 1.6;
        }

        .faq-answer.active {
            padding: 1rem 1.5rem;
            max-height: 500px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }

            .nav {
                gap: 1rem;
            }

            .main-content {
                padding: 1rem;
            }

            .faq-question {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
            }

            .faq-answer {
                padding: 0 1rem;
            }

            .faq-answer.active {
                padding: 0.75rem 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo-section">
                <span class="logo">Saber</span>
                <div class="logo-badge">ON</div>
            </div>
            
            <nav class="nav">
                <a href="area-aluno.php" class="nav-item">Início</a>
                <a href="tour-plataforma.php" class="nav-item">Tour pela Plataforma</a>
                <a href="#" class="nav-item active">Perguntas Frequentes</a>
                <a href="#" class="nav-item">Suporte</a>
            </nav>
            
            <div class="header-actions">
                <button class="icon-btn"><i class="fas fa-search"></i></button>
                <button class="icon-btn"><i class="fas fa-bell"></i></button>
                <div class="user-dropdown" style="position: relative;">
                    <button id="userBtn" class="user-btn">
                        <i class="fas fa-user"></i>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div id="userMenu" class="user-menu">
                        <a href="dashboard.php">Área Administrativa</a>
                        <a href="usuario-detalhes.php?id=<?= (int)($_SESSION['user_id'] ?? 0) ?>">Meu Perfil</a>
                        <a href="#">Configurações</a>
                        <a href="logout.php">Sair</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <h1 class="page-title">Perguntas Frequentes</h1>
        
        <div class="faq-container">
            <!-- FAQ Item 1 -->
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>O que é o Saber On?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>O Saber On é uma divisão especializada em cursos On-line do Centro de Ensino Saber, uma marca registrada do Grupo Saber. Por meio de uma plataforma Premium, são oferecidos cursos nas áreas de Gestão, Vendas, Negócios, Comunicação, Finanças Pessoais, Marketing, Jurídico, Contábil, entre outras.</p>
                    <p>O objetivo é promover o desenvolvimento pessoal e profissional por meio de cursos exclusivos, através de uma metodologia inovadora e recursos modernos, para oferecer a melhor experiência de ensino.</p>
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>Qual é a metodologia pedagógica das aulas?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>O aprendizado ocorre através de um formato inovador e exclusivo e carrega em sua metodologia o conceito de "Edutainment", um cruzamento entre a Educação e o Entretenimento.</p>
                    <p>Baseado no aprendizado em terceira pessoa, as aulas são em formato Videocast 100% on-line, no qual os conteúdos são abordados por meio de bate-papo com apresentador e especialista, que traz exemplos práticos de vivência de mercado, para que os temas possam ser aprofundados em uma conversa leve e interativa.</p>
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>É possível estudar pelo celular?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Sim, nossa plataforma carrega o layout Premium, adaptado para os dispositivos móveis, inclusive com extensão de aplicativo para área inicial.</p>
                    <p>O exclusivo conceito pedagógico "Eddutainment" também é preparado para que você possa aprender apenas com o áudio, quando não puder utilizar os recursos visuais, sendo muito útil para estudar enquanto você desenvolve outra atividade, como numa caminhada, trabalho ou viagem, por exemplo.</p>
                    <p>Para instalação, basta acessar o login da plataforma pelo navegador do seu celular, clicar no pop-up "Adicionar o app à tela inicial" e seguir as instruções.</p>
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>Qual é a duração dos cursos do Saber On?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Os cursos do Saber On têm duração variada, de acordo com o tema abordado. Para conferir a carga horária de cada um, verifique a Apresentação do Curso.</p>
                </div>
            </div>

            <!-- FAQ Item 5 -->
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>Posso fazer mais de um curso ao mesmo tempo?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Sim, cada curso tem um andamento próprio, independente de outros. Você pode fazer quantos cursos desejar ao mesmo tempo.</p>
                </div>
            </div>

            <!-- FAQ Item 6 -->
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>Há algum prazo máximo para concluir meus cursos?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Sim, o prazo é determinado de acordo com a contratação, sendo contado a partir do momento da compra.</p>
                </div>
            </div>

            <!-- FAQ Item 7 -->
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>Qual a idade e escolaridade mínima exigida para fazer os cursos?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Não há exigência de idade nem escolaridade mínima para participar dos cursos, mas é necessário ter acima de 18 anos completos para adquiri-los.</p>
                </div>
            </div>

            <!-- FAQ Item 8 -->
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>É necessário realizar provas para concluir o curso?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Sim. Ao finalizar o curso você passa por uma avaliação objetiva de 10 questões, sendo necessário atingir no mínimo 70% para aprovação. Você pode refazer a avaliação quantas vezes forem necessárias, até obtenção da nota mínima.</p>
                </div>
            </div>

            <!-- FAQ Item 9 -->
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>Ao final do curso, recebo certificado?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Sim. Após concluir 100% das atividades do curso e ser aprovado na avaliação, você pode gerar sua certificação, que é liberada em formato PDF e também possui layout Premium.</p>
                </div>
            </div>

            <!-- FAQ Item 10 -->
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>O certificado é válido em todo o Brasil?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Sim. Os cursos livres, também chamados de cursos de qualificação ou profissionalizantes, estão de acordo com o Artigo 42 da Lei nº 9.394/1996, a conhecida Lei das Diretrizes e Bases da Educação, modalidade esta que tem a finalidade de desenvolver habilidades específicas, estando livres e desassociados de órgãos reguladores. Sendo assim, sua certificação é válida em todo Brasil, podendo ser utilizada como curso extracurricular em universidades ou empresas.</p>
                </div>
            </div>

            <!-- FAQ Item 11 -->
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>Como é o cálculo de carga horária dos cursos?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>A composição da carga horária é distribuída pelas atividades que formam o curso e organiza-se da seguinte forma:</p>
                    <p><strong>Vídeo conceitual:</strong> O tempo inclui o período para assistir às aulas e efetuar pesquisas sobre o tema abordado, sendo disponibilizados 5 minutos de pesquisa, a cada 10 minutos de vídeo conceitual.</p>
                    <p><strong>E-book:</strong> O tempo estimado para leitura do e-book é de 3 minutos por página, o que engloba a leitura e compreensão do conteúdo. Além disso, o aluno deve realizar os estudos da bibliografia complementar sugerida, com a carga horária estabelecida de 8 horas.</p>
                    <p><strong>Avaliação:</strong> Para que o aluno seja aprovado no curso, é necessário que tenha o número de acertos igual ou maior a 70% das questões. O tempo estimado para realização dessa atividade é de 2 horas, tendo em vista a revisão do conteúdo abordado.</p>
                    <p>Como uma hora/aula é determinada a cada 45 minutos ao invés dos 60 minutos da hora/relógio, para gerar a certificação, as instituições de ensino devem aplicar fórmula para transformar esta quantidade, adicionando 33% do total das horas/relógio.</p>
                    <p>Por exemplo, se o curso tem duração de 10 horas/relógio, aplicando a fórmula adicional de 33% neste resultado, a certificação terá 14 horas/aula, já com o arredondamento.</p>
                </div>
            </div>

            <!-- FAQ Item 12 -->
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>A compra de um curso pode ser realizada em qualquer horário?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Sim. A compra pode ser efetuada a qualquer momento, pois trata-se de uma loja virtual que funciona 24 horas, sete dias por semana.</p>
                </div>
            </div>

            <!-- FAQ Item 13 -->
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>Quais formas de pagamentos são aceitas?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>É possível pagar à vista com Pix ou boleto bancário, ou parcelado no cartão de crédito, com juros da operadora. Nosso gateway de pagamento é seguro, fácil, descomplicado e automatizado. A liberação do conteúdo é instantânea (exceto boleto, que aguarda a confirmação bancária).</p>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Funcionalidade do menu do usuário
        const userBtn = document.getElementById('userBtn');
        const userMenu = document.getElementById('userMenu');
        
        if (userBtn && userMenu) {
            userBtn.addEventListener('click', () => {
                userMenu.classList.toggle('active');
            });
            
            document.addEventListener('click', e => {
                if (!e.target.closest('.user-dropdown')) {
                    userMenu.classList.remove('active');
                }
            });
        }

        // Funcionalidade do FAQ
        function toggleFAQ(element) {
            const faqItem = element.parentElement;
            const answer = faqItem.querySelector('.faq-answer');
            const isActive = element.classList.contains('active');

            // Fechar todas as outras perguntas
            document.querySelectorAll('.faq-question').forEach(q => {
                q.classList.remove('active');
            });
            document.querySelectorAll('.faq-answer').forEach(a => {
                a.classList.remove('active');
            });

            // Abrir/fechar a pergunta clicada
            if (!isActive) {
                element.classList.add('active');
                answer.classList.add('active');
            }
        }

        // Adicionar animação suave ao scroll
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.faq-item');
            
            faqItems.forEach(item => {
                item.addEventListener('click', function() {
                    // Scroll suave para a pergunta clicada
                    setTimeout(() => {
                        this.scrollIntoView({
                            behavior: 'smooth',
                            block: 'nearest'
                        });
                    }, 100);
                });
            });
        });
    </script>
</body>
</html>
