<div class="container-login">
    <div class="card-cadastro">
        <h3>Olá, Bom te ver aqui novamente!</h3>
        <form action="login/log-user.php" method="POST">
            <div class="input-field">
                <i class="material-icons prefix">mail</i>
                <input type="email" id="email" name="email" required>
                <label for="email">E-mail</label>
            </div>
            <div class="input-field">
                <i class="material-icons prefix">lock</i>
                <input id="password2" type="password" name="password" class="validate">
                <label for="password2">Confirmar Senha</label>
            </div>
            <button name="logar">Fazer Login</button>  
            <p align="center">Ainda não possui cadastro? <a href="index.php?p=3">Cadastre-se</a></p>
        </form>
    </div>
</div>