# Formatos de Produto - Saber ON

## Visão Geral

Os **Formatos** são templates de configurações de Exibição que definem layout, navegação e metadados. Cada produto pode sobrepor detalhes na aba Exibição.

## 1. Cursos

**Uso:** Catálogo de cursos e página de curso com currículo.

### Características:
- **Listagem:** Cards em grid (thumb, título, categoria, carga horária, rating, "Continuar")
- **Detalhe:** Hero com capa, CTA (Começar/Continuar), descrição, instrutor, Currículo (acordeão de módulos/aulas), progresso e pré-requisitos
- **Navegação:** Lembrar posição (última aula), botão "Continuar" fixo, breadcrumbs

### Componentes:
- CourseCard, CourseFilters, CourseGrid, CourseHero, CurriculumAccordion, ProgressBar

### SEO/Schema:
- Course, BreadcrumbList

### Rotas:
- `/cursos`, `/curso/:slug`, `/curso/:slug/aula/:id`

---

## 2. Séries

**Uso:** Conteúdo sequencial/"playlist" (episódios/temporadas).

### Características:
- **Listagem:** Cartão de série (capa + contador de episódios + progresso)
- **Detalhe:** Banner da série, sinopse, lista ordenada de episódios (tempo, status visto), Up Next e autoplay
- **Player page:** Foco no episódio, descrição, transcrição, "Ver próximo"

### Componentes:
- SeriesHeader, EpisodeList, EpisodeCard, UpNextBar, InlinePlayer

### SEO/Schema:
- TVSeries/CreativeWorkSeries + Episode

### Rotas:
- `/series`, `/series/:slug`, `/series/:slug/ep/:n`

---

## 3. Blog

**Uso:** Artigos, novidades, materiais de leitura.

### Características:
- **Listagem:** Layout revista (lista ou masonry), tags/filtros, paginação
- **Post:** Título grande, autor, data, tempo de leitura, índice (TOC), imagens responsivas, chamadas "Leia também", comentários (opcional)

### Componentes:
- PostCard, PostList, TagPills, PostTOC, ShareBar

### SEO/Schema:
- BlogPosting, OpenGraph/Twitter Cards, canonical

### Rotas:
- `/blog`, `/blog/:slug`, `/tag/:tag`

---

## 4. URL incorporada

**Uso:** Apontar para conteúdo externo mantendo a experiência (YouTube, Vimeo, Docs, Miro etc.).

### Características:
- **Exibição:** ResponsiveIframe com aspect-ratio configurável (16:9, 4:3, full-height), skeleton enquanto carrega, opção de abrir em nova aba
- **Segurança:** Sandbox, allow (camera/mic só se necessário), whitelisting de domínios
- **Acompanhamento:** Eventos de view/click

### Componentes:
- EmbedCard (na lista), EmbedViewer (no detalhe)

### Rotas:
- `/embed/:slug` (ou dentro do produto)

---

## 5. Produto atalho

**Uso:** Criar tiles de atalho (alias/redirect) para organizar catálogo, combos, coleções ou apontar para um curso/série/blog já existente.

### Características:
- **Exibição:** Card "leve" com ícone/cover + CTA; ao abrir, redirect 302 (ou interno) para o destino
- **SEO:** Usar canonical para o destino para evitar conteúdo duplicado
- **Métricas:** Contar cliques/redirecionamentos

### Componentes:
- ShortcutCard, ShortcutRedirect

### Rotas:
- `/p/:slug` → redireciona para a rota real

---

## Opções Comuns do "Formato" (Template de Exibição)

### Configurações Disponíveis:

```json
{
  "formato": "curso",
  "exibicao": {
    "heroStyle": "cover | minimal | compact",
    "cardStyle": "classic | compact | horizontal",
    "gridCols": { "sm": 2, "md": 3, "lg": 4 },
    "aspectRatio": "1:1 | 3:2 | 16:9",
    "badges": ["Novo", "Atualizado", "Grátis", "Premium"],
    "acoesRapidas": ["continuar", "favoritar", "compartilhar"],
    "metas": {
      "impressoes": true,
      "ctr": true,
      "retencao": true
    }
  }
}
```

### HeroStyle:
- **cover:** Hero com imagem de fundo grande
- **minimal:** Hero simples com título e descrição
- **compact:** Hero reduzido para economizar espaço

### CardStyle:
- **classic:** Card tradicional com imagem, título e descrição
- **compact:** Card menor, mais informações em menos espaço
- **horizontal:** Card em formato horizontal

### Grid:
- Configuração de colunas por breakpoint (ex.: {sm:2, md:3, lg:4})

### AspectRatio de capa:
- **1:1:** Quadrado
- **3:2:** Retângulo padrão
- **16:9:** Widescreen

### Badges:
- "Novo", "Atualizado", "Grátis", "Premium"

### Ações rápidas:
- continuar, favoritar, compartilhar

### Metas/telemetria:
- impressões, CTR, retenção por seção

---

## Padrões de UX/Performance

### Performance:
- ✅ Skeletons e lazy loading de imagens/iframes
- ✅ Prefetch de rota do "Continuar" ao hover
- ✅ Imagens com srcset/sizes e CDN
- ✅ Client hints (dpr/width) e cache por formato

### Acessibilidade:
- ✅ Foco visível, navegação por teclado
- ✅ aria-* nos acordeões/players

### Design:
- ✅ Dark mode nativo
- ✅ Tokens de tema (Tailwind)

---

## Exemplo de Configuração Completa

```json
{
  "formato": "curso",
  "exibicao": {
    "heroStyle": "cover",
    "gridCols": { "sm": 2, "md": 3, "lg": 4 },
    "card": { 
      "aspect": "16:9", 
      "showRating": true, 
      "showProgress": true 
    },
    "curriculo": { 
      "defaultOpen": "modulo_atual" 
    }
  }
}
```

---

## Implementação

Cada formato será implementado com:
1. **Componentes específicos** para cada tipo de conteúdo
2. **Rotas dedicadas** para melhor SEO
3. **Schema.org** apropriado para cada formato
4. **Configurações flexíveis** na aba Exibição
5. **Performance otimizada** com lazy loading e caching
