<div class="container-login">
    <div class="card-cadastro">
        <h3>Seja Bem-Vindo à GladGets</h3>
        <form action="index.php?p=5" method="POST">
            <div class="input-field">
                <i class="material-icons prefix">account_circle</i>
                <input type="text" id="nome" name="nome" required>
                <label for="nome">Nome</label>
            </div>
            <div class="input-field">
                <i class="material-icons prefix">mail</i>
                <input type="email" id="email" name="email" required>
                <label for="email">E-mail</label>
            </div>
            <div class="input-field">
                <i class="material-icons prefix">lock</i>
                <input id="password" name="password" type="password" class="validate">
                <label for="password">Senha</label>
            </div>

            <button name="cadastrar">Cadastrar-se</button>  
            <p align="center">Já possui uma conta? <a href="index.php?p=2">Fazer Login</a></p>
        </form>
    </div>
</div>

