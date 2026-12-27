# Changelog

All notable changes to the Atlas Invencível WordPress theme will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## 2.9.0

- SEO de base: descrições, imagem de partilha, títulos da página inicial e do arquivo de projetos.
- Artigos e categorias indexáveis; arquivo de autor desligado; lista de utilizadores fora da API pública.
- Página inicial em inglês no mapa do site.

## 2.8.0

- Aviso de cookies: o Google Analytics só carrega depois de aceitar.
- Tipos de letra servidos do próprio site; Font Awesome retirado (não era usado).
- Rodapé com ligações para privacidade, termos e cookies.
- Limpeza diária de marcações com mais de 12 meses.
- Fecho próprio em cada caso.

## 2.7.0

- Casos dos negócios próprios: Loja dos Patudos, Super Portistas, app Super Portistas e É Golo.
- Modelo de caso: imagens de qualquer proporção, ligações extra e «ler também».

## 2.6.0

- Todo o site na versão limpa: projetos antigos, páginas genéricas (privacidade, termos), 404 e pesquisa.
- Menu principal do tema, igual em todas as páginas e traduzido (deixa de usar o menu do WordPress).
- Página do blog com modelo próprio (`page-blog.php`).

## 2.5.4

- Caso Desejos Personalizados; frase da página inicial corrigida (a marca vendia só pelo Facebook).

## 2.5.3

- Caso Expressions of Strength.

## 2.5.2

- Caso Up and Go SUP, com números do Search Console e dos pedidos pelo site.

## 2.5.1

- Caso Academia Longboard.
- Fotografia atual do Luís na página inicial, com fundo limpo.

## 2.5.0

- Casos de estudo na versão limpa: o projeto criado no WordPress dá o endereço e a língua; o conteúdo vem de `inc/cases/{slug}.php`.
- Primeiro caso: Attitude Waves (tema feito de raiz e importação do catálogo), com capturas, formas de pensar e exemplos de instruções.
- O cartão do caso na página inicial liga à página do caso quando o projeto está publicado.

## 2.4.0

- Marcações próprias: a primeira conversa marca-se na página de contacto (dia, hora, dados), com confirmação por email, convite de calendário e ligação para cancelar.
- Horários, duração, antecedência e fuso em Definições > Marcações; opcionalmente lê as horas ocupadas de um calendário (endereço secreto iCal).
- Página de contacto na versão limpa, com mensagem curta e email direto.

## 2.3.1

- Análise: o resultado passa a chamar-se «saúde técnica», com a velocidade no telemóvel e as páginas lidas à vista, e diz o que não foi medido. Avisa quando leu poucas páginas e quando não há problemas graves.
- Análise: detalhe de cada problema na língua da página; leituras de estado sem cache.
- Projetos próprios: Super Portistas e É Golo separados, app do Super Portistas com ligações às lojas, captura do Leme e botão para a app.
- «Também construímos» com logótipos e ligações (junta DoxKit e Photo Creator).

## 2.3.0

- Página inicial na versão limpa: fundo branco, um só azul, capturas reais. Substitui a direção «Cartografia».
- Duas ações com o mesmo peso: analisar o site grátis e marcar uma primeira conversa. O Leme entra como terceira porta.
- Análise gratuita ligada ao motor Atlas SEO (`inc/analysis.php`): nota e três problemas na página, lista completa por email. Ativa só com `ATLAS_SEO_WORKER_URL` e `ATLAS_SEO_WORKER_SECRET` no `wp-config.php`; sem isso fica o pedido manual.
- «Como trabalhamos» em tabela de quatro passos, com o que o cliente recebe em cada um.
- Quatro casos de clientes e os projetos próprios com capturas.
- Blog: listagem com temas e artigo em destaque (`home.php`, `category.php`), artigo (`single.php`) e últimos artigos na página inicial.

## [2.2.0] - 2026-12-14

### Added
- Página inicial nova, direção "Cartografia" (clara), virada para PME: abertura com o mapa da rota, números, quatro paragens (conversa, diagnóstico, proposta, entrega), perguntas frequentes, quem está por trás e contacto. Bilingue PT/EN via `atlas_t()`.
- `assets/css/home.css` e `assets/js/home.js`, carregados só na página inicial.
- Pedido de diagnóstico gratuito em modo manual (`inc/diagnostic.php`): envia o site e o email do visitante para o email de contacto do tema, com nonce, campo-armadilha e limite de 3 pedidos por hora por IP. Funciona com e sem JavaScript.
- Capturas dos três casos de clientes em `assets/images/cases/`.
- Linha legal no rodapé (nome da empresa, NIF e morada), configurável pela opção `atlas_footer_legal`.

