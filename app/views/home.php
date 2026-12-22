<?php
$campeonatos = isset($dados) && is_array($dados) ? $dados : [];
$escape = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0c1110">
    <title>Radar do Futebol | Campeonatos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container py-2">
        <a class="navbar-brand" href="/home"><span class="brand-mark">R</span>RADAR<span class="text-success">.</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Abrir menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <a class="nav-link active" href="/home">Campeonatos</a>
                <a class="nav-link" href="/artilharia">Artilharia</a>
                <a class="btn btn-outline-light btn-sm px-3 ms-lg-2" href="/login">Criar conta</a>
            </div>
        </div>
    </div>
</nav>
<main>
    <section class="hero">
        <div class="container">
            <p class="eyebrow mb-3">Futebol brasileiro em foco</p>
            <h1>A temporada começa <span>aqui.</span></h1>
            <p class="text-muted-custom fs-5 mt-4 mb-4" style="max-width: 590px">Acompanhe os campeonatos e descubra quem está fazendo a diferença dentro de campo.</p>
            <a class="btn btn-accent btn-lg px-4" href="/artilharia">Ver artilharia <span aria-hidden="true">↗</span></a>
        </div>
    </section>
    <section class="section-space">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div><p class="eyebrow mb-2">No radar</p><h2 class="h1 fw-bold mb-0">Campeonatos</h2></div>
                <p class="text-muted-custom mb-1"><?= count($campeonatos) ?> competições disponíveis</p>
            </div>
            <div class="row g-3">
                <?php if ($campeonatos === []): ?>
                    <div class="col-12"><div class="surface-card"><p class="text-muted-custom mb-0">Não foi possível carregar os campeonatos agora.</p></div></div>
                <?php else: ?>
                    <?php foreach ($campeonatos as $campeonato): ?>
                        <?php
                        $nome = $campeonato['nome_popular'] ?? $campeonato['nome'] ?? 'Campeonato';
                        $edicao = $campeonato['edicao_atual']['nome_popular'] ?? $campeonato['edicao_atual']['nome'] ?? '';
                        $fase = $campeonato['fase_atual']['nome'] ?? '';
                        $rodada = $campeonato['rodada_atual']['nome'] ?? '';
                        $status = $campeonato['status'] ?? '';
                        $logo = $campeonato['logo'] ?? '';
                        $id = $campeonato['campeonato_id'] ?? '';
                        ?>
                        <div class="col-md-6 col-xl-4">
                            <article class="surface-card championship-card" role="button" tabindex="0"
                                data-title="<?= $escape($nome) ?>"
                                data-edition="<?= $escape($edicao ?: 'Edição não informada') ?>"
                                data-phase="<?= $escape($fase ?: 'Fase não informada') ?>"
                                data-round="<?= $escape($rodada ?: 'Rodada não informada') ?>"
                                data-status="<?= $escape($status ? ucfirst($status) : 'Status não informado') ?>"
                                data-artilharia="<?= $id === 10 || $id === '10' ? 'true' : 'false' ?>">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <span class="icon-tile" aria-hidden="true">🏆</span>
                                    <span class="card-kicker"><?= $escape($campeonato['regiao'] ?? 'Brasil') ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-3 mt-4">
                                    <?php if ($logo !== ''): ?><img src="<?= $escape($logo) ?>" alt="" width="48" height="48" loading="lazy" style="object-fit:contain"><?php endif; ?>
                                    <div><h3 class="h4 mb-1"><?= $escape($nome) ?></h3><?php if ($edicao !== ''): ?><p class="text-muted-custom small mb-0"><?= $escape($edicao) ?></p><?php endif; ?></div>
                                </div>
                                <div class="d-flex flex-wrap gap-2 mt-4">
                                    <?php if ($fase !== ''): ?><span class="badge rounded-pill text-bg-dark border"><?= $escape($fase) ?></span><?php endif; ?>
                                    <?php if ($rodada !== ''): ?><span class="badge rounded-pill text-bg-dark border"><?= $escape($rodada) ?></span><?php endif; ?>
                                    <?php if ($status !== ''): ?><span class="badge rounded-pill text-bg-dark border"><?= $escape(ucfirst($status)) ?></span><?php endif; ?>
                                </div>
                                <span class="d-inline-block mt-3 small text-success fw-semibold">Ver detalhes →</span>
                            </article>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
<div class="modal fade" id="championshipModal" tabindex="-1" aria-labelledby="championshipModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content surface-card">
        <div class="modal-header border-0"><div><p class="eyebrow mb-1">Detalhes da competição</p><h2 class="modal-title h4" id="championshipModalTitle"></h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
        <div class="modal-body pt-0">
            <dl class="row mb-0">
                <dt class="col-4 text-muted-custom">Edição</dt><dd class="col-8" id="championshipEdition"></dd>
                <dt class="col-4 text-muted-custom">Fase</dt><dd class="col-8" id="championshipPhase"></dd>
                <dt class="col-4 text-muted-custom">Rodada</dt><dd class="col-8" id="championshipRound"></dd>
                <dt class="col-4 text-muted-custom">Status</dt><dd class="col-8" id="championshipStatus"></dd>
            </dl>
        </div>
        <div class="modal-footer border-0" id="championshipActions"><button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Fechar</button><a class="btn btn-accent" href="/artilharia">Ver artilharia</a></div>
    </div></div>
</div>
<footer class="py-4"><div class="container d-flex flex-wrap justify-content-between gap-2"><span class="fw-bold text-light">RADAR<span class="text-success">.</span></span><small>Futebol brasileiro em foco</small></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
    const championshipModal = new bootstrap.Modal(document.getElementById('championshipModal'));
    const championshipActions = document.getElementById('championshipActions');
    const artilhariaLink = championshipActions.querySelector('a');

    function showChampionship(card) {
        document.getElementById('championshipModalTitle').textContent = card.dataset.title;
        document.getElementById('championshipEdition').textContent = card.dataset.edition;
        document.getElementById('championshipPhase').textContent = card.dataset.phase;
        document.getElementById('championshipRound').textContent = card.dataset.round;
        document.getElementById('championshipStatus').textContent = card.dataset.status;
        artilhariaLink.hidden = card.dataset.artilharia !== 'true';
        championshipModal.show();
    }

    document.querySelectorAll('.championship-card').forEach((card) => {
        card.addEventListener('click', () => showChampionship(card));
        card.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                showChampionship(card);
            }
        });
    });
</script>
</body>
</html>
