<div class="row" id="bg-celulares">
    <div class="col s12 m2 l2" id="sidebar">
        <aside>
            <h6>Adicionar Filtro</h6>
            <hr>
            <span>
                <button onclick="filterItems('acer')">Acer</button>
            <br>
            <br>
            </span>
            <span>
                <button onclick="filterItems('dell')">Dell</button>
            <br>
            <br>
            </span>
            <span>
                <button onclick="filterItems('macbook')">MacBook</button>
            <br>
            <br>
            </span>
            <span>
                <button onclick="filterItems('asus')">Asus</button>
            <br>
            <br>
            </span>
            <span>
                <button onclick="filterItems('galaxy')">Galaxy</button>
            <br>
            <br>
            </span>
            <span>
                <button onclick="filterItems('lenovo')">Lenovo</button>
            <br>
            <br>
            </span>
                <button onclick="filterItems('')" id="botao-filtro">Todos</button>
            <span>
        </aside>
    </div>

    <div class="col s12 m10 l0" id="celulares">
        <div class="item" name="acer">
            <img src="img/acer-a515.svg" alt="">
            <div class="item-info">
                <p>Acer A515</p>
                <h5>R$ 80,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Acer A515">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="acer">
            <img src="img/acer-nitro.svg" alt="">
            <div class="item-info">
                <p>Acer Nitro</p>
                <h5>R$ 80,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Acer Nitro">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="acer">
            <img src="img/acer-predator.svg" alt="">
            <div class="item-info">
                <p>Acer Predator</p>
                <h5>R$ 80,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Acer Predator">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="acer">
            <img src="img/acer-vero.svg" alt="">
            <div class="item-info">
                <p>Acer Vero</p>
                <h5>R$ 80,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Acer Vero">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="macbook">
            <img src="img/macbook-air-13.svg" alt="">
            <div class="item-info">
                <p>Macbook Air 13</p>
                <h5>R$ 80,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Macbook Air 13">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="macbook">
            <img src="img/macbook-air-m1.svg" alt="">
            <div class="item-info">
                <p>Macbook Air m1</p>
                <h5>R$ 80,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Macbook Air m1">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>  
        <div class="item" name="asus">
            <img src="img/asus-vivobook.svg" alt="">
            <div class="item-info">
                <p>Asus Vivobook</p>
                <h5>R$ 80,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Asus Vivobook">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>  
        <div class="item" name="macbook">
            <img src="img/macbook-air-m2.svg" alt="">
            <div class="item-info">
                <p>Macbook Air m2</p>
                <h5>R$ 80,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Macbook Air m2">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>  
        <div class="item" name="dell">
            <img src="img/dell-ispiron.svg" alt="">
            <div class="item-info">
                <p>Dell Ispiron</p>
                <h5>R$ 80,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Dell Ispiron">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="galaxy">
            <img src="img/galaxy-book2.svg" alt="">
            <div class="item-info">
                <p>Galaxy Book 2</p>
                <h5>R$ 80,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Galaxy Book 2">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="galaxy">
            <img src="img/galaxy-book4.svg" alt="">
            <div class="item-info">
                <p>Galaxy Book 4</p>
                <h5>R$ 80,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Galaxy Book 4">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>  
        <div class="item" name="lenovo">
            <img src="img/lenovo-icepad.svg" alt="">
            <div class="item-info">
                <p>Lenovo Icepad i1</p>
                <h5>R$ 80,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Lenovo Icepad i1">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>

<!-- o negocio de baixo poe no ultimo modelo de tel -->

</div>
</div>

<script>
    function filterItems(category) {
      const items = document.querySelectorAll('.item');
      
      items.forEach(item => {
        if (category === '' || item.getAttribute('name') === category) {
          item.classList.add('show');
        } else {
          item.classList.remove('show');
        }
      });
    }

    // Mostra todos os itens ao carregar a página
    filterItems('');
  </script>