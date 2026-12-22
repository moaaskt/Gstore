<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
// Helpers locais da vitrine Editorial Street
$imgProduto = static function ($produto) {
    $imagem = $produto['imagem'] ?? '';
    if ($imagem === '') {
        return base_url('uploads/produtos/sem_imagem.png');
    }
    return strpos($imagem, 'http') === 0 ? $imagem : base_url('uploads/produtos/' . $imagem);
};
$segundaImagem = static function ($produto) use ($imgProduto) {
    $galeria = $produto['imagens_galeria'] ?? null;
    if (is_string($galeria) && $galeria !== '') {
        $decodificada = json_decode($galeria, true);
        if (is_array($decodificada)) {
            foreach ($decodificada as $extra) {
                $extra = is_array($extra) ? ($extra['imagem'] ?? $extra['url'] ?? '') : $extra;
                if (is_string($extra) && $extra !== '' && $extra !== ($produto['imagem'] ?? '')) {
                    return strpos($extra, 'http') === 0 ? $extra : base_url('uploads/produtos/' . $extra);
                }
            }
        }
    }
    return null;
};
$ehHome = empty($termoBusca) && empty($categoriaAtivaId);
$produtoHero = (!empty($produtos) && is_array($produtos)) ? $produtos[0] : null;
$imagemPorCategoria = [];
if (!empty($produtos) && is_array($produtos)) {
    foreach ($produtos as $produtoCat) {
        $catId = $produtoCat['categoria_id'] ?? null;
        if ($catId !== null && !isset($imagemPorCategoria[$catId]) && !empty($produtoCat['imagem'])) {
            $imagemPorCategoria[$catId] = $imgProduto($produtoCat);
        }
    }
}
?>

<?php if ($ehHome): ?>
    <!-- ===== HERO ARQUIVO DA CASA (linguagem Stussy-like, gesto proprio) ===== -->
    <section class="st-hero ed-bleed">
        <img class="st-hero-bg" src="https://images.unsplash.com/photo-1488161628813-04466f872be2?auto=format&fit=crop&q=80&w=2400&h=1350"
             alt="Modelo sentado em arquitetura com janela circular, look street premium">
        <div class="st-signature" aria-hidden="true">
            <span class="st-hand">g<b>'</b>store</span>
            <small>Arquivo da casa · desde a rua</small>
        </div>
        <div class="st-hero-foot">
            <h1>NÃO É BANNER.<br>É A TRIBO.</h1>
            <a class="st-cta" href="#lancamentos">Ver o drop</a>
        </div>
    </section>

    <div class="st-strip ed-bleed" aria-hidden="true">
        <span>Comunidade primeiro</span><span>Pix com 5% off</span><span>Frete grátis em selecionados</span><span>Sem reposição</span>
    </div>

    <!-- ===== CATEGORIAS ===== -->
    <?php if (!empty($categorias)): ?>
        <section class="ed-section st-section" id="categorias">
            <div class="st-sec-head">
                <h2>Categorias</h2>
                <span>direto ao ponto</span>
            </div>
            <div class="ed-cat-grid st-cat-grid">
                <?php foreach (array_slice($categorias, 0, 4) as $categoria): ?>
                    <a class="ed-cat" href="<?= site_url('categoria/' . $categoria['id']) ?>">
                        <?php if (!empty($imagemPorCategoria[$categoria['id']])): ?>
                            <img src="<?= esc($imagemPorCategoria[$categoria['id']]) ?>" alt="<?= esc($categoria['nome']) ?>" loading="lazy">
                        <?php endif; ?>
                        <span class="ed-cat-label"><?= esc($categoria['nome']) ?> <i class="bi bi-arrow-up-right"></i></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- ===== DROP (grade dura) ===== -->
    <?php if (!empty($produtos) && is_array($produtos)): ?>
        <section class="ed-section st-section" id="lancamentos" style="padding-top:0;">
            <div class="st-sec-head">
                <h2>Drop da semana</h2>
                <span>quando acaba, acabou</span>
            </div>
            <div class="ed-grid st-grid">
