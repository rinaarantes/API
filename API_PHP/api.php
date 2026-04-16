<?php
    header("Content-Type: application/json");

    $metodo = $_SERVER['REQUEST_METHOD'];

    $arquivo = 'usuarios.json';

    if(!file_exists($arquivo)) {
        file_put_contents($arquivo,json_encode([], JASON_PRETTY_PRINT | JSON_UNESCAPE_UNICODE));
    }

    $usuarios = json_decode(file_get_contents($arquivo), true);




    // CONTEUDO 
    //$usuarios = [
     //  ["id" => 1, "nome" => "Maria Souza", "email" => "maria@gmail.com"],
    //   ["id" => 1, "nome" => "joao Silva", "email" => "joao@gmail"]
   // ];

    // echo "Método da requisição: " . $metodo;

    switch ($metodo) {
        case 'GET': 
            //echo "AQUI AS AÇÕES DO MÉTODO GET";
            echo json_encode($usuarios);
            break;
        case 'POST';
           // echo "AQUI AS AÇÕES DO MÉTODO POST";
           $dados = json_decode(file_get_contents('php://input'),true);
          // print_r($dados);
          $novoUsuario = [
            "id" => $dados["id"],
            "nome" => $dados["nome"],
            "email" => $dados["email"],

          ];

          array_push($usuarios,$novo_usuario);
          echo json_encode('Usuario inserido com sucesso!');
          print_r($usuarios);
            break;
        default:
            echo "MÉTODO NÃO ENCONTRADO";
            break;
    }

    // get -> listar / POST -> insert
    // $usuarios = [
    //     ["id" => 1, "nome" => "Fulano", "email" => "fulano@gmail.com"],
    //     ["id" => 2, "nome" => "Ciclano", "email" => "ciclano@gmail.com"]
    // ];

    // echo json_encode($usuarios);
?>