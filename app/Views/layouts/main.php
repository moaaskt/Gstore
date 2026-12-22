<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="G'Store — Streetwear brasileiro em tiragem limitada.">
    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-token-hash" content="<?= csrf_hash() ?>">

    <title>G'Store | <?= $this->renderSection('title') ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/images/favicon.svg') ?>">
    <link rel="icon" type="image/png" sizes="512x512" href="<?= base_url('assets/images/favicon.png') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/images/favicon.png') ?>">

    <!-- OpenGraph (Facebook, WhatsApp, LinkedIn) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="G'Store">
    <meta property="og:title" content="G'Store | <?= $this->renderSection('title') ?>">
    <meta property="og:description" content="<?= esc($ogDescription ?? "G'Store — Streetwear brasileiro em tiragem limitada.") ?>">
    <meta property="og:image" content="<?= esc($ogImage ?? base_url('assets/images/og-image.jpg')) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="<?= current_url() ?>">
    <meta property="og:locale" content="pt_BR">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="G'Store | <?= $this->renderSection('title') ?>">
    <meta name="twitter:description" content="<?= esc($ogDescription ?? "G'Store — Streetwear brasileiro em tiragem limitada.") ?>">
    <meta name="twitter:image" content="<?= esc($ogImage ?? base_url('assets/images/og-image.jpg')) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wdth,wght@12..96,75..100,400..800&family=Archivo:wght@400;500;600;700&family=Caveat+Brush&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/shop.css') ?>">
</head>

