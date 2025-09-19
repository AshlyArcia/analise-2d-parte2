<?php

// Configurações do banco
$host    = "localhost";   
$usuario = "root";
$senha   = "";            
$banco   = "recados";      

// Conexão MySQLi
$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if (!$conexao) {
    die("Erro ao conectar: " . mysqli_connect_error());
}

// SENSITIVE CASE suportar acentos e Ç
mysqli_set_charset($conexao, "utf8");

// ==========================================
// A PARTIR DAQUI, CONFIGURAÇÕES DO CLOUDINARY
// ==========================================

$cloud_name = "dgsjqvxdl";  
$api_key    = "591669534355574";    
$api_secret = "tgI11W3JsNyQdvxLYYTO2P1vOCg";  

?>