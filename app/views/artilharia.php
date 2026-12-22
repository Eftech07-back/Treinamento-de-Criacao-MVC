<?php
$artilheiros = isset($dados) && is_array($dados) ? $dados : [];
$escape = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0c1110">
    <title>Artilharia | Radar do Futebol</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container py-2">
        <a class="navbar-brand" href="/home"><span class="brand-mark">R</span>RADAR<span class="text-success">.</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Abrir menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav"><div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
            <a class="nav-link" href="/home">Campeonatos</a>
            <a class="nav-link active" href="/artilharia">Artilharia</a>
            <a class="btn btn-outline-light btn-sm px-3 ms-lg-2" href="/login">Criar conta</a>
        </div></div>
    </div>
</nav>
<main>
    <section class="section-space">
        <div class="container">
            <p class="eyebrow mb-2">Campeonato Brasileiro</p>
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div><h1 class="display-4 fw-bold mb-2">Artilharia</h1><p class="text-muted-custom mb-0">Quem balança a rede e sobe no ranking.</p></div>
                <span class="badge rounded-pill text-bg-success px-3 py-2"><?= count($artilheiros) ?> jogadores</span>
            </div>
            <div class="surface-card p-0 overflow-hidden">
                <div class="p-4 border-bottom" style="border-color:var(--line)!important">
                    <h2 class="h5 mb-1">Goleadores</h2>
                    <p class="text-muted-custom small mb-0">Ranking de gols do Campeonato Brasileiro</p>
                </div>
                <div class="table-responsive">
                    <table class="table table-dark-custom align-middle mb-0">
                        <thead><tr><th class="ps-4">POS.</th><th>JOGADOR</th><th>CLUBE</th><th class="text-end pe-4">GOLS</th></tr></thead>
                        <tbody>
                        <?php if ($artilheiros === []): ?>
                            <tr><td colspan="4" class="text-center text-muted-custom py-5">A artilharia não está disponível no momento.</td></tr>
                        <?php else: ?>
                            <?php foreach ($artilheiros as $indice => $artilheiro): ?>
                                <?php
                                $jogador = $artilheiro['atleta'] ?? $artilheiro['jogador'] ?? [];
                                $clube = $artilheiro['time'] ?? $artilheiro['clube'] ?? [];
                                $nomeJogador = is_array($jogador)
                                    ? ($jogador['nome_popular'] ?? $jogador['nome'] ?? $jogador['nome_completo'] ?? 'Jogador')
                                    : $jogador;
                                $nomeClube = is_array($clube)
                                    ? ($clube['nome_popular'] ?? $clube['nome'] ?? 'Clube')
                                    : $clube;
                                $escudo = is_array($clube) ? ($clube['escudo'] ?? $clube['logo'] ?? '') : '';
                                $posicao = $artilheiro['posicao'] ?? ($indice + 1);
                                $gols = $artilheiro['gols'] ?? 0;
                                ?>
                                <tr>
                                    <td class="ps-4"><span class="badge rounded-pill text-bg-dark border"><?= $escape($posicao) ?></span></td>
                                    <td class="fw-semibold"><?= $escape($nomeJogador) ?></td>
                                    <td><div class="d-flex align-items-center gap-2">
                                        <?php if ($escudo !== ''): ?><img src="<?= $escape($escudo) ?>" alt="" width="28" height="28" loading="lazy" style="object-fit:contain"><?php endif; ?>
                                        <?= $escape($nomeClube) ?>
                                    </div></td>
                                    <td class="text-end pe-4"><span class="fw-bold text-success fs-5"><?= $escape($gols) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <a href="/home" class="btn btn-outline-light mt-4">← Voltar aos campeonatos</a>
        </div>
    </section>
</main>
<footer class="py-4"><div class="container d-flex flex-wrap justify-content-between gap-2"><span class="fw-bold text-light">RADAR<span class="text-success">.</span></span><small>Futebol brasileiro em foco</small></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
