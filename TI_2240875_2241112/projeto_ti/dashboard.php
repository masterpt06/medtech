<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("refresh:5;url=login.php");
    die("Acesso Restrito");
}
$username = $_SESSION['username'];


/*
$valor=file_get_contents("sensores/led/valor.txt");
$data=file_get_contents("sensores/led/data.txt");
$nome=file_get_contents("sensores/led/nome.txt");
*/
/*Temperatura*/

$valor_temperatura = file_get_contents("api/sensores/temperatura/valor.txt");
$data_temperatura = file_get_contents("api/sensores/temperatura/data.txt");
$nome_temperatura = file_get_contents("api/sensores/temperatura/nome.txt");
/*Luminosidade*/
$valor_lumi = file_get_contents("api/sensores/luminosidade/valor.txt");
$data_lumi = file_get_contents("api/sensores/luminosidade/data.txt");
/*Fumo*/
$valor_fumo = file_get_contents("api/sensores/fumo/valor.txt");
$data_fumo = file_get_contents("api/sensores/fumo/data.txt");
/*Movimento*/
$valor_mov = file_get_contents("api/sensores/movimento/valor.txt");
$data_mov = file_get_contents("api/sensores/movimento/data.txt");
/*led*/
$valor_led= file_get_contents("api/sensores/led/valor.txt");

?>
<!doctype html>
<html lang="pt">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hospital Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style1.css?id=2">
    <meta http-equiv="refresh" content="5">


</head>



