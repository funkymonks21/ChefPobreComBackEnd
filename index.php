<?php
require_once 'conexao.php'; 
include 'header.php';


$stmtNovas = $pdo->query("SELECT id, titulo, custo_total, foto FROM receitas ORDER BY data_envio DESC LIMIT 4");
$receitasNovas = $stmtNovas->fetchAll();


$stmtBaratas = $pdo->query("SELECT id, titulo, custo_total, foto FROM receitas ORDER BY custo_total ASC LIMIT 4");
$receitasBaratas = $stmtBaratas->fetchAll();
?>

<main class="container">
    
    <!-- HERO: DESTAQUE - Receita mais recente -->
    <?php if(count($receitasNovas) > 0): $destaque = $receitasNovas[0]; ?>
    <section class="hero-flyer">
        <div class="flyer-content">
            <span class="tag-categoria" style="background: #fff; color: var(--cor-texto);">Destaque da Semana</span>
            <div class="titulo-pop-container">
                <h1><?= htmlspecialchars($destaque['titulo']) ?></h1>
            </div>                
            <p>O prato que rende para a família inteira por um custo total de apenas R$ <?= number_format($destaque['custo_total'], 2, ',', '.') ?>!</p>
            <a href="receita.php?id=<?= $destaque['id'] ?>" class="btn btn-receita">Ver Receita Completa</a>
        </div>            
        <div class="flyer-img">
            <img src="img/<?= htmlspecialchars($destaque['foto']) ?>" alt="<?= htmlspecialchars($destaque['titulo']) ?>">
        </div>
    </section>
    <?php else: ?>
        <div class="hero-flyer" style="justify-content: center; align-items: center; text-align: center;">
            <div class="flyer-content">
                <h1 style="color: white;">Nenhuma receita cadastrada ainda!</h1>
                <p>Faça login e seja o primeiro a enviar uma receita.</p>
            </div>
        </div>
    <?php endif; ?>

    <div class="home-grid-layout">
        <div class="coluna-principal">
            
            <!-- SEÇÃO: NOVAS -->
            <section class="secao-home">
                <h2 class="titulo-secao-home">Saíram do Forno (Novas)</h2>
                <div class="grade-receitas">
                    <?php if(count($receitasNovas) > 0): ?>
                        <?php foreach($receitasNovas as $receita): ?>
                            <article class="card-polaroid">
                                <a href="receita.php?id=<?= $receita['id'] ?>">
                                    <div class="fita-titulo"><?= htmlspecialchars($receita['titulo']) ?></div>
                                    <figure class="foto-moldura">
                                        <img src="img/<?= htmlspecialchars($receita['foto']) ?>" alt="Foto Receita">
                                    </figure>
                                    <div class="info-polaroid">
                                        <div class="custo-mini">R$ <?= number_format($receita['custo_total'], 2, ',', '.') ?></div>
                                        <div class="estrelas-mini"><i class="fa-solid fa-star"></i> Ver</div>
                                    </div>
                                </a>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Sem receitas por enquanto.</p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- SEÇÃO: BARATAS -->
            <section class="secao-home">
                <h2 class="titulo-secao-home">Para o Fim do Mês (Baratas)</h2>
                <div class="grade-receitas">
                    <?php if(count($receitasBaratas) > 0): ?>
                        <?php foreach($receitasBaratas as $receita): ?>
                            <article class="card-polaroid">
                                <a href="receita.php?id=<?= $receita['id'] ?>">
                                    <div class="fita-titulo"><?= htmlspecialchars($receita['titulo']) ?></div>
                                    <figure class="foto-moldura">
                                        <img src="img/<?= htmlspecialchars($receita['foto']) ?>" alt="Foto Receita">
                                    </figure>
                                    <div class="info-polaroid">
                                        <div class="custo-mini">R$ <?= number_format($receita['custo_total'], 2, ',', '.') ?></div>
                                    </div>
                                </a>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Sem receitas por enquanto.</p>
                    <?php endif; ?>
                </div>
            </section>

        </div> 
        
        <!-- SIDEBAR ESTÁTICA MANTIDA DO SEU HTML -->
        <aside class="coluna-lateral">
            <div class="sidebar-box destaque-extra">
                <i class="fa-solid fa-pen-to-square" style="font-size: 2rem; color: var(--cor-botao-receita);"></i>
                <p>Tem uma receita secreta?</p>
                <a href="enviar_receita.php" class="btn btn-receita">Envie Agora!</a>
            </div>  
        </aside>
    </div>
</main>  

<?php include 'footer.php';?>