<?php

use function PHPSTORM_META\sql_injection_subst;

    session_start();
    require 'conexao.php';

    if(isset($_POST['create_usuario'])){
        // isset (is set = esta setado, foi definido) verifica se o botão submit (que recebe o name create_usuario) foi clicado
        $nome = mysqli_real_escape_string($conexao, trim($_POST['nome'])); // trim remove espaços em branco no inicio e no fim da string
        // mysqli_real_escape_string previne SQL Injection (ataque de injeção de código malicioso) adiciona segurança

        /* codigo normal sem a segurança
        $nome = $_POST['nome'];
        $sql = "INSERT INTO usuarios (nome) VALUES ('$nome')";
        mysqli_query($conexao, $sql);
        */
        $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
        // o campo  deve ser igual ao name do input no formulario de criação de usuario (no caso o usuario-create.php)
        $data_nascimento = mysqli_real_escape_string($conexao, trim($_POST['data_nascimento']));

        $senha = isset($_POST['senha']) ? mysqli_real_escape_string($conexao, password_hash(trim($_POST['senha']), PASSWORD_DEFAULT)) : '';
        // trata a senha apenas se ela existir, se não existir atribui string vazia
        // password_hash cria um hash seguro para a senha, usando um algoritmo forte (PASSWORD_DEFAULT) basicamente é uma criptografia pra proteger a senha, para verificar a senha num formulario de login usa-se a função password_verify que funciona da seguinte forma: password_verify(senha_digitada, hash_armazenado_no_banco), na pratica o comando que verifica a senha fica assim: if (password_verify($senha_digitada, $hash_armazenado_no_banco)) { // senha correta }

        $sql = "INSERT INTO usuarios (nome, email, data_nascimento, senha) VALUES ('$nome', '$email', '$data_nascimento', '$senha')";
        // armazena uma string com o comando SQL para inserir os dados na tabela usuarios

        mysqli_query($conexao, $sql);
        // executa o comando SQL na conexão com o banco de dados

        if(mysqli_affected_rows($conexao) > 0){ 
            // mysqli_affected_rows retorna o número de linhas afetadas pela última consulta SQL
            //se for maior que 0, ou seja, se alguma linha foi afetada, significa que teve alguma alteração no banco de dados
            $_SESSION['mensagem'] = "Usuario criado com sucesso"; // cria uma variável de sessão com a mensagem de sucesso
            header('Location: index.php'); // redireciona o usuario a ágina index.php
            exit;
            // exit é usado para garantir que o script pare de executar após o redirecionamento
        }else {
            $_SESSION['mensagem'] = "Usuario não foi criado";
            header('Location: index.php');
            exit;
        }
    }

    if(isset($_POST['update_usuario'])){
        $usuario_id = mysqli_real_escape_string($conexao, $_POST['usuario_id']);
        $nome = mysqli_real_escape_string($conexao, trim($_POST['nome'])); 
        $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
        $data_nascimento = mysqli_real_escape_string($conexao, trim($_POST['data_nascimento']));
        $senha = mysqli_real_escape_string($conexao, trim($_POST['senha']));
        // se a senha estiver em branco não precisa usar o password_hash()
    
        $sql = "UPDATE usuarios SET nome = '$nome', email = '$email',
        data_nascimento = '$data_nascimento'";

         if(!empty($senha)){
            // verifica se a senha não é vazia, se for o caso, precisará de fazer um hash nessa senha
            $sql .= ", senha '". password_hash($senha, PASSWORD_DEFAULT) . "";
            // usa-se .= para fazer concatenação de strings

         }
           
        $sql .= "WHERE id = $usuario_id";

        mysqli_query($conexao, $sql);

        if(mysqli_affected_rows($conexao) > 0){ 
            $_SESSION['mensagem'] = "Usuario atualizado com sucesso";

            header('Location: index.php'); 
            exit;
        }else {
            $_SESSION['mensagem'] = "Usuario não foi atualizado";
            header('Location: index.php');
            exit;
        }
    }

    if(isset($_POST['delete_usuario'])){
        $usuario_id = mysqli_real_escape_string($conexao, $_POST['delete_usuario']);
        //echo $usuario_id;
        //exit;
        // remover comentarios a cima para conferir se o id está sendo passado normalmente

        $sql = "DELETE FROM usuarios WHERE id = '$usuario_id'";

        mysqli_query($conexao, $sql);

        if(mysqli_affected_rows($conexao) > 0) {
            $_SESSION['message'] = "Usuario deletado com sucesso";
            header('Location: index.php');
            exit;
        }else{
            $_SESSION['message'] = "Usuario não foi deletado";
            header('Location: index.php');
            exit;
        }
    }
?>