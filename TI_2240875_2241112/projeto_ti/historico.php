<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("refresh:5;url=login.php");
    die("Acesso Restrito");
}
$username = $_SESSION['username'];
?>
<!doctype html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Historico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style1.css?id=3">
    <meta http-equiv="refresh" content="">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body style="display: flex; flex-direction: column; min-height: 100vh; background-color:#0a0f33;">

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
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fs-5 text-dark" href="#" id="sensorDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Histórico
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="sensorDropdown">
                            <li><a class="dropdown-item" href="historico.php?nome=temperatura">Temperatura</a></li>
                            <li><a class="dropdown-item" href="historico.php?nome=luminosidade">Luminosidade</a></li>
                            <li><a class="dropdown-item" href="historico.php?nome=fumo">Fumo</a></li>
                            <li><a class="dropdown-item" href="historico.php?nome=movimento">Movimento</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="ms-auto d-flex align-items-center">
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

    <!-- WRAPPER INICIO -->
    <div class="flex-grow-1 d-flex flex-column pt-2">

        <div class="content-wrapper flex-1">
            <?php
            $ficheiro = "api/sensores/" . $_GET['nome'] . "/log.txt";

            if (isset($ficheiro)) {
                $file = fopen($ficheiro, "r");

                echo "<div class='fundohistorico'>";
                echo "<div class='container mt-2 mb-0' style='padding-bottom: 0;'>";

                echo "<div class='table-responsive'>";
                echo "<table class='table table-striped table-bordered table-hover align-middle shadow-sm'>
                      <thead class='table-dark'>
                        <tr>
                            <th scope='col' class='text-center col-2'>Data</th>
                            <th scope='col' class='text-center col-2'>" . htmlspecialchars($_GET['nome']) . "</th>
                        </tr>
                      </thead>
                      <tbody>";

                $labels = [];
                $valores = [];

                while (($linha = fgets($file)) !== false) {
                    $dados = explode(";", $linha);
                    $labels[] = trim($dados[0]);
                    $valores[] = (float) trim($dados[1]);
                    echo "<tr>
                          <td class='text-center'> " . htmlspecialchars(trim($dados[0])) . "</td>
                          <td class='text-center'> " . htmlspecialchars(trim($dados[1])) . "</td>
                        </tr>";
                }

                echo "</tbody></table>";
                echo "</div></div>";

                fclose($file);
                echo "
                <div class='container-fluid mt-5' style='padding-bottom: 0px; margin-bottom: 0px; color:white;'>
                    <h4 class='mb-2'>Gráfico de " . htmlspecialchars($_GET['nome']) . "</h4>
                    <canvas id='graficoSensor' style='width: 100%; height: 300px;'></canvas>
                </div>

                <script>
                const ctx = document.getElementById('graficoSensor').getContext('2d');
                const grafico = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: " . json_encode($labels) . ",
                        datasets: [{
                            label: '" . htmlspecialchars($_GET['nome']) . "',
                            data: " . json_encode($valores) . ",
                            borderColor: 'rgba(75, 192, 192, 1)',
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true,
                            pointRadius: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            x: { title: { display: true } },
                            y: { title: { display: true } }
                        }
                    }
                });
                </script>";
                echo "</div>";
            } else {
                echo "<div class='alert alert-danger text-center mt-5'>O ficheiro de log não existe.</div>";
            }
            ?>
        </div>

    </div>
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

</body>

</html>