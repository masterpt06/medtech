<?php
header('Content-Type: text/html; charset=utf-8');
$target_dir = "images/";

$target_file = $target_dir . "webcam.jpg";

$uploadOk = 1;

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if ($_FILES['imagem']) {
        print_r($_FILES['imagem']);

        if (isset($_POST["imagem"])) {
            $check = getimagesize($_FILES["imagem"]["tmp_name"]);
            if ($check !== false) {
                echo "File is an image - " . $check["mime"] . ".";
                $uploadOk = 1;
            } else {
                echo "File is not an image.";
                $uploadOk = 0;
            }
        }
        if ($uploadOk) {
            if (move_uploaded_file($_FILES["imagem"]["tmp_name"], $target_file)) {
                echo "O arquivo foi enviado com sucesso!";
            } else {
                echo "Erro ao fazer o upload do arquivo.";
            }
        }
    } else {
        print("Erro");
    }
} else {
    http_response_code(403);
    echo "metodo nao permitido";
}