<body>

    <?php
    $carrinhoSessao = session()->get('carrinho') ?? [];
    $totalItens     = 0;
    $subtotalSacola = 0.0;
    foreach ($carrinhoSessao as $itemSacola) {
        $totalItens     += (int) ($itemSacola['quantidade'] ?? 0);
        $subtotalSacola += (float) ($itemSacola['preco'] ?? 0) * (int) ($itemSacola['quantidade'] ?? 0);
    }
    $categoriasNav = $categorias ?? [];
    ?>

    <!-- ===== ANNOUNCEMENT ===== -->
    <div class="ed-announce">Pix com <b>5% off</b> · Frete grátis em produtos selecionados · Tiragem limitada</div>

    <!-- ===== NAVBAR EDITORIAL ===== -->
    <nav class="navbar-gstore">
        <div class="container ed-nav">
            <a class="ed-logo" href="<?= site_url('/') ?>" aria-label="G'Store — início"><img class="ed-logo-img" src="<?= base_url('assets/images/logo-gstore.svg') ?>" alt="G'STORE"></a>

            <?php if (!empty($categoriasNav)): ?>
                <div class="ed-cats d-none d-lg-flex" aria-label="Categorias">
                    <a href="<?= site_url('/') ?>" class="hot">Lançamentos</a>
                    <?php foreach (array_slice($categoriasNav, 0, 5) as $categoriaNav): ?>
                        <a href="<?= site_url('categoria/' . $categoriaNav['id']) ?>"
                           class="<?= (!empty($categoriaAtivaId) && $categoriaAtivaId == $categoriaNav['id']) ? 'active' : '' ?>">
                            <?= esc($categoriaNav['nome']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="ed-nav-icons">
                <button type="button" class="ed-icon-btn" id="btn-open-search" aria-label="Buscar">
                    <i class="bi bi-search"></i>
                </button>

                <a href="<?= site_url('minha-conta/favoritos') ?>" class="ed-icon-btn" id="btn-wishlist-nav" title="Lista de Desejos" aria-label="Favoritos">
                    <i class="bi bi-heart"></i>
                    <span class="wishlist-badge" id="badge-favoritos-nav" style="display: none;">0</span>
                </a>

                <a href="<?= site_url('carrinho') ?>" class="ed-icon-btn" id="btn-cart-nav" title="Sacola" aria-label="Abrir sacola">
                    <i class="bi bi-bag"></i>
                    <span class="ed-bag-count" id="badge-carrinho-nav" style="<?= $totalItens > 0 ? '' : 'display:none;' ?>"><?= $totalItens ?></span>
                </a>

                <?php if (session()->get('isLoggedIn')): ?>
                    <div class="dropdown">
                        <button class="ed-user-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="btn-user-dropdown">
                            <i class="bi bi-person"></i>
                            <span class="d-none d-md-inline"><?= esc(session()->get('nome')) ?></span>
                            <i class="bi bi-chevron-down small"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" style="min-width:200px;">
                            <li class="px-3 py-2 border-bottom">
                                <small class="text-muted d-block">Logado como</small>
                                <strong class="fs-6"><?= esc(session()->get('nome')) ?></strong>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="<?= site_url('minha-conta/pedidos') ?>">
                                    <i class="bi bi-receipt text-primary"></i> Meus Pedidos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="<?= site_url('minha-conta/favoritos') ?>">
                                    <i class="bi bi-heart-fill text-danger"></i> Lista de Desejos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="<?= site_url('minha-conta/enderecos') ?>">
                                    <i class="bi bi-geo-alt-fill text-primary"></i> Endereços
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="<?= site_url('minha-conta/perfil') ?>">
                                    <i class="bi bi-person-gear text-primary"></i> Meu Perfil
                                </a>
                            </li>
                            <?php if (session()->get('role') === 'admin'): ?>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="<?= site_url('admin/dashboard') ?>">
                                        <i class="bi bi-speedometer2 text-primary"></i> Painel Admin
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger" href="<?= site_url('logout') ?>">
                                    <i class="bi bi-box-arrow-right"></i> Sair
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="ed-user-btn d-none d-sm-inline-flex" id="btn-login-nav">Entrar</a>
                    <a href="<?= site_url('registrar') ?>" class="ed-user-btn solid d-none d-md-inline-flex" id="btn-register-nav">Criar Conta</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- ===== FLASH MESSAGES ===== -->
    <?php if (session()->getFlashdata('success') || session()->getFlashdata('error')): ?>
        <div class="container mt-3">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="flash-alert alert-success alert d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="flash-alert alert-danger alert d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- ===== CONTENT ===== -->
    <main class="container py-4">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Toast Container -->
    <div id="gstore-toast-container"></div>

    <!-- ===== FOOTER EDITORIAL ===== -->
    <footer class="ed-footer">
        <div class="container">
            <div class="ed-foot-grid">
                <div>
                    <a class="ed-logo" href="<?= site_url('/') ?>" aria-label="G'Store — início"><img class="ed-logo-img" src="<?= base_url('assets/images/logo-gstore-claro.svg') ?>" alt="G'STORE"></a>
                    <p>Streetwear brasileiro em tiragem limitada. Desenhado na rua, feito pra durar nela.</p>
                </div>
                <div>
                    <h3>Loja</h3>
                    <ul>
                        <li><a href="<?= site_url('/') ?>">Lançamentos</a></li>
                        <?php foreach (array_slice($categoriasNav, 0, 4) as $categoriaFoot): ?>
                            <li><a href="<?= site_url('categoria/' . $categoriaFoot['id']) ?>"><?= esc($categoriaFoot['nome']) ?></a></li>
                        <?php endforeach; ?>
                        <li><a href="<?= site_url('carrinho') ?>">Minha sacola</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Minha conta</h3>
                    <ul>
                        <li><a href="<?= site_url('minha-conta/pedidos') ?>">Meus pedidos</a></li>
                        <li><a href="<?= site_url('minha-conta/favoritos') ?>">Lista de desejos</a></li>
                        <li><a href="<?= site_url('minha-conta/enderecos') ?>">Endereços</a></li>
                        <li><a href="<?= site_url('minha-conta/perfil') ?>">Meu perfil</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Acesso</h3>
                    <ul>
                        <?php if (session()->get('isLoggedIn')): ?>
                            <li><a href="<?= site_url('checkout') ?>">Finalizar compra</a></li>
                            <li><a href="<?= site_url('logout') ?>">Sair</a></li>
                        <?php else: ?>
                            <li><a href="<?= site_url('login') ?>">Entrar</a></li>
                            <li><a href="<?= site_url('registrar') ?>">Criar conta</a></li>
                        <?php endif; ?>
                        <li><a href="<?= site_url('busca') ?>">Buscar produtos</a></li>
                    </ul>
                </div>
            </div>
            <div class="ed-pay-row">
                <div class="ed-pay-info">
                    <b>Formas de pagamento</b>
                    <span>Pix com <i>5% off</i> · cartão de crédito em até 12x</span>
                </div>
                <div class="ed-pay" role="list" aria-label="Formas de pagamento aceitas: Pix, Visa, Mastercard, American Express, Elo e Hipercard">
                    <span class="pay-badge pix" role="listitem" title="Pix">
                        <svg viewBox="0 0 74 26" aria-hidden="true"><path fill="#32BCAD" d="M13 1.8 24.2 13 13 24.2 1.8 13Z"/><path fill="#fff" d="M13 6.6 19.4 13 13 19.4 6.6 13Z"/><path fill="#32BCAD" d="M13 9.7 16.3 13 13 16.3 9.7 13Z"/><text x="29" y="18.5" font-family="Archivo,Arial,sans-serif" font-size="14" font-weight="800" fill="#0B3D39">pix</text></svg>
                    </span>
                    <span class="pay-badge" role="listitem" title="Visa">
                        <svg viewBox="0 0 52 18" aria-hidden="true"><text x="1" y="15" font-family="Archivo,Arial,sans-serif" font-size="17" font-weight="900" font-style="italic" letter-spacing="1" fill="#1A1F71">VISA</text></svg>
                    </span>
                    <span class="pay-badge" role="listitem" title="Mastercard">
                        <svg viewBox="0 0 44 26" aria-hidden="true"><circle cx="17" cy="13" r="10" fill="#EB001B"/><circle cx="27" cy="13" r="10" fill="#F79E1B" fill-opacity=".85"/></svg>
                    </span>
                    <span class="pay-badge" role="listitem" title="American Express">
                        <svg viewBox="0 0 58 18" aria-hidden="true"><rect width="58" height="18" rx="2" fill="#2E77BC"/><text x="29" y="13" text-anchor="middle" font-family="Archivo,Arial,sans-serif" font-size="9.5" font-weight="900" letter-spacing=".5" fill="#fff">AMEX</text></svg>
                    </span>
                    <span class="pay-badge" role="listitem" title="Elo">
                        <svg viewBox="0 0 48 22" aria-hidden="true"><path fill="#FFCB05" d="M6 3a8 8 0 0 1 8 8H6Z"/><path fill="#00A4E0" d="M6 19a8 8 0 0 1 0-16v16Z" opacity=".9"/><path fill="#EF4123" d="M14 19a8 8 0 0 1-8-8h8Z"/><text x="19" y="16.5" font-family="Archivo,Arial,sans-serif" font-size="14" font-weight="900" fill="#111">elo</text></svg>
                    </span>
                    <span class="pay-badge" role="listitem" title="Hipercard">
                        <svg viewBox="0 0 72 18" aria-hidden="true"><text x="1" y="14.5" font-family="Archivo,Arial,sans-serif" font-size="13.5" font-weight="900" font-style="italic" fill="#B3131B">Hipercard</text></svg>
                    </span>
                </div>
            </div>
            <div class="ed-foot-base">
                <span>© <?= date('Y') ?> G'Store — Todos os direitos reservados · Feito no Brasil</span>
                <span>Compra protegida · seus dados de pagamento não ficam salvos na loja</span>
            </div>
        </div>
    </footer>

    <!-- ===== DRAWER DA SACOLA ===== -->
    <div class="ed-scrim" id="ed-scrim"></div>
    <aside class="ed-drawer" id="ed-drawer" role="dialog" aria-label="Sacola de compras" aria-hidden="true">
        <div class="ed-drawer-head">
            <h2>Sua sacola <span id="ed-drawer-count"><?= $totalItens > 0 ? '(' . $totalItens . ')' : '' ?></span></h2>
            <button type="button" class="ed-icon-btn" id="btn-close-drawer" aria-label="Fechar sacola">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="ed-ship" id="ed-ship-box">
            Produtos com <b>frete grátis</b> vêm sinalizados na vitrine. O frete final é calculado no carrinho.
        </div>
        <div class="ed-drawer-items" id="ed-drawer-items">
            <?php if (empty($carrinhoSessao)): ?>
                <div class="ed-drawer-empty">
                    <b>Sacola vazia</b>
                    Ainda não tem nada aqui. Bora resolver isso?
                </div>
            <?php else: ?>
                <?php foreach ($carrinhoSessao as $cartKey => $item): ?>
                    <?php
                    $imgItem = $item['imagem'] ?? '';
                    $imgUrl  = $imgItem === ''
                        ? base_url('uploads/produtos/sem_imagem.png')
                        : (strpos($imgItem, 'http') === 0 ? $imgItem : base_url('uploads/produtos/' . $imgItem));
                    ?>
                    <div class="ed-ditem">
                        <img src="<?= esc($imgUrl) ?>" alt="<?= esc($item['nome'] ?? '') ?>">
                        <div>
                            <b><?= esc($item['nome'] ?? '') ?></b>
                            <?php if (!empty($item['nome_variacao'])): ?>
                                <div class="meta"><?= esc($item['nome_variacao']) ?></div>
                            <?php endif; ?>
                            <div class="ed-qty">
                                <button type="button" data-ed-qty="-1" data-cart-key="<?= esc($cartKey) ?>" aria-label="Diminuir quantidade">−</button>
                                <span><?= (int) $item['quantidade'] ?></span>
                                <button type="button" data-ed-qty="1" data-cart-key="<?= esc($cartKey) ?>" aria-label="Aumentar quantidade">+</button>
                            </div>
                        </div>
                        <div class="ed-ditem-right">
                            <span class="ed-price">R$ <?= esc(number_format((float) $item['preco'] * (int) $item['quantidade'], 2, ',', '.')) ?></span>
                            <button type="button" class="ed-remove" data-ed-remove data-cart-key="<?= esc($cartKey) ?>">Remover</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="ed-drawer-foot" id="ed-drawer-foot" style="<?= empty($carrinhoSessao) ? 'display:none;' : '' ?>">
            <div class="ed-row"><span>Subtotal</span><span class="ed-price" id="ed-drawer-subtotal">R$ <?= esc(number_format($subtotalSacola, 2, ',', '.')) ?></span></div>
            <div class="ed-row"><span>Frete</span><span id="ed-drawer-frete">calculado no carrinho</span></div>
            <div class="ed-row ed-total"><span>Total</span><span class="ed-price" id="ed-drawer-total">R$ <?= esc(number_format($subtotalSacola, 2, ',', '.')) ?></span></div>
            <a href="<?= site_url('carrinho') ?>" class="ed-btn ed-btn-accent">Ver carrinho e finalizar</a>
            <small>Pix com 5% off · Cupom e frete no carrinho</small>
        </div>
    </aside>

    <!-- ===== BUSCA OVERLAY ===== -->
    <div class="ed-search" id="ed-search" role="dialog" aria-label="Buscar produtos" aria-hidden="true">
        <div class="ed-search-inner">
            <div class="ed-search-top">
                <span class="ed-logo"><img class="ed-logo-img" src="<?= base_url('assets/images/logo-gstore.svg') ?>" alt="G'STORE"></span>
                <button type="button" class="ed-icon-btn" id="btn-close-search" aria-label="Fechar busca">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <?= form_open('busca', ['method' => 'get', 'id' => 'form-busca']) ?>
                <div class="ed-search-box">
                    <i class="bi bi-search"></i>
                    <input type="search" name="termo" id="input-busca" placeholder="Busca aí…"
                           aria-label="Buscar produtos" autocomplete="off"
                           value="<?= esc(isset($termoBusca) ? $termoBusca : '') ?>">
                </div>
            <?= form_close() ?>
            <?php if (!empty($categoriasNav)): ?>
                <div class="ed-popular">
                    <span>Em alta</span>
                    <?php foreach (array_slice($categoriasNav, 0, 5) as $categoriaChip): ?>
                        <button type="button" class="ed-chip" data-ed-search-chip="<?= esc($categoriaChip['nome']) ?>"><?= esc($categoriaChip['nome']) ?></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="ed-sresults" id="ed-search-results"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    <!-- Global Wishlist, Toast, Drawer & Search Engine -->
    <script>
    const GSTORE_URLS = {
        buscaApi: '<?= site_url('api/produtos/busca') ?>',
        produto: '<?= site_url('produto/') ?>',
        adicionar: '<?= site_url('carrinho/adicionar') ?>',
        atualizar: '<?= site_url('carrinho/atualizar') ?>',
        remover: '<?= site_url('carrinho/remover/') ?>',
        uploads: '<?= base_url('uploads/produtos/') ?>',
        semImagem: '<?= base_url('uploads/produtos/sem_imagem.png') ?>'
    };

    function edEscapeHtml(valor) {
        return String(valor ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
    }
    function edBrl(valor) {
        return Number(valor || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    }
    function edCsrf() {
        const name = document.querySelector('meta[name="csrf-token-name"]')?.content;
        const hash = document.querySelector('meta[name="csrf-token-hash"]')?.content;
        return { name, hash };
    }
    async function edPostForm(url, dados) {
        const formData = new FormData();
        Object.entries(dados).forEach(([k, v]) => formData.append(k, v));
        const csrf = edCsrf();
        if (csrf.name && csrf.hash) formData.append(csrf.name, csrf.hash);
        const res = await fetch(url, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        return res.json();
    }

    function showGstoreToast(mensagem, tipo = 'success') {
        const container = document.getElementById('gstore-toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = 'gstore-toast';
        const icon = tipo === 'success' ? 'bi-check-circle-fill' : 'bi-info-circle-fill';
        toast.innerHTML = `
            <i class="bi ${icon} fs-4"></i>
            <div class="flex-grow-1 small fw-semibold">${edEscapeHtml(mensagem)}</div>
            <button type="button" class="btn-close btn-sm ms-auto" aria-label="Fechar"></button>`;
        toast.querySelector('.btn-close').addEventListener('click', () => toast.remove());
        container.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-10px)';
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }

    async function toggleGstoreFavorito(produtoId, btnElement) {
        if (!produtoId) return;
        try {
            const formData = new FormData();
            formData.append('produto_id', produtoId);
            const res = await fetch('<?= site_url('api/favoritos/toggle') ?>', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();
            if (data.auth_required) {
                showGstoreToast('Faça login para salvar seus produtos favoritos!', 'info');
                setTimeout(() => window.location.href = '<?= site_url('login') ?>', 1200);
                return;
            }
            if (!data.ok) {
                showGstoreToast(data.erro || 'Erro ao atualizar favoritos.', 'error');
                return;
            }
            document.querySelectorAll(`.btn-favorite-toggle[data-produto-id="${produtoId}"]`).forEach(btn => {
                const icon = btn.querySelector('i');
                btn.classList.toggle('is-favorite', !!data.adicionado);
                if (icon) icon.className = data.adicionado ? 'bi bi-heart-fill heart-animate' : 'bi bi-heart';
            });
            const badge = document.getElementById('badge-favoritos-nav');
            if (badge) {
                badge.textContent = data.total;
                badge.style.display = data.total > 0 ? 'grid' : 'none';
            }
            showGstoreToast(data.mensagem, 'success');
        } catch (e) {
            console.error(e);
            showGstoreToast('Erro na conexão. Tente novamente.', 'error');
        }
    }

    /* ---------- Drawer da sacola ---------- */
    const edDrawer = document.getElementById('ed-drawer');
    const edScrim  = document.getElementById('ed-scrim');
    const edSearch = document.getElementById('ed-search');

    function edOpenDrawer() {
        edDrawer.classList.add('on');
        edScrim.classList.add('on');
        edDrawer.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
    function edCloseDrawer() {
        edDrawer.classList.remove('on');
        edScrim.classList.remove('on');
        edDrawer.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }
    function edOpenSearch() {
        edSearch.classList.add('on');
        edSearch.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        setTimeout(() => document.getElementById('input-busca')?.focus(), 120);
    }
    function edCloseSearch() {
        edSearch.classList.remove('on');
        edSearch.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function edRenderSacola(data) {
        const itemsBox = document.getElementById('ed-drawer-items');
        const foot     = document.getElementById('ed-drawer-foot');
        const badge    = document.getElementById('badge-carrinho-nav');
        const countEl  = document.getElementById('ed-drawer-count');
        const itens    = data.itens || [];
        const totais   = data.totais || {};

        if (badge) {
            badge.textContent = data.total_itens || 0;
            badge.style.display = (data.total_itens || 0) > 0 ? 'grid' : 'none';
        }
        if (countEl) countEl.textContent = (data.total_itens || 0) > 0 ? `(${data.total_itens})` : '';

        if (!itens.length) {
            itemsBox.innerHTML = `<div class="ed-drawer-empty"><b>Sacola vazia</b>Ainda não tem nada aqui. Bora resolver isso?</div>`;
            if (foot) foot.style.display = 'none';
            return;
        }

        itemsBox.innerHTML = itens.map(item => `
            <div class="ed-ditem">
                <img src="${edEscapeHtml(item.imagem_url)}" alt="${edEscapeHtml(item.nome)}">
                <div>
                    <b>${edEscapeHtml(item.nome)}</b>
                    ${item.nome_variacao ? `<div class="meta">${edEscapeHtml(item.nome_variacao)}</div>` : ''}
                    <div class="ed-qty">
                        <button type="button" data-ed-qty="-1" data-cart-key="${edEscapeHtml(item.cart_key)}" aria-label="Diminuir quantidade">−</button>
                        <span>${item.quantidade}</span>
                        <button type="button" data-ed-qty="1" data-cart-key="${edEscapeHtml(item.cart_key)}" aria-label="Aumentar quantidade">+</button>
                    </div>
                </div>
                <div class="ed-ditem-right">
                    <span class="ed-price">${edBrl(item.subtotal_item)}</span>
                    <button type="button" class="ed-remove" data-ed-remove data-cart-key="${edEscapeHtml(item.cart_key)}">Remover</button>
                </div>
            </div>`).join('');

        if (foot) foot.style.display = '';
        document.getElementById('ed-drawer-subtotal').textContent = edBrl(totais.subtotal);
        document.getElementById('ed-drawer-total').textContent = edBrl(totais.total);
        document.getElementById('ed-drawer-frete').textContent = totais.tem_frete_gratis
            ? 'Grátis'
            : (Number(totais.frete) > 0 ? edBrl(totais.frete) : 'calculado no carrinho');
        document.getElementById('ed-ship-box').innerHTML = totais.tem_frete_gratis
            ? 'Você ganhou <b>frete grátis</b> nesta sacola.'
            : 'Produtos com <b>frete grátis</b> vêm sinalizados na vitrine. O frete final é calculado no carrinho.';
    }

    async function edQuickAdd(produtoId, btn) {
        if (!produtoId || btn.disabled) return;
        const textoOriginal = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Adicionando…';
        try {
            const data = await edPostForm(GSTORE_URLS.adicionar, { produto_id: produtoId, quantidade: 1 });
            if (!data.ok) {
                showGstoreToast(data.erro || 'Não deu pra adicionar.', 'error');
                if ((data.erro || '').toLowerCase().includes('varia')) {
                    setTimeout(() => window.location.href = GSTORE_URLS.produto + produtoId, 900);
                }
                return;
            }
            edRenderSacola(data);
            edOpenDrawer();
        } catch (e) {
            console.error(e);
            showGstoreToast('Erro na conexão. Tente novamente.', 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = textoOriginal;
        }
    }

    document.addEventListener('DOMContentLoaded', async function () {
        document.getElementById('btn-open-search')?.addEventListener('click', edOpenSearch);
        document.getElementById('btn-close-search')?.addEventListener('click', edCloseSearch);
        document.getElementById('btn-close-drawer')?.addEventListener('click', edCloseDrawer);
        edScrim?.addEventListener('click', edCloseDrawer);
        document.getElementById('btn-cart-nav')?.addEventListener('click', e => {
            e.preventDefault();
            edOpenDrawer();
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') { edCloseDrawer(); edCloseSearch(); }
        });

        /* Quick-add + quantidade/remover do drawer (delegação) */
        document.addEventListener('click', async function (e) {
            const quickBtn = e.target.closest('[data-ed-quick-add]');
            if (quickBtn) {
                e.preventDefault();
                e.stopPropagation();
                edQuickAdd(quickBtn.getAttribute('data-ed-quick-add'), quickBtn);
                return;
            }
            const qtyBtn = e.target.closest('[data-ed-qty]');
            if (qtyBtn) {
                const itemEl = qtyBtn.closest('.ed-ditem');
                const atual = parseInt(itemEl?.querySelector('.ed-qty span')?.textContent || '1', 10);
                const nova = atual + parseInt(qtyBtn.getAttribute('data-ed-qty'), 10);
                try {
                    const data = nova < 1
                        ? await edPostForm(GSTORE_URLS.remover + encodeURIComponent(qtyBtn.getAttribute('data-cart-key')), {})
                        : await edPostForm(GSTORE_URLS.atualizar, { cart_key: qtyBtn.getAttribute('data-cart-key'), quantidade: nova });
                    if (data.ok) edRenderSacola(data);
                    else showGstoreToast(data.erro || 'Não deu pra atualizar.', 'error');
                } catch (err) { showGstoreToast('Erro na conexão. Tente novamente.', 'error'); }
                return;
            }
            const removeBtn = e.target.closest('[data-ed-remove]');
            if (removeBtn) {
                try {
                    const data = await edPostForm(GSTORE_URLS.remover + encodeURIComponent(removeBtn.getAttribute('data-cart-key')), {});
                    if (data.ok) edRenderSacola(data);
                } catch (err) { showGstoreToast('Erro na conexão. Tente novamente.', 'error'); }
                return;
            }
            const favBtn = e.target.closest('.btn-favorite-toggle');
            if (favBtn) {
                e.preventDefault();
                e.stopPropagation();
                toggleGstoreFavorito(favBtn.getAttribute('data-produto-id'), favBtn);
            }
        });

        /* Busca overlay: sugestões ao vivo no endpoint existente */
        const inputBusca = document.getElementById('input-busca');
        const resultsBox = document.getElementById('ed-search-results');
        let searchTimer = null;
        let searchAbort = null;

        async function edBuscarSugestoes(termo) {
            if (!resultsBox) return;
            if (termo.length < 2) { resultsBox.innerHTML = ''; return; }
            if (searchAbort) searchAbort.abort();
            searchAbort = new AbortController();
            try {
                const res = await fetch(`${GSTORE_URLS.buscaApi}?termo=${encodeURIComponent(termo)}`, { signal: searchAbort.signal });
                const produtos = await res.json();
                if (!Array.isArray(produtos) || produtos.length === 0) {
                    resultsBox.innerHTML = `<div class="ed-sempty">Nada pra <b>"${edEscapeHtml(termo)}"</b> por aqui. Tenta outro nome ou uma categoria.</div>`;
                    return;
                }
                resultsBox.innerHTML = produtos.slice(0, 8).map(p => {
                    const img = !p.imagem ? GSTORE_URLS.semImagem
                        : (String(p.imagem).startsWith('http') ? p.imagem : GSTORE_URLS.uploads + p.imagem);
                    return `<a class="ed-sresult" href="${GSTORE_URLS.produto}${p.id}">
                        <img src="${edEscapeHtml(img)}" alt="${edEscapeHtml(p.nome)}">
                        <span><b>${edEscapeHtml(p.nome)}</b><small>${edEscapeHtml(p.categoria_nome ?? '')}</small></span>
                        <span class="ed-price">${edBrl(p.preco)}</span>
                    </a>`;
                }).join('');
            } catch (err) {
                if (err.name !== 'AbortError') resultsBox.innerHTML = '';
            }
        }

        document.getElementById('form-busca')?.addEventListener('submit', () => {
            // Na vitrine o submit atualiza a grade via AJAX; fecha o overlay pra mostrar.
            if (document.getElementById('lista-produtos')) edCloseSearch();
        });
        inputBusca?.addEventListener('input', () => {
            clearTimeout(searchTimer);
            const termo = inputBusca.value.trim();
            searchTimer = setTimeout(() => edBuscarSugestoes(termo), 250);
        });
        document.querySelectorAll('[data-ed-search-chip]').forEach(chip => {
            chip.addEventListener('click', () => {
                if (!inputBusca) return;
                inputBusca.value = chip.getAttribute('data-ed-search-chip');
                inputBusca.dispatchEvent(new Event('input', { bubbles: true }));
                inputBusca.focus();
            });
        });

        /* Favoritos: estado inicial */
        try {
            const res = await fetch('<?= site_url('api/favoritos/ids') ?>');
            const data = await res.json();
            if (data.ok && Array.isArray(data.ids)) {
                data.ids.forEach(id => {
                    document.querySelectorAll(`.btn-favorite-toggle[data-produto-id="${id}"]`).forEach(btn => {
                        btn.classList.add('is-favorite');
                        const icon = btn.querySelector('i');
                        if (icon) icon.className = 'bi bi-heart-fill';
                    });
                });
                const badge = document.getElementById('badge-favoritos-nav');
                if (badge) {
                    badge.textContent = data.total;
                    badge.style.display = data.total > 0 ? 'grid' : 'none';
                }
            }
        } catch (e) {}
    });
    </script>
    <?= $this->renderSection('scripts') ?>
</body>

</html>