<?php foreach (array_slice($produtos, 0, 4) as $produto): ?>
                    <?php $esgotado = (int) $produto['estoque'] === 0; $imgAlt = $segundaImagem($produto); ?>
                    <article class="product-card <?= $esgotado ? 'opacity-65' : '' ?>">
                        <div class="product-card-img-wrap">
                            <button type="button" class="btn-favorite-card btn-favorite-toggle" data-produto-id="<?= esc($produto['id']) ?>" title="Favoritar Produto" aria-label="Favoritar Produto">
                                <i class="bi bi-heart"></i>
                            </button>
                            <img class="ed-img-main <?= $imgAlt ? 'has-alt' : '' ?>" src="<?= esc($imgProduto($produto)) ?>" alt="<?= esc($produto['nome']) ?>" loading="lazy">
                            <?php if ($imgAlt): ?>
                                <img class="ed-img-alt" src="<?= esc($imgAlt) ?>" alt="" loading="lazy">
                            <?php endif; ?>
                            <?php if ($esgotado): ?>
                                <span class="product-card-badge is-out">Esgotado</span>
                            <?php else: ?>
                                <span class="product-card-badge is-new">Novo</span>
                            <?php endif; ?>
                            <?php if (!empty($produto['frete_gratis']) && (int) $produto['frete_gratis'] === 1 && !$esgotado): ?>
                                <span class="product-card-badge" style="top:44px;">Frete grátis</span>
                            <?php endif; ?>
                            <?php if (!$esgotado): ?>
                                <button type="button" class="ed-quick-add" data-ed-quick-add="<?= esc($produto['id']) ?>">Adicionar +</button>
                            <?php endif; ?>
                        </div>
                        <div class="product-card-body">
                            <p class="product-card-category"><?= esc($produto['categoria_nome'] ?? '') ?></p>
                            <h3 class="product-card-title"><a href="<?= site_url('produto/' . $produto['id']) ?>"><?= esc($produto['nome']) ?></a></h3>
                            <p class="product-card-price">R$ <?= esc(number_format($produto['preco'], 2, ',', '.')) ?><small>no Pix R$ <?= esc(number_format($produto['preco'] * 0.95, 2, ',', '.')) ?></small></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
                    </div>
        </section>

        <!-- ===== ARQUIVO DA CASA ===== -->
        <section class="st-archive ed-bleed" id="arquivo">
            <div class="st-sec-head st-sec-head-light">
                <h2>Arquivo da casa</h2>
                <span>comunidade, não campanha</span>
            </div>
            <div class="st-collage">
                <figure><img src="https://images.unsplash.com/photo-1543807535-eceef0bc6599?auto=format&fit=crop&q=80&w=1400" alt="Três amigos rindo na rua" loading="lazy"><span class="st-hand-note">a tribo</span><figcaption>Rua · arquivo 001</figcaption></figure>
                <figure><img src="https://images.unsplash.com/photo-1523398002811-999ca8dec234?auto=format&fit=crop&q=80&w=1000" alt="Rapaz de jaqueta em frente a grafite" loading="lazy"><figcaption>Grafite · arquivo 002</figcaption></figure>
                <figure><img src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&q=80&w=1000" alt="Garota de camiseta vermelha sob céu azul" loading="lazy"><figcaption>Verão · arquivo 003</figcaption></figure>
                <figure><img src="https://images.unsplash.com/photo-1578681994506-b8f463449011?auto=format&fit=crop&q=80&w=1000" alt="Rapaz de bucket hat e moletom preto" loading="lazy"><figcaption>Bucket · arquivo 004</figcaption></figure>
                <figure><img src="https://images.unsplash.com/photo-1503341504253-dff4815485f1?auto=format&fit=crop&q=80&w=1000" alt="Rapaz de camiseta preta encostado na parede" loading="lazy"><figcaption>Camiseta · arquivo 005</figcaption></figure>
            </div>
        </section>

        <!-- ===== MANIFESTO ===== -->
        <section class="st-manifesto">
            <div class="st-hand st-manifesto-hand">vestido<br>por quem<br><b>vive</b> a rua</div>
            <div>
                <p>A G'STORE não nasceu numa sala de reunião. Nasceu do corre: peça boa, preço justo e gente de verdade usando. Cada drop é curto, cada foto é da comunidade e cada peça sai pra rua — não pra vitrine.</p>
                <p style="margin-top:22px;"><a class="st-cta" href="#lista-produtos">Entrar no drop</a></p>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>

    <!-- ===== VITRINE COMPLETA (filtros + grade) ===== -->
    <section class="ed-section" style="padding-top:64px;">
        <div class="ed-sec-head">
            <div>
                <h2 id="titulo-pagina"><?= esc($title) ?></h2>
                <p>Filtra por categoria, gênero, marca e preço — a grade atualiza sem recarregar.</p>
            </div>
        </div>
    </section>


