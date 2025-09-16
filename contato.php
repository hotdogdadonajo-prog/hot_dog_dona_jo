<?php
require_once 'config.php';
require_once 'database.php';

$pageTitle = 'Contato';
$db = new Database();
?>

<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-md-6">
        <h1 style="color: var(--dark-color);">
            <i class="fas fa-phone"></i> Contato
        </h1>
        
        <!-- Informações de Contato -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: var(--primary-color);">
                <h5 class="mb-0"><i class="fas fa-map-marker-alt"></i> Endereço</h5>
            </div>
            <div class="card-body">
                <p class="mb-3">
                    <?php 
                    $endereco = $db->getConfiguracao('endereco');
                    echo $endereco ? htmlspecialchars($endereco) : 'Rua Visconde Do Rio Branco, 540 Centro - Pirassununga - SP';
                    ?>
                </p>
                <a href="#" class="btn btn-outline-primary">
                    <i class="fas fa-map"></i> Ver mapa
                </a>
            </div>
        </div>
        
        <!-- Telefones -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: var(--primary-color);">
                <h5 class="mb-0"><i class="fas fa-phone"></i> Telefones</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-phone fa-2x text-primary me-3"></i>
                            <div>
                                <strong>Telefone 1</strong><br>
                                <a href="tel:<?php echo str_replace(['(', ')', ' ', '-'], '', $db->getConfiguracao('telefone1')); ?>" class="text-decoration-none">
                                    <?php 
                                    $telefone1 = $db->getConfiguracao('telefone1');
                                    echo $telefone1 ? htmlspecialchars($telefone1) : '(19) 3565-2511';
                                    ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <i class="fab fa-whatsapp fa-2x text-success me-3"></i>
                            <div>
                                <strong>WhatsApp</strong><br>
                                <a href="https://wa.me/<?php echo str_replace(['(', ')', ' ', '-'], '', $db->getConfiguracao('whatsapp')); ?>" 
                                   class="text-decoration-none" target="_blank">
                                    <?php 
                                    $whatsapp = $db->getConfiguracao('whatsapp');
                                    echo $whatsapp ? htmlspecialchars($whatsapp) : '(19) 992387769';
                                    ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Redes Sociais -->
        <div class="card">
            <div class="card-header" style="background-color: var(--primary-color);">
                <h5 class="mb-0"><i class="fas fa-share-alt"></i> Redes Sociais</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <i class="fab fa-facebook fa-2x text-primary me-3"></i>
                    <div>
                        <strong>Facebook</strong><br>
                        <a href="<?php echo $db->getConfiguracao('facebook_link'); ?>" 
                           class="text-decoration-none" target="_blank">
                            Curta nossa página!
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <!-- Horários -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: var(--secondary-color); color: white;">
                <h5 class="mb-0"><i class="fas fa-clock"></i> Horários de Funcionamento</h5>
            </div>
            <div class="card-body">
                <p><strong>Todos os dias:</strong><br>
                Das 17:45 às 22:30</p>
                
                <div class="alert alert-warning">
                    <small>
                        <i class="fas fa-info-circle"></i>
                        <?php 
                        $infoAdicional = $db->getConfiguracao('info_adicional');
                        echo $infoAdicional ? htmlspecialchars($infoAdicional) : 'FECHAREMOS UM DOMINGO NO MÊS, ÚLTIMO DOMINGO- FOLGA DE FUNCIONÁRIOS/ NORMAS DO SINDICATO.';
                        ?>
                    </small>
                </div>
                
                <a href="horarios.php" class="btn btn-outline-primary">
                    <i class="fas fa-calendar"></i> Ver Horários Detalhados
                </a>
            </div>
        </div>
        
        <!-- Mapa (Placeholder) -->
        <div class="card">
            <div class="card-header" style="background-color: var(--primary-color);">
                <h5 class="mb-0"><i class="fas fa-map"></i> Localização</h5>
            </div>
            <div class="card-body">
                <div style="height: 300px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; border-radius: 10px;">
                    <div class="text-center text-muted">
                        <i class="fas fa-map-marker-alt fa-3x mb-3"></i>
                        <p>Mapa da localização</p>
                        <small>Rua Visconde Do Rio Branco, 540<br>Centro - Pirassununga - SP</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Seção de Contato Rápido -->
<div class="row mt-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header text-center" style="background-color: var(--dark-color); color: white;">
                <h4><i class="fas fa-rocket"></i> Faça seu Pedido Agora!</h4>
            </div>
            <div class="card-body text-center">
                <p class="lead">Está com fome? Não perca tempo!</p>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <a href="index.php" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-hamburger"></i><br>
                            Ver Menu
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="tel:<?php echo str_replace(['(', ')', ' ', '-'], '', $db->getConfiguracao('telefone1')); ?>" 
                           class="btn btn-info btn-lg w-100">
                            <i class="fas fa-phone"></i><br>
                            Ligar Agora
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="https://wa.me/<?php echo str_replace(['(', ')', ' ', '-'], '', $db->getConfiguracao('whatsapp')); ?>" 
                           class="btn btn-success btn-lg w-100" target="_blank">
                            <i class="fab fa-whatsapp"></i><br>
                            WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