<body id="topo">

    <div class="fundodash">
        <nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top">
            <div class="container-fluid">
                <a class="navbar-brand fs-4" href="#">MEDTECH</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">

                        <li class="nav-item">
                            <a href="dashboard.php" class="nav-link active fs-5" aria-current="page">Home</a>
                        </li>



                        <?php if ($_SESSION['username'] === 'Pedro' or $_SESSION['username'] === 'admin') {
                            echo "<li class='nav-item dropdown'>
                            <a class='nav-link dropdown-toggle fs-5 text-dark' href='#' id='sensorDropdown' role='button'
                                data-bs-toggle='dropdown' aria-expanded='false'>
                                Histórico
                            </a>
                            <ul class='dropdown-menu' aria-labelledby='sensorDropdown'>
                                <li><a class='dropdown-item' href='historico.php?nome=temperatura'>Temperatura</a></li>
                                <li><a class='dropdown-item' href='historico.php?nome=luminosidade'>Luminosidade</a></li>
                                <li><a class='dropdown-item' href='historico.php?nome=fumo'>Fumo</a></li>
                                <li><a class='dropdown-item' href='historico.php?nome=movimento'>Movimento</a></li>
                            </ul>
                        </li>";
                        }
                        ?>





                    </ul>

                    <div class="ms-auto d-flex align-items-center">
                        <!-- Nome da pessoa autenticada -->
                        <span class="me-2 fs-5 fw-bold">Bem-vindo, <?php echo htmlspecialchars($username); ?></span>

                        <div class="ms-auto">
                            <a href="logout.php" class="btn btn-sm btn-outline-primary">
                                <img src="css/imagens/logout.svg" width="20" height="20" alt="Logout Icon" class="me-6">
                            </a>
                        </div>
                    </div>
                </div>


            </div>
        </nav>

        <div class="content">

            <div class="container ">
                <div class="row" style="margin-top: 15px;">
                    <div class="col-sm-3">
                        <div class="card text-center">

                            <div class="card-header">
                                <h1>Temperatura </h1>
                            </div>

                            <div class="card-body ">
                                <?php if ($_SESSION['username'] === 'Pedro' or $_SESSION['username'] === 'admin') {
                                    echo "<a href='historico.php?nome=temperatura'>";
                                }
                                ?>

                                <?php
                                if ($valor_temperatura > 19) {
                                    echo '<img src="css/imagens/temperatura_calor.svg" alt="Temperatura" class="me-6">';
                                } else {
                                    echo '<img src="css/imagens/temperatura_frio.svg" alt="Temperatura" class="me-6">';
                                }
                                ?>
                                <?php if ($_SESSION['username'] === 'Pedro' or $_SESSION['username'] === 'admin') {
                                    echo "</a>";
                                }
                                ?>

                            </div>

                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="card text-center">

                            <div class="card-header">
                                <h1>Luminosidade</h1>
                            </div>

                            <div class="card-body">
                                <?php if ($_SESSION['username'] === 'Pedro' or $_SESSION['username'] === 'admin') {

                                    echo "<a href='historico.php?nome=luminosidade'>";

                                    if ($valor_lumi > 0) {
                                        echo "<img src='css/imagens/com_luz.svg' alt='Luminosidade' class='me-6'>";
                                    } else {
                                        echo "<img src='css/imagens/sem_luz.svg' alt='Luminosidade' class='me-6'>";
                                    }


                                    echo "</a>";
                                }
                                ?>
                            </div>

                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="card text-center">

                            <div class="card-header">
                                <h1>Fumo </h1>
                            </div>

                            <div class="card-body">
                                <?php if ($_SESSION['username'] === 'Pedro' or $_SESSION['username'] === 'admin') {
                                    echo "<a href='historico.php?nome=fumo'>";

                                    if ($valor_fumo == 1) {


                                        echo "<img src='css/imagens/fumo.svg' alt='Fumo' class='me-6'>";
                                    } else {
                                        echo "<img src='css/imagens/fumo.svg' alt='Fumo' class='me-6'>";
                                    }

                                    echo "</a>";
                                }

                                ?>
                            </div>

                        </div>
                    </div>

                    <div class="col-sm-3">

                        <div class="card text-center">

                            <div class="card-header">
                                <h1>Movimento </h1>
                            </div>
                            <div class='card-body'>
                                <?php if ($_SESSION['username'] === 'Pedro' or $_SESSION['username'] === 'admin') {
                                    echo "<a href='historico.php?nome=movimento'>";
                                }
                                ?>
                                <img src="css/imagens/movimento.svg" alt="Movimento" class="me-6">
                                <?php if ($_SESSION['username'] === 'Pedro' or $_SESSION['username'] === 'admin') {
                                    echo " </a>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                </div>
                <?php
                if ($_SESSION['username'] === 'admin') {
                    echo "<div class='row mt-5'>
                        <div class='col-sm-6 offset-sm-3'>
                            <div class='card text-center'>
                                <div class='card-header'>
                                    <h1>Imagem</h1>
                                </div>
                                <div class='card-body'>
                                    <img src='api/images/webcam.jpg?id=" . time() . "' class='img-fluid' style='max-height: 300px; width: 100%; height: auto;'>
                                </div>
                            </div>
                        </div>
                    </div>";
                }
                ?>

            </div>


            <div class="row">
                <div class="col-sm-12">
                    <div class="container mt-2">
                        <div class="table-responsive">

                            <table class="table text-center ">
                                <thead class="table-dark">
                                    <tr class="tamanho">
                                        <th>Sensor</th>
                                        <th>Valor</th>
                                        <th>Estado</th>
                                        <th>Última Atualização</th>
                                        <th>Ações</th>
                                        <th>Botões</th>

                                    </tr>
                                </thead>
                                <tbody class="table-group-divider">
                                    <tr>
                                        <th scope="row" class="center-cell tamanho">Temperatura</th>
                                        <td class="center-cell tamanho"><?php echo $valor_temperatura; ?>º</td>
                                        <td class="center-cell tamanho">
                                            <?php
                                            if ($valor_temperatura > 20) {
                                                echo '<span class="badge rounded-pill text-bg-danger tamanho" style="font-weight: normal; width: 80px;">Alto</span>';
                                            } else if ($valor_temperatura > 10 && $valor_temperatura <= 20) {
                                                echo '<span class="badge rounded-pill text-bg-success tamanho" style="font-weight: normal; width: 80px;">Normal</span>';
                                            } else {
                                                echo '<span class="badge rounded-pill text-bg-warning tamanho" style="font-weight: normal; width: 80px;">Baixo</span>';
                                            }
                                            ?>
                                        </td>
                                        <td class="center-cell tamanho"><?php echo $data_temperatura; ?></td>
                                        <td class="center-cell tamanho">
                                            <?php
                                            if ($valor_temperatura > 20 || $valor_led==1) {
                                                echo "AC ligado";
                                            } else {
                                                echo "AC desligado";
                                            }
                                            ?></td>
                                        <td class="center-cell tamanho">
                                            <button class="btn btn-warning control-btn" onclick="set(1)">ligar</button>
                                        </td>

                                    </tr>

                                    <tr>
                                        <th scope="row" class="center-cell tamanho">Luminosidade</th>
                                        <td class="center-cell tamanho"><?php echo $valor_lumi ?>%</td>
                                        <td class="center-cell tamanho">
                                            <?php
                                            if ($valor_lumi > 30) {
                                                echo '<span class="badge rounded-pill text-bg-danger tamanho" style="font-weight: normal; width: 80px;">Alto</span>';
                                            } else if ($valor_lumi > 10 && $valor_lumi <= 30) {
                                                echo '<span class="badge rounded-pill text-bg-success tamanho " style="font-weight: normal; width: 80px;">Normal</span>';
                                            } else {
                                                echo '<span class="badge rounded-pill text-bg-warning tamanho" style="font-weight: normal; width: 80px;">Baixo</span>';
                                            }
                                            ?>
                                        </td>
                                        <td class="center-cell tamanho"><?php echo $data_lumi; ?></td>
                                        <td class="center-cell tamanho">
                                            <?php
                                            if ($valor_lumi > 30 || $valor_led==2) {
                                                echo "Estores abertos";
                                            } else if ($valor_lumi > 10 && $valor_lumi <= 30) {
                                                echo "Estores semi-abertos";
                                            } else {
                                                echo "Estores fechados";
                                            }
                                            ?></td>
                                        <td class="center-cell tamanho">
                                            <button class="btn btn-warning control-btn" onclick="set(2)">abrir</button>
                                        </td>

                                    </tr>

                                    <tr>
                                        <th scope="row" class="center-cell tamanho">Fumo</th>
                                        <td class="center-cell tamanho"><?php echo $valor_fumo; ?>%</td>
                                        <td class="center-cell tamanho">
                                            <?php
                                            if ($valor_fumo > 20) {
                                                echo '<span class="badge rounded-pill text-bg-danger tamanho" style="font-weight: normal; width: 80px;">Alto</span>';
                                            } else {
                                                echo '<span class="badge rounded-pill text-bg-success tamanho" style="font-weight: normal; width: 80px;">Normal</span>';
                                            }
                                            ?>
                                        </td>
                                        <td class="center-cell tamanho"><?php echo $data_fumo; ?></td>
                                        <td class="center-cell tamanho">
                                            <?php
                                            if ($valor_fumo > 20 || $valor_led==3) {
                                                echo "Torneira ligada";
                                            } else {
                                                echo "Torneira desligada";
                                            }
                                            ?></td>
                                        <td class="center-cell tamanho">
                                            <button class="btn btn-warning control-btn" onclick="set(3)">ligar</button>
                                        </td>

                                    </tr>

                                    <tr>
                                        <th scope="row" class="center-cell tamanho">Movimento</th>
                                        <td class="center-cell tamanho"><?php echo $valor_mov; ?>cm</td>
                                        <td class="center-cell">
                                            <?php
                                            if ($valor_mov > 60) {
                                                echo '<span class="badge rounded-pill text-bg-danger tamanho" style="font-weight: normal; width: 80px;">Longe</span>';
                                            } else {
                                                echo '<span class="badge rounded-pill text-bg-success tamanho" style="font-weight: normal; width: 80px;">Perto</span>';
                                            }
                                            ?>
                                        </td>
                                        <td class="center-cell tamanho"><?php echo $data_mov; ?></td>
                                        <td class="center-cell tamanho">
                                            <?php
                                            if ($valor_mov < 60 || $valor_led==4) {
                                                echo "Porta aberta";
                                            } else {
                                                echo "Porta fechada";
                                            } ?>
                                        </td>
                                        <td class="center-cell tamanho">
                                            <button class="btn btn control-btn tamanho" onclick="set(4)">ligar</button>
                                        </td>



                                    </tr>
                                </tbody>
                            </table>

                        </div>

                    </div>
                </div>
            </div>
        </div>

        <footer class="bg-dark text-light py-4 mt-auto  ">
            <div class="container">
                <div class="row align-items-center">


                    <div class="col-md-4 text-md-start ms-0 mb-3 mb-md-0">
                        <img src="css/imagens/estg.png" alt="Logo da escola" width="300" class="img-fluid rounded">
                    </div>


                    <div class="col-md-4 text-md-start text-center mb-3 mb-md-0">
                        <h4 class="mb-0 fw-normal">Projeto desenvolvido por:</h4>
                        <p class="mb-0 ">Pedro Fidalgo e João Ribeiro</p>
                    </div>


                    <div class="col-md-4 text-center">
                        <a href="#topo" class="btn btn-outline-primary">
                            Voltar ao topo ↑
                        </a>
                    </div>

                </div>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            function set(valor) {
                const agora = new Date().toISOString().slice(0, 19).replace('T', ' ');
                const dados = new URLSearchParams();
                dados.append('nome', 'led');
                dados.append('valor', valor);
                dados.append('hora', agora);

                fetch('https://iot.dei.estg.ipleiria.pt/ti/ti067/hospital_inteligente/projeto_ti/api/api.php', {
                        method: 'POST',
                        body: dados
                    })
                    .then(resp => resp.text())
                    .then(texto => console.log("Resposta da API:", texto))
                    .catch(erro => console.error("Erro:", erro));
            }
        </script>


    </div>

</body>

</html>