<div class="row g-4">

    <!-- ===== FILTER SIDEBAR (desktop) ===== -->
    <div class="col-lg-3 col-md-3 d-none d-md-block" id="filter-sidebar">
        <?php echo view('shop/_filter_panel') ?>
    </div>

    <!-- ===== OFFCANVAS FILTER (mobile) ===== -->
    <div class="offcanvas offcanvas-start filter-offcanvas" tabindex="-1" id="filterOffcanvas" aria-labelledby="filterOffcanvasLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="filterOffcanvasLabel">
                <i class="bi bi-funnel-fill text-primary me-2"></i>Filtros
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
        </div>
        <div class="offcanvas-body p-0">
            <?php echo view('shop/_filter_panel') ?>
        </div>
        <div class="offcanvas-footer p-3 border-top">
            <button class="btn btn-primary w-100 rounded-pill fw-bold" data-bs-dismiss="offcanvas" id="btn-apply-filters-mobile">
                <i class="bi bi-check-lg me-1"></i>Aplicar Filtros
            </button>
        </div>
    </div>

    <!-- ===== PRODUCT GRID ===== -->
    <div class="col-lg-9 col-md-9">

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-4" id="lista-produtos">
            <?php if (!empty($produtos) && is_array($produtos)): ?>
                <?php foreach ($produtos as $produto): ?>
                    <?php $esgotado = (int)$produto['estoque'] === 0; ?>
                    <div class="col">
                        <?php $imgAlt = $segundaImagem($produto); ?>
                        <article class="product-card <?= $esgotado ? 'opacity-65' : '' ?>">
                            <div class="product-card-img-wrap">
                                <button type="button" class="btn-favorite-card btn-favorite-toggle" data-produto-id="<?= esc($produto['id']) ?>" title="Favoritar Produto" aria-label="Favoritar Produto">
                                    <i class="bi bi-heart"></i>
                                </button>
                                <img class="ed-img-main <?= $imgAlt ? 'has-alt' : '' ?>" src="<?= esc($imgProduto($produto)) ?>" alt="<?= esc($produto['nome']) ?>" loading="lazy">
                                <?php if ($imgAlt): ?>
                                    <img class="ed-img-alt" src="<?= esc($imgAlt) ?>" alt="" loading="lazy">
                                <?php endif; ?>
                                <?php if ($esgotado): ?>
                                    <span class="product-card-badge is-out">Esgotado</span>
                                <?php endif; ?>
                                <?php if (!empty($produto['frete_gratis']) && (int) $produto['frete_gratis'] === 1 && !$esgotado): ?>
                                    <span class="product-card-badge" style="<?= $esgotado ? '' : 'top:12px;' ?>">Frete grátis</span>
                                <?php endif; ?>
                                <?php if (!$esgotado): ?>
                                    <button type="button" class="ed-quick-add" data-ed-quick-add="<?= esc($produto['id']) ?>">Adicionar à sacola</button>
                                <?php endif; ?>
                            </div>
                            <div class="product-card-body">
                                <p class="product-card-category"><?= esc($produto['categoria_nome'] ?? '') ?></p>
                                <h2 class="product-card-title"><a href="<?= site_url('produto/' . $produto['id']) ?>"><?= esc($produto['nome']) ?></a></h2>
                                <p class="product-card-price">
                                    R$ <?= esc(number_format($produto['preco'], 2, ',', '.')) ?><small>no Pix R$ <?= esc(number_format($produto['preco'] * 0.95, 2, ',', '.')) ?></small>
                                </p>
                            </div>
                            <div class="product-card-footer">
                                <a href="<?= site_url('produto/' . $produto['id']) ?>" class="btn-details" id="ver-produto-<?= esc($produto['id']) ?>">
                                    Ver detalhes <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-box-seam"></i></div>
                        <p class="fw-semibold mb-1">Nenhum produto encontrado</p>
                        <small>Tente outra categoria ou termo de busca.</small>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-4 d-flex justify-content-center pagination-container">
            <?= $pager->links('default', 'bootstrap_pagination') ?>
        </div>
    </div>
</div>

