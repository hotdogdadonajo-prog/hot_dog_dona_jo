<?php
require_once 'config.php';
require_once 'database.php';

$pageTitle = 'Horários de Funcionamento';
$db = new Database();
?>

<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h1 class="text-center mb-4" style="color: var(--dark-color);">
            <i class="fas fa-clock"></i> Horários de Funcionamento
        </h1>
        
        <div class="card">
            <div class="card-header text-center" style="background-color: var(--secondary-color); color: white;">
                <h4>Dias da Semana</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php
                    $dias = [
                        'domingo' => 'Domingo',
                        'segunda' => 'Segunda-Feira',
                        'terca' => 'Terça-Feira',
                        'quarta' => 'Quarta-Feira',
                        'quinta' => 'Quinta-Feira',
                        'sexta' => 'Sexta-Feira',
                        'sabado' => 'Sábado'
                    ];
                    
                    $diaAtual = strtolower(date('l'));
                    $diasTraduzidos = [
                        'sunday' => 'domingo',
                        'monday' => 'segunda',
                        'tuesday' => 'terca',
                        'wednesday' => 'quarta',
                        'thursday' => 'quinta',
                        'friday' => 'sexta',
                        'saturday' => 'sabado'
                    ];
                    $diaHoje = $diasTraduzidos[$diaAtual];
                    ?>
                    
                    <?php foreach ($dias as $key => $dia): ?>
                    <div class="col-12 mb-3">
                        <div class="card <?php echo $key == $diaHoje ? 'border-danger' : ''; ?>">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <h5 class="mb-0 <?php echo $key == $diaHoje ? 'text-danger' : ''; ?>">
                                            <?php echo $dia; ?>
                                            <?php if ($key == $diaHoje): ?>
                                                <small class="badge bg-danger">Hoje</small>
                                            <?php endif; ?>
                                        </h5>
                                    </div>
                                    <div class="col-md-8">
                                        <p class="mb-0">
                                            <?php 
                                            $horario = $db->getConfiguracao('horario_' . $key);
                                            echo $horario ? htmlspecialchars($horario) : 'Das 17:45 às 22:30';
                                            ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Informações Adicionais -->
        <div class="card mt-4">
            <div class="card-header text-center" style="background-color: var(--primary-color);">
                <h5>Informações</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i>
                    <?php 
                    $infoAdicional = $db->getConfiguracao('info_adicional');
                    echo $infoAdicional ? htmlspecialchars($infoAdicional) : 'FECHAREMOS UM DOMINGO NO MÊS, ÚLTIMO DOMINGO- FOLGA DE FUNCIONÁRIOS/ NORMAS DO SINDICATO.';
                    ?>
                </div>
            </div>
        </div>
        
        <!-- Status Atual -->
        <div class="card mt-4">
            <div class="card-body text-center">
                <?php
                $horaAtual = date('H:i');
                $aberto = ($horaAtual >= '17:45' && $horaAtual <= '22:30');
                ?>
                
                <?php if ($aberto): ?>
                <div class="text-success">
                    <i class="fas fa-check-circle fa-3x mb-3"></i>
                    <h4>Estamos ABERTOS!</h4>
                    <p>Faça seu pedido agora mesmo!</p>
                    <a href="index.php" class="btn btn-success btn-lg">
                        <i class="fas fa-hamburger"></i> Ver Menu
                    </a>
                </div>
                <?php else: ?>
                <div class="text-danger">
                    <i class="fas fa-times-circle fa-3x mb-3"></i>
                    <h4>Estamos FECHADOS</h4>
                    <p>Voltamos às 17:45h. Você pode navegar pelo menu e se preparar para fazer seu pedido!</p>
                    <a href="index.php" class="btn btn-outline-primary">
                        <i class="fas fa-eye"></i> Ver Menu
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

