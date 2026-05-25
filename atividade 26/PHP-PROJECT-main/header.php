<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar PHP</title>

    <style>

:root {

    --bg: #f4f4f4;
    --text: #222;

    --navbar: #333;

    --table-bg: white;
    --table-header: #00bcd4;
    --table-header-text: white;

    --border: #dcdcdc;
    --hover: #f1f1f1;

    --shadow: rgba(0,0,0,0.1);
}

/* DARK MODE */

body.dark {

    --bg: #121212;
    --text: #f5f5f5;

    --navbar: #1e1e1e;

    --table-bg: #1e1e1e;
    --table-header: #2196f3;
    --table-header-text: white;

    --border: #333;
    --hover: #2a2a2a;

    --shadow: rgba(0,0,0,0.4);
}

/* RESET */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: sans-serif;
}

/* BODY */

html, body {
    height: 100%;
}

body {

    display: flex;
    flex-direction: column;

    min-height: 100vh;

    background-color: var(--bg);
    color: var(--text);

    transition: 0.3s;
}

/* NAVBAR */

.navbar {

    width: 100%;
    background-color: var(--navbar);

    padding: 15px 30px;

    display: flex;
    justify-content: space-between;
    align-items: center;

    box-shadow: 0 4px 10px var(--shadow);
}

/* LOGO */

.logo {

    color: white;
    font-size: 24px;
    font-weight: bold;
}

/* LINKS */

.nav-links {

    display: flex;
    gap: 20px;
}

.nav-links a {

    color: white;
    text-decoration: none;

    transition: 0.3s;
}

.nav-links a:hover {

    color: cyan;
}

/* BOTÃO TEMA */

.theme-btn {

    width: 45px;
    height: 45px;

    border: none;
    border-radius: 50%;

    background: linear-gradient(135deg, #00bcd4, #2196f3);

    color: white;
    font-size: 20px;

    cursor: pointer;

    display: flex;
    justify-content: center;
    align-items: center;

    transition: 0.3s;

    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

.theme-btn:hover {

    transform: scale(1.1) rotate(10deg);

    box-shadow: 0 6px 15px rgba(0,0,0,0.4);
}

.theme-btn:active {

    transform: scale(0.95);
}

/* MENU MOBILE */

.menu-btn {

    display: none;

    font-size: 28px;

    background: none;
    border: none;

    color: white;

    cursor: pointer;
}

/* TABELA */

table {

    width: 100%;
    border-collapse: collapse;

    margin-top: 20px;

    background-color: var(--table-bg);

    border-radius: 12px;
    overflow: hidden;

    box-shadow: 0 4px 15px var(--shadow);
}

/* CABEÇALHO */

th {

    background-color: var(--table-header);
    color: var(--table-header-text);

    padding: 14px;

    text-align: left;
}

/* CÉLULAS */

td {

    padding: 12px;

    border-bottom: 1px solid var(--border);

    transition: 0.2s;
}

/* HOVER */

tr:hover td {

background-color: #00bcd4;
color: white;

transition: 0.3s;
}

.btn-cadastrar {

padding: 14px 28px;

border: none;
border-radius: 12px;

background: linear-gradient(135deg, #00bcd4, #2196f3);

color: white;

font-size: 16px;
font-weight: bold;

cursor: pointer;

transition: 0.3s;

box-shadow: 0 4px 12px rgba(0,0,0,0.25);

position: relative;

overflow: hidden;
}

/* HOVER */

.btn-cadastrar:hover {

transform: translateY(-3px) scale(1.03);

box-shadow: 0 8px 18px rgba(0,0,0,0.35);
}

/* CLICK */

.btn-cadastrar:active {

transform: scale(0.96);
}

/* EFEITO BRILHO */

.btn-cadastrar::before {

content: "";

position: absolute;

top: 0;
left: -100%;

width: 100%;
height: 100%;

background: rgba(255,255,255,0.2);

transform: skewX(-25deg);

transition: 0.5s;
}

.btn-cadastrar:hover::before {

left: 120%;
}

.btn-excluir{
    background: #ff4d4d;
    color: white;
    border: none;
    padding: 8px 14px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
}

.btn-excluir:hover{
    background: #cc0000;
}

.btn-editar{
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 12px;
    cursor: pointer;
    font-size: 15px;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.btn-editar:hover{
    transform: translateY(-3px) scale(1.03);
    box-shadow: 0 8px 18px rgba(0,0,0,0.3);
}

.btn-editar:active{
    transform: scale(0.97);
}
/* RESPONSIVO */

@media(max-width: 768px) {

    .menu-btn {
        display: block;
    }

    .nav-links {

        display: none;
        flex-direction: column;

        position: absolute;

        top: 70px;
        left: 0;

        width: 100%;

        background-color: var(--navbar);

        padding: 20px 0;

        text-align: center;
    }

    .nav-links.active {
        display: flex;
    }

    table {
        font-size: 14px;
    }

    th, td {
        padding: 10px;
    }
}

</style>
</head>
<body>

<?php

$links = [
    "Home" => "#",
    "Sobre" => "#",
    "Serviços" => "#",
    "Contato" => "#"
];

?>

<nav class="navbar">

    <div class="logo">
        Agenda
    </div>

    <div class="nav-links" id="menu">
        <a href="index.php">Home</a>
        <a href="#">Sobre</a>
        <a href="produtos.php">Produtos</a>
        <a href="contatos.php">Contato</a>
    </div>

    <div class="navbar-buttons">

        <button class="theme-btn" onclick="trocarTema()">
            Modo Escuro
        </button>

        <button class="menu-btn" onclick="abrirMenu()">
            ☰
        </button>

    </div>

</nav>

<script>

function abrirMenu() {

    const menu = document.getElementById("menu");

    menu.classList.toggle("active");
}

function trocarTema() {

document.body.classList.toggle("dark");
}

</script>