<!-- ===== FLOATING FILTER BUTTON (mobile only) ===== -->
<div class="filter-fab d-md-none" id="filter-fab">
    <button class="btn-filter-fab" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas" aria-controls="filterOffcanvas" id="btn-fab-filtrar">
        <i class="bi bi-funnel-fill"></i>
        <span>Filtrar</span>
        <span class="filter-fab-badge d-none" id="filter-count-badge">0</span>
    </button>
</div>

<?php if ($ehHome): ?>
    <div class="ed-stickybar">
        <a href="#lancamentos" class="ed-btn ed-btn-accent">Ver o drop</a>
        <button type="button" class="ed-bagmini" id="btn-sticky-sacola"><i class="bi bi-bag"></i> Sacola</button>
    </div>
    <script>document.body.classList.add('ed-has-stickybar');
    document.getElementById('btn-sticky-sacola')?.addEventListener('click', () => {
        document.getElementById('btn-cart-nav')?.click();
    });</script>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const formBusca      = document.getElementById('form-busca');
        const inputBusca     = document.getElementById('input-busca');
        const listaProdutos  = document.getElementById('lista-produtos');
        const pagerContainer = document.querySelector('.pagination-container');
        const tituloPagina   = document.getElementById('titulo-pagina');
        const fabBadge       = document.getElementById('filter-count-badge');
        const filterFab      = document.getElementById('filter-fab');

        if (!listaProdutos) return;

        let currentAbortController = null;

        // ----------------------------------------------------------------
        // Helper: Debounce
        // ----------------------------------------------------------------
        function debounce(func, wait = 300) {
            let timeout;
            return function (...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        // ----------------------------------------------------------------
        // Sincronização de Price Sliders e Inputs (Desktop e Mobile)
        // ----------------------------------------------------------------
        function getPriceBounds() {
            const sampleSlider = document.querySelector('.price-range-thumb--min');
            const minBound = sampleSlider ? parseInt(sampleSlider.min) || 0 : 0;
            const maxBound = sampleSlider ? parseInt(sampleSlider.max) || 5000 : 5000;
            return { minBound, maxBound };
        }

        function getPriceValues() {
            const { minBound, maxBound } = getPriceBounds();
            const minSlider = document.querySelector('.price-range-thumb--min');
            const maxSlider = document.querySelector('.price-range-thumb--max');
            const minVal = minSlider ? parseInt(minSlider.value) : minBound;
            const maxVal = maxSlider ? parseInt(maxSlider.value) : maxBound;
            return { minVal, maxVal, minBound, maxBound };
        }

        function updateAllPriceControls(minVal, maxVal) {
            const { minBound, maxBound } = getPriceBounds();
            const clampedMin = Math.max(minBound, Math.min(minVal, maxBound - 50));
            const clampedMax = Math.min(maxBound, Math.max(maxVal, minBound + 50));

            // Atualiza todos os sliders
            document.querySelectorAll('.price-range-thumb--min').forEach(el => el.value = clampedMin);
            document.querySelectorAll('.price-range-thumb--max').forEach(el => el.value = clampedMax);

            // Atualiza todos os inputs numéricos
            document.querySelectorAll('.price-input--min, #price-input-min').forEach(el => el.value = clampedMin);
            document.querySelectorAll('.price-input--max, #price-input-max').forEach(el => el.value = clampedMax);

            // Atualiza as barras visuais (range fill)
            const pctMin = ((clampedMin - minBound) / (maxBound - minBound)) * 100;
            const pctMax = ((clampedMax - minBound) / (maxBound - minBound)) * 100;
            document.querySelectorAll('.price-range-fill, #range-fill').forEach(fill => {
                fill.style.left  = pctMin + '%';
                fill.style.width = (pctMax - pctMin) + '%';
            });

            countActiveFilters();
        }

        // ----------------------------------------------------------------
        // Contagem de filtros ativos
        // ----------------------------------------------------------------
        function countActiveFilters() {
            if (!fabBadge) return;
            const checkedCategories = document.querySelectorAll('.filter-check[name="categorias[]"]:checked:not([value=""])');
            const checkedGenders    = document.querySelectorAll('.filter-check[name="generos[]"]:checked');
            const checkedBrands     = document.querySelectorAll('.filter-check[name="marcas[]"]:checked');

            // Categorias, gêneros e marcas únicas
            const catSet = new Set(Array.from(checkedCategories).map(cb => cb.value));
            const genSet = new Set(Array.from(checkedGenders).map(cb => cb.value));
            const brandSet = new Set(Array.from(checkedBrands).map(cb => cb.value));

            const { minVal, maxVal, minBound, maxBound } = getPriceValues();
            const priceActive = (minVal > minBound) || (maxVal < maxBound);
            const searchActive = inputBusca && inputBusca.value.trim() !== '';

            const total = catSet.size + genSet.size + brandSet.size + (priceActive ? 1 : 0) + (searchActive ? 1 : 0);

            fabBadge.textContent = total;
            fabBadge.classList.toggle('d-none', total === 0);
        }

        // ----------------------------------------------------------------
        // Coleta de filtros e URL
        // ----------------------------------------------------------------
        function coletarFiltros() {
            const params = new URLSearchParams();

            // Termo de busca
            const termo = inputBusca ? inputBusca.value.trim() : '';
            if (termo) params.set('termo', termo);

            // Categorias (checkboxes)
            const catSet = new Set();
            document.querySelectorAll('.filter-check[name="categorias[]"]:checked').forEach(cb => {
                if (cb.value !== '') catSet.add(cb.value);
            });
            catSet.forEach(val => params.append('categorias[]', val));

            // Gêneros
            const genSet = new Set();
            document.querySelectorAll('.filter-check[name="generos[]"]:checked').forEach(cb => {
                genSet.add(cb.value);
            });
            genSet.forEach(val => params.append('generos[]', val));

            // Marcas
            const brandSet = new Set();
            document.querySelectorAll('.filter-check[name="marcas[]"]:checked').forEach(cb => {
                brandSet.add(cb.value);
            });
            brandSet.forEach(val => params.append('marcas[]', val));

            // Faixa de preço
            const { minVal, maxVal, minBound, maxBound } = getPriceValues();
            if (minVal > minBound) {
                params.set('preco_min', minVal);
            }
            if (maxVal < maxBound) {
                params.set('preco_max', maxVal);
            }

            return params;
        }

        // Sincroniza a URL no navegador com os filtros ativos
        function sincronizarUrl(params) {
            const queryString = params.toString();
            const newUrl = queryString ? `${window.location.pathname}?${queryString}` : window.location.pathname;
            const currentSearch = window.location.search.replace(/^\?/, '');

            if (currentSearch !== queryString) {
                window.history.pushState({ filters: queryString }, '', newUrl);
            }
        }

        // Restaura filtros a partir da URL atual
        function restaurarFiltrosDaUrl() {
            const searchParams = new URLSearchParams(window.location.search);
            let hasActiveFilter = false;

            // Busca
            const termo = searchParams.get('termo') || searchParams.get('q') || searchParams.get('busca') || '';
            if (inputBusca) {
                inputBusca.value = termo;
                if (termo) hasActiveFilter = true;
            }

            // Categorias (suporta categorias[], categoria ou categorias)
            const urlCategorias = searchParams.getAll('categorias[]').concat(
                searchParams.getAll('categorias'),
                searchParams.getAll('categoria')
            ).filter(Boolean);

            const hasSpecificCat = urlCategorias.length > 0;
            document.querySelectorAll('.filter-check[name="categorias[]"]').forEach(cb => {
                if (cb.value === '') {
                    cb.checked = !hasSpecificCat;
                } else {
                    cb.checked = urlCategorias.includes(cb.value);
                }
            });
            if (hasSpecificCat) hasActiveFilter = true;

            // Gêneros
            const urlGeneros = searchParams.getAll('generos[]').concat(
                searchParams.getAll('generos'),
                searchParams.getAll('genero')
            ).filter(Boolean);

            document.querySelectorAll('.filter-check[name="generos[]"]').forEach(cb => {
                cb.checked = urlGeneros.includes(cb.value);
            });
            if (urlGeneros.length > 0) hasActiveFilter = true;

            // Marcas
            const urlMarcas = searchParams.getAll('marcas[]').concat(
                searchParams.getAll('marcas'),
                searchParams.getAll('marca')
            ).map(m => m.toLowerCase()).filter(Boolean);

            document.querySelectorAll('.filter-check[name="marcas[]"]').forEach(cb => {
                cb.checked = urlMarcas.includes(cb.value.toLowerCase());
            });
            if (urlMarcas.length > 0) hasActiveFilter = true;

            // Preço
            const { minBound, maxBound } = getPriceBounds();
            const pMin = searchParams.get('preco_min');
            const pMax = searchParams.get('preco_max');

            const finalMin = pMin !== null && !isNaN(parseInt(pMin)) ? parseInt(pMin) : minBound;
            const finalMax = pMax !== null && !isNaN(parseInt(pMax)) ? parseInt(pMax) : maxBound;

            if (finalMin > minBound || finalMax < maxBound) {
                hasActiveFilter = true;
            }

            updateAllPriceControls(finalMin, finalMax);
            countActiveFilters();

            return hasActiveFilter;
        }

        // ----------------------------------------------------------------
        // Requisição AJAX e renderização
        // ----------------------------------------------------------------
        async function aplicarFiltros(options = { pushState: true }) {
            const params = coletarFiltros();

            if (options.pushState) {
                sincronizarUrl(params);
            }

            if (currentAbortController) {
                currentAbortController.abort();
            }
            currentAbortController = new AbortController();

            const url = `<?= site_url('api/produtos/busca') ?>?${params.toString()}`;

            listaProdutos.innerHTML = `
                <div class="col-12 text-center py-5 text-muted">
                    <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Carregando...</span></div>
                    <p class="mt-2 mb-0">Atualizando produtos...</p>
                </div>`;
            if (pagerContainer) pagerContainer.style.display = 'none';

            try {
                const response = await fetch(url, { signal: currentAbortController.signal });
                const produtos = await response.json();

                const termo = params.get('termo') ?? '';
                if (tituloPagina) {
                    tituloPagina.textContent = termo
                        ? `Resultados para: "${termo}"`
                        : 'Vitrine de Produtos';
                }

                renderizarProdutos(produtos);
            } catch (err) {
                if (err.name === 'AbortError') return;
                console.error('Erro ao buscar produtos:', err);
                listaProdutos.innerHTML = `<div class="col-12"><div class="empty-state">
                    <div class="empty-icon"><i class="bi bi-exclamation-circle"></i></div>
                    <p class="fw-semibold mb-1">Erro ao carregar produtos</p>
                    <small>Tente novamente em instantes.</small></div></div>`;
            }
        }

        const debouncedAplicarFiltros = debounce(() => aplicarFiltros({ pushState: true }), 300);

        // ----------------------------------------------------------------
        // Renderização dos cards de produto
        // ----------------------------------------------------------------
        function buildImageUrl(imagem) {
            if (!imagem) return '<?= base_url('uploads/produtos/sem_imagem.png') ?>';
            return imagem.startsWith('http')
                ? imagem
                : `<?= base_url('uploads/produtos/') ?>${imagem}`;
        }

        function renderizarProdutos(produtos) {
            listaProdutos.innerHTML = '';

            if (!produtos || produtos.length === 0) {
                listaProdutos.innerHTML = `
                    <div class="col-12">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-search"></i></div>
                            <p class="fw-semibold mb-1">Nenhum produto encontrado</p>
                            <small>Tente ajustar os filtros ou o termo de busca.</small>
                        </div>
                    </div>`;
                return;
            }

            produtos.forEach(produto => {
                const preco    = parseFloat(produto.preco).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                const precoPix = (parseFloat(produto.preco) * 0.95).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                const imgUrl   = buildImageUrl(produto.imagem);
                const url      = `<?= site_url('produto/') ?>${produto.id}`;
                const esgotado = parseInt(produto.estoque) === 0;
                const freteGratis = parseInt(produto.frete_gratis) === 1 && !esgotado;
                const badge    = esgotado
                    ? `<span class="product-card-badge is-out">Esgotado</span>`
                    : (freteGratis ? `<span class="product-card-badge">Frete grátis</span>` : '');
                const opacity  = esgotado ? 'opacity-65' : '';
                const quickAdd = esgotado ? '' :
                    `<button type="button" class="ed-quick-add" data-ed-quick-add="${produto.id}">Adicionar à sacola</button>`;

                // Segunda foto da galeria (hover), quando existir
                let imgAlt = '';
                try {
                    const galeria = typeof produto.imagens_galeria === 'string'
                        ? JSON.parse(produto.imagens_galeria)
                        : produto.imagens_galeria;
                    if (Array.isArray(galeria)) {
                        const extra = galeria.find(g => {
                            const valor = (g && typeof g === 'object') ? (g.imagem || g.url || '') : g;
                            return valor && valor !== produto.imagem;
                        });
                        if (extra) {
                            const valor = (extra && typeof extra === 'object') ? (extra.imagem || extra.url) : extra;
                            imgAlt = buildImageUrl(valor);
                        }
                    }
                } catch (e) {}

                listaProdutos.innerHTML += `
                    <div class="col">
                        <article class="product-card ${opacity}">
                            <div class="product-card-img-wrap">
                                <button type="button" class="btn-favorite-card btn-favorite-toggle" data-produto-id="${produto.id}" title="Favoritar Produto" aria-label="Favoritar Produto">
                                    <i class="bi bi-heart"></i>
                                </button>
                                <img class="ed-img-main ${imgAlt ? 'has-alt' : ''}" src="${edEscapeHtml(imgUrl)}" alt="${edEscapeHtml(produto.nome)}" loading="lazy">
                                ${imgAlt ? `<img class="ed-img-alt" src="${edEscapeHtml(imgAlt)}" alt="" loading="lazy">` : ''}
                                ${badge}
                                ${quickAdd}
                            </div>
                            <div class="product-card-body">
                                <p class="product-card-category">${edEscapeHtml(produto.categoria_nome ?? '')}</p>
                                <h2 class="product-card-title"><a href="${url}">${edEscapeHtml(produto.nome)}</a></h2>
                                <p class="product-card-price">${preco}<small>no Pix ${precoPix}</small></p>
                            </div>
                            <div class="product-card-footer">
                                <a href="${url}" class="btn-details" id="ver-produto-${produto.id}">
                                    Ver detalhes <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    </div>`;
            });

            // Re-sync status de favoritos nos novos cards
            try {
                fetch('<?= site_url('api/favoritos/ids') ?>')
                    .then(res => res.json())
                    .then(data => {
                        if (data.ok && Array.isArray(data.ids)) {
                            data.ids.forEach(id => {
                                document.querySelectorAll(`.btn-favorite-toggle[data-produto-id="${id}"]`).forEach(btn => {
                                    btn.classList.add('is-favorite');
                                    const icon = btn.querySelector('i');
                                    if (icon) icon.className = 'bi bi-heart-fill';
                                });
                            });
                        }
                    });
            } catch (e) {}
        }

        // ----------------------------------------------------------------
        // Escuta Automática de Eventos: Checkboxes
        // ----------------------------------------------------------------
        document.querySelectorAll('.filter-check').forEach(cb => {
            cb.addEventListener('change', function () {
                const name  = this.name;
                const value = this.value;
                const isChecked = this.checked;

                // Sincroniza checkbox idêntico no desktop e mobile
                document.querySelectorAll(`.filter-check[name="${name}"][value="${value}"]`).forEach(other => {
                    other.checked = isChecked;
                });

                // Lógica de "Todas" vs Categorias individuais
                if (name === 'categorias[]') {
                    if (value === '') {
                        if (isChecked) {
                            // Desmarca todas as outras categorias
                            document.querySelectorAll('.filter-check[name="categorias[]"]:not([value=""])').forEach(other => {
                                other.checked = false;
                            });
                        }
                    } else {
                        // Se marcou uma categoria específica, desmarca "Todas"
                        if (isChecked) {
                            document.querySelectorAll('.filter-check[name="categorias[]"][value=""]').forEach(allCb => {
                                allCb.checked = false;
                            });
                        } else {
                            // Se desmarcou e nenhuma ficou marcada, marca "Todas"
                            const anyChecked = document.querySelectorAll('.filter-check[name="categorias[]"]:checked:not([value=""])').length > 0;
                            if (!anyChecked) {
                                document.querySelectorAll('.filter-check[name="categorias[]"][value=""]').forEach(allCb => {
                                    allCb.checked = true;
                                });
                            }
                        }
                    }
                }

                countActiveFilters();
                aplicarFiltros({ pushState: true });
            });
        });

        // ----------------------------------------------------------------
        // Escuta com Debounce: Campo de Busca
        // ----------------------------------------------------------------
        if (inputBusca) {
            inputBusca.addEventListener('input', () => {
                countActiveFilters();
                debouncedAplicarFiltros();
            });
        }

        if (formBusca) {
            formBusca.addEventListener('submit', e => {
                e.preventDefault();
                aplicarFiltros({ pushState: true });
            });
        }

        // ----------------------------------------------------------------
        // Escuta com Debounce: Sliders e Inputs de Preço
        // ----------------------------------------------------------------
        document.querySelectorAll('.price-range-thumb--min').forEach(el => {
            el.addEventListener('input', function () {
                const { maxVal } = getPriceValues();
                const vMin = Math.min(parseInt(this.value) || 0, maxVal - 50);
                updateAllPriceControls(vMin, maxVal);
                debouncedAplicarFiltros();
            });
        });

        document.querySelectorAll('.price-range-thumb--max').forEach(el => {
            el.addEventListener('input', function () {
                const { minVal } = getPriceValues();
                const vMax = Math.max(parseInt(this.value) || 5000, minVal + 50);
                updateAllPriceControls(minVal, vMax);
                debouncedAplicarFiltros();
            });
        });

        document.querySelectorAll('.price-input--min, #price-input-min').forEach(el => {
            const handlePriceInput = function () {
                const { minBound, maxBound } = getPriceBounds();
                const { maxVal } = getPriceValues();
                const vMin = Math.max(minBound, Math.min(parseInt(this.value) || minBound, maxVal - 50));
                updateAllPriceControls(vMin, maxVal);
                debouncedAplicarFiltros();
            };
            el.addEventListener('input', handlePriceInput);
            el.addEventListener('change', handlePriceInput);
        });

        document.querySelectorAll('.price-input--max, #price-input-max').forEach(el => {
            const handlePriceInput = function () {
                const { minBound, maxBound } = getPriceBounds();
                const { minVal } = getPriceValues();
                const vMax = Math.min(maxBound, Math.max(parseInt(this.value) || maxBound, minVal + 50));
                updateAllPriceControls(minVal, vMax);
                debouncedAplicarFiltros();
            };
            el.addEventListener('input', handlePriceInput);
            el.addEventListener('change', handlePriceInput);
        });

        // ----------------------------------------------------------------
        // Botão "Limpar tudo"
        // ----------------------------------------------------------------
        document.querySelectorAll('.filter-clear-all, #btn-limpar-filtros').forEach(btn => {
            btn.addEventListener('click', e => {
                e.preventDefault();

                // Marca "Todas" e desmarca o restante
                document.querySelectorAll('.filter-check').forEach(cb => {
                    cb.checked = (cb.name === 'categorias[]' && cb.value === '');
                });

                // Reseta os valores de preço
                const { minBound, maxBound } = getPriceBounds();
                updateAllPriceControls(minBound, maxBound);

                // Limpa o input de busca
                if (inputBusca) inputBusca.value = '';
                if (tituloPagina) tituloPagina.textContent = 'Vitrine de Produtos';

                // Reseta a URL
                window.history.pushState({}, '', window.location.pathname);

                // Atualiza contagem e lista
                countActiveFilters();
                aplicarFiltros({ pushState: false });
            });
        });

        // Botões "Aplicar Filtros" (desktop e mobile offcanvas)
        ['btn-apply-filters', 'btn-apply-filters-mobile'].forEach(id => {
            const btn = document.getElementById(id);
            if (btn) {
                btn.addEventListener('click', () => {
                    aplicarFiltros({ pushState: true });
                });
            }
        });

        // ----------------------------------------------------------------
        // Suporte a Navegação de Histórico (Voltar / Avançar no Navegador)
        // ----------------------------------------------------------------
        window.addEventListener('popstate', () => {
            restaurarFiltrosDaUrl();
            aplicarFiltros({ pushState: false });
        });

        // ----------------------------------------------------------------
        // Visibilidade do Botão Flutuante (FAB) no Mobile
        // ----------------------------------------------------------------
        function handleFabVisibility() {
            if (!filterFab || !listaProdutos) return;
            const rect = listaProdutos.getBoundingClientRect();
            filterFab.classList.toggle('filter-fab--visible', rect.top < window.innerHeight && rect.bottom > 0);
        }
        window.addEventListener('scroll', handleFabVisibility, { passive: true });

        // ----------------------------------------------------------------
        // Inicialização
        // ----------------------------------------------------------------
        const { minBound, maxBound } = getPriceBounds();
        updateAllPriceControls(minBound, maxBound);

        const hasUrlFilters = restaurarFiltrosDaUrl();
        if (hasUrlFilters) {
            aplicarFiltros({ pushState: false });
        } else {
            countActiveFilters();
        }

        handleFabVisibility();
    });
</script>
<?= $this->endSection() ?>