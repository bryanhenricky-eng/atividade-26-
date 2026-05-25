<style>

html, body {
    height: 100%;
    margin: 0;
}

body {
    min-height: 100vh;

    display: flex;
    flex-direction: column;

    font-family: sans-serif;
}

main {
    flex: 1;
}

.footer {
    background-color: #222;
    color: white;
    padding: 10px;
}

.footer-container {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
}

.footer-links,
.footer-social {
    display: flex;
    flex-direction: column;
}

.footer-links a,
.footer-social a {
    color: #ccc;
    text-decoration: none;
    margin-bottom: 8px;
}

.footer-bottom {
    text-align: center;
    margin-top: 10px;
    border-top: 1px solid #444;
    padding-top: 15px;
}

@media(max-width: 768px) {

    .footer-container {
        flex-direction: column;
        text-align: center;
    }

}

</style>

<body>

<main>

    <h1></h1>

</main>

<footer class="footer">

    <div class="footer-container">

        <div class="footer-logo">
            <h2>Lista de Tarefas</h2>
            <p>Manuzera</p>
        </div>

        <div class="footer-links">
            <h3>Links</h3>

            <a href="#">Home</a>
            <a href="#">Sobre</a>
            <a href="#">Serviços</a>
            <a href="#">Contatos</a>
        </div>

        <div class="footer-social">
            <h3>Redes Sociais</h3>

            <a href="#">Instagram</a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 Lista de Tarefas - Todos os direitos reservados.</p>
    </div>

</footer>

</body>