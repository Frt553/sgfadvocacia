<?php
/**
 * =====================================================
 * SGF ADVOGADOS
 * Formulário de Contato PHP
 * =====================================================
 */

// Configurações de e-mail
$destinatario = "contato@sgfadvogados.com.br";
$assunto_padrao = "Novo contato pelo site - SGF Advogados";

// Variáveis de resposta
$mensagem_status = "";
$tipo_status = "";

// Processar formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coletar e sanitizar dados
    $nome = isset($_POST['nome']) ? htmlspecialchars(trim($_POST['nome'])) : '';
    $telefone = isset($_POST['telefone']) ? htmlspecialchars(trim($_POST['telefone'])) : '';
    $email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $area = isset($_POST['area']) ? htmlspecialchars(trim($_POST['area'])) : '';
    $mensagem = isset($_POST['mensagem']) ? htmlspecialchars(trim($_POST['mensagem'])) : '';
    
    // Validar campos obrigatórios
    $erros = [];
    
    if (empty($nome)) {
        $erros[] = "O nome é obrigatório.";
    }
    
    if (empty($telefone)) {
        $erros[] = "O telefone é obrigatório.";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "O e-mail é obrigatório e deve ser válido.";
    }
    
    if (empty($area)) {
        $erros[] = "A área de interesse é obrigatória.";
    }
    
    if (empty($mensagem)) {
        $erros[] = "A mensagem é obrigatória.";
    }
    
    // Se não houver erros, enviar e-mail
    if (empty($erros)) {
        // Mapear área para texto
        $areas = [
            'sucessorio' => 'Direito Sucessório',
            'empresarial' => 'Direito Empresarial',
            'imobiliario' => 'Direito Imobiliário',
            'consumidor' => 'Direito do Consumidor',
            'familia' => 'Direito de Família',
            'outro' => 'Outro'
        ];
        
        $area_texto = isset($areas[$area]) ? $areas[$area] : $area;
        
        // Montar corpo do e-mail
        $corpo = "Novo contato recebido pelo site:\n\n";
        $corpo .= "Nome: {$nome}\n";
        $corpo .= "Telefone: {$telefone}\n";
        $corpo .= "E-mail: {$email}\n";
        $corpo .= "Área de Interesse: {$area_texto}\n\n";
        $corpo .= "Mensagem:\n{$mensagem}\n\n";
        $corpo .= "---\n";
        $corpo .= "Enviado em: " . date('d/m/Y H:i:s') . "\n";
        $corpo .= "IP: " . $_SERVER['REMOTE_ADDR'] . "\n";
        
        // Cabeçalhos do e-mail
        $headers = "From: {$nome} <{$email}>\r\n";
        $headers .= "Reply-To: {$email}\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        
        // Tentar enviar e-mail
        if (mail($destinatario, $assunto_padrao, $corpo, $headers)) {
            $mensagem_status = "Mensagem enviada com sucesso! Entraremos em contato em breve.";
            $tipo_status = "sucesso";
            
            // Limpar campos após envio
            $nome = $telefone = $email = $area = $mensagem = '';
        } else {
            $mensagem_status = "Erro ao enviar mensagem. Por favor, tente novamente ou entre em contato pelo WhatsApp.";
            $tipo_status = "erro";
        }
    } else {
        $mensagem_status = implode(" ", $erros);
        $tipo_status = "erro";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato | SGF Advogados - Belo Horizonte</title>
    <meta name="description" content="Entre em contato com o escritório SGF Advogados. Atendimento em Belo Horizonte e online para todo o Brasil.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.sgfadvogados.com.br/contato.php">
    
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.sgfadvogados.com.br/contato.php">
    <meta property="og:title" content="Contato | SGF Advogados">
    <meta property="og:description" content="Entre em contato conosco. Atendimento em Belo Horizonte e online.">
    <meta property="og:image" content="https://www.sgfadvogados.com.br/assets/img/logo/logo-principal.png">
    
    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/logo/logo-reduzida.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
    <header class="header header-interno" id="header">
        <div class="container header-container">
            <a href="index.html" class="logo">
                <img src="assets/img/logo/logo-principal.png" alt="SGF Advogados">
            </a>
            <nav class="nav-desktop">
                <a href="index.html#sobre" class="nav-link">Sobre</a>
                <a href="index.html#areas" class="nav-link">Áreas de Atuação</a>
                <a href="index.html#diferenciais" class="nav-link">Diferenciais</a>
                <a href="index.html#contato" class="nav-link">Contato</a>
                <a href="https://wa.me/553191171600" class="btn btn-primario nav-cta" target="_blank">WhatsApp</a>
            </nav>
            <button class="menu-toggle" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
        <nav class="nav-mobile">
            <a href="index.html#sobre" class="nav-link">Sobre</a>
            <a href="index.html#areas" class="nav-link">Áreas de Atuação</a>
            <a href="index.html#diferenciais" class="nav-link">Diferenciais</a>
            <a href="index.html#contato" class="nav-link">Contato</a>
            <a href="https://wa.me/553191171600" class="btn btn-primario" target="_blank">Falar no WhatsApp</a>
        </nav>
    </header>

    <section class="hero-interno">
        <div class="hero-interno-conteudo">
            <p class="hero-pretitulo">Fale Conosco</p>
            <h1>Entre em <span class="dourado">Contato</span></h1>
            <div class="linha-dourada centro"></div>
            <p>Estamos prontos para ajudar você. Entre em contato e agende sua consulta.</p>
        </div>
    </section>

    <section class="area-conteudo">
        <div class="container area-conteudo-grid">
            <div class="area-texto">
                <h2>Informações de Contato</h2>
                <div class="linha-dourada"></div>
                
                <div class="contato-detalhes" style="margin-top: 2rem;">
                    <div class="contato-item">
                        <div class="contato-icone">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <div class="contato-texto">
                            <strong>WhatsApp</strong>
                            <a href="https://wa.me/553191171600" target="_blank">+55 31 9117-1600</a>
                        </div>
                    </div>
                    
                    <div class="contato-item">
                        <div class="contato-icone">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <div class="contato-texto">
                            <strong>E-mail</strong>
                            <a href="mailto:contato@sgfadvogados.com.br">contato@sgfadvogados.com.br</a>
                        </div>
                    </div>
                    
                    <div class="contato-item">
                        <div class="contato-icone">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                        </div>
                        <div class="contato-texto">
                            <strong>Endereço</strong>
                            <span>Rua Juiz de Fora, 541, sala 801<br>Barro Preto - Belo Horizonte/MG</span>
                        </div>
                    </div>
                </div>
                
                <div class="contato-horario" style="margin-top: 2rem;">
                    <h4>Horário de Atendimento</h4>
                    <p>Segunda a Sexta: 08h às 18h<br>Atendimento online: 24h via WhatsApp</p>
                </div>
                
                <h3 style="margin-top: 3rem;">Como podemos ajudar?</h3>
                <p>Oferecemos atendimento presencial em nosso escritório em Belo Horizonte e atendimento online para todo o Brasil através de videochamada. Entre em contato e agende sua consulta.</p>
            </div>
            
            <div class="contato-formulario">
                <?php if (!empty($mensagem_status)): ?>
                <div class="form-mensagem <?php echo $tipo_status; ?>" style="display: block;">
                    <?php echo $mensagem_status; ?>
                </div>
                <?php endif; ?>
                
                <form id="form-contato" action="contato.php" method="POST">
                    <div class="form-grupo">
                        <label for="nome">Nome Completo *</label>
                        <input type="text" id="nome" name="nome" required placeholder="Digite seu nome completo" value="<?php echo isset($nome) ? $nome : ''; ?>">
                    </div>
                    
                    <div class="form-grupo">
                        <label for="telefone">Telefone/WhatsApp *</label>
                        <input type="tel" id="telefone" name="telefone" required placeholder="(31) 99999-9999" value="<?php echo isset($telefone) ? $telefone : ''; ?>">
                    </div>
                    
                    <div class="form-grupo">
                        <label for="email">E-mail *</label>
                        <input type="email" id="email" name="email" required placeholder="seu@email.com" value="<?php echo isset($email) ? $email : ''; ?>">
                    </div>
                    
                    <div class="form-grupo">
                        <label for="area">Área de Interesse *</label>
                        <select id="area" name="area" required>
                            <option value="">Selecione uma área</option>
                            <option value="sucessorio" <?php echo (isset($area) && $area == 'sucessorio') ? 'selected' : ''; ?>>Direito Sucessório</option>
                            <option value="empresarial" <?php echo (isset($area) && $area == 'empresarial') ? 'selected' : ''; ?>>Direito Empresarial</option>
                            <option value="imobiliario" <?php echo (isset($area) && $area == 'imobiliario') ? 'selected' : ''; ?>>Direito Imobiliário</option>
                            <option value="consumidor" <?php echo (isset($area) && $area == 'consumidor') ? 'selected' : ''; ?>>Direito do Consumidor</option>
                            <option value="familia" <?php echo (isset($area) && $area == 'familia') ? 'selected' : ''; ?>>Direito de Família</option>
                            <option value="outro" <?php echo (isset($area) && $area == 'outro') ? 'selected' : ''; ?>>Outro</option>
                        </select>
                    </div>
                    
                    <div class="form-grupo">
                        <label for="mensagem">Mensagem *</label>
                        <textarea id="mensagem" name="mensagem" required placeholder="Descreva brevemente seu caso..."><?php echo isset($mensagem) ? $mensagem : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primario form-botao">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                        Enviar Mensagem
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="cta-final">
        <div class="container">
            <h2>Prefere falar pelo WhatsApp?</h2>
            <p>Clique no botão abaixo e fale diretamente conosco pelo WhatsApp. Atendimento rápido e direto.</p>
            <a href="https://wa.me/553191171600" class="btn" target="_blank">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
                Falar no WhatsApp
            </a>
        </div>
    </section>

    <footer class="rodape">
        <div class="container">
            <div class="rodape-container">
                <div class="rodape-col">
                    <img src="assets/img/logo/logo-principal.png" alt="SGF Advogados" class="rodape-logo">
                    <p class="rodape-sobre">Escritório de advocacia especializado em Direito Sucessório, Empresarial, Imobiliário e Família.</p>
                </div>
                <div class="rodape-col">
                    <h4 class="rodape-titulo">Áreas de Atuação</h4>
                    <div class="rodape-links">
                        <a href="areas/sucessorio.html">Direito Sucessório</a>
                        <a href="areas/empresarial.html">Direito Empresarial</a>
                        <a href="areas/imobiliario.html">Direito Imobiliário</a>
                        <a href="areas/consumidor.html">Direito do Consumidor</a>
                        <a href="areas/familia.html">Direito de Família</a>
                    </div>
                </div>
                <div class="rodape-col">
                    <h4 class="rodape-titulo">Contato</h4>
                    <div class="rodape-contato">
                        <p>+55 31 9117-1600</p>
                        <p>contato@sgfadvogados.com.br</p>
                        <p>Rua Juiz de Fora, 541, sala 801<br>Barro Preto - BH/MG</p>
                    </div>
                </div>
            </div>
            <div class="rodape-bottom">
                <p class="rodape-copyright">© 2025 SGF Advogados · Todos os direitos reservados · OAB/MG</p>
                <div class="rodape-legal">
                    <a href="termos.php">Termos de Uso</a>
                    <a href="privacidade.php">Política de Privacidade</a>
                </div>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/553191171600" class="whatsapp-float" target="_blank" aria-label="Falar no WhatsApp">
        <span class="whatsapp-tooltip">Fale conosco no WhatsApp</span>
        <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>

    <script src="assets/js/script.js"></script>
</body>
</html>