### Changed
- Na página inicial, o cabeçalho e o rodapé passam a claros através dos tokens redefinidos em `body.home`. As restantes páginas mantêm o tema escuro.
- A página inicial deixou de listar os serviços e projetos a partir dos tipos de conteúdo; os casos de clientes estão definidos em `front-page.php`.

## [1.0.0] - 2025-01-27

### Added
- Initial release of Atlas Invencível WordPress theme
- Hybrid theme architecture supporting both classic PHP templates and Full Site Editing (FSE)
- Custom Post Types for dynamic content management:
  - Projects with categories and external URLs
  - Skills with icons, abbreviations, and background colors
  - Timeline items for education and experience
  - Services with numbers, icon types, and featured flags
  - Company logos with shape variations
- Comprehensive WordPress Customizer integration:
  - Site identity controls (logo, text)
  - Hero section customization (greeting, name, role, image, stats)
  - Color scheme controls (primary, secondary, background, text)
  - Social media links (LinkedIn, Twitter/X, Dribbble, Instagram)
  - Footer settings (copyright, logo, navigation)
- Custom Gutenberg blocks:
  - Hero block with editable content and stats repeater
  - Skills grid block with customizable columns and colors
  - Projects grid block with category filtering and layout options
  - Timeline block with education/experience sections
  - Company logos block with shape variations and hover effects
  - Services grid block with featured service highlighting
- Block patterns for quick page building:
  - Hero section pattern
  - Skills grid pattern
  - Projects showcase pattern
  - Timeline pattern
  - Company logos pattern
  - Services grid pattern
  - Full homepage layout pattern
- FSE templates and template parts:
  - Block-based homepage template
  - Block-based page template
  - Block-based single post template
  - Block-based archive template
  - Header and footer template parts
- Template files:
  - `front-page.php` - Complete homepage with all sections
  - `page-services.php` - Dedicated services page
  - `template-services-integrated.php` - Services as integrated section
  - Standard WordPress templates (index, single, archive, page)
- Navigation system:
  - Primary and footer menu locations
  - Custom walker class for smooth scroll navigation
  - Active state highlighting on scroll
- Asset management:
  - Proper WordPress enqueuing with conditional loading
  - Google Fonts and Font Awesome integration
  - Editor-specific styles and scripts
  - Customizer preview assets
- Internationalization support:
  - Text domain: `atlas-theme`
  - Translation-ready with `.pot` file
  - All strings wrapped in translation functions
- Accessibility features:
  - Semantic HTML5 elements
  - ARIA labels for navigation and social links
  - Skip to content link
  - Screen reader text support
  - Proper heading hierarchy
- Security measures:
  - Proper escaping throughout (`esc_html()`, `esc_url()`, `esc_attr()`)
  - Input sanitization for all customizer controls
  - Nonces for forms and AJAX requests
  - Security headers implementation
- Performance optimizations:
  - Deferred JavaScript loading
  - Resource hints for external assets
  - Conditional asset loading
  - Optimized database queries
- Sample content:
  - XML import file with demo data
  - Sample projects, skills, timeline items, services, and company logos
- Responsive design:
  - Mobile-first approach
  - Breakpoints: 480px, 768px, 1024px
  - Touch-friendly navigation
  - Optimized images for different screen sizes

### Technical Details
- WordPress compatibility: 6.4+
- PHP compatibility: 7.4+
- Theme structure follows WordPress 2025 best practices
- Clean, semantic code with proper documentation
- Cross-browser compatibility (Chrome, Firefox, Safari, Edge)
- Mobile device optimization

### Files Structure
```
atlas-theme/
├── style.css (theme header and main styles)
├── functions.php (theme setup and functionality)
├── theme.json (FSE configuration)
├── readme.txt (theme documentation)
├── header.php (site header)
├── footer.php (site footer)
├── index.php (main fallback template)
├── front-page.php (homepage template)
├── page.php (default page template)
├── single.php (single post template)
├── archive.php (archive template)
├── page-services.php (services page template)
├── template-services-integrated.php (integrated services template)
├── templates/ (FSE templates)
├── parts/ (FSE template parts)
├── patterns/ (block patterns)
├── inc/ (theme functionality)
├── assets/ (CSS, JS, images)
├── languages/ (translation files)
└── sample-content.xml (demo content)
```

### Credits
- Inter font family by Rasmus Andersson
- Font Awesome icons
- WordPress Block Editor team
- WordPress community
