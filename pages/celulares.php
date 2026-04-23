<div class="row" id="bg-celulares">
    <div class="col s12 m2 l2" id="sidebar">
        <aside>
            <h6>Adicionar Filtro</h6>
            <hr>
            <span>
                <img src="img/samsung1.svg" alt="">    
                <button onclick="filterItems('samsung')">Samsung</button>
            </span>
            <span>
                <img src="img/apple.svg" alt="">
                <button onclick="filterItems('apple')">Apple</button>
            </span>
            <span>
                <img src="img/motorola.svg" alt="">
                <button onclick="filterItems('motorola')">Motorola</button>
            </span>
            <span>
                <img src="img/xiaomi.svg" alt="">
                <button onclick="filterItems('xiaomi')">Xiaomi</button>
            </span>
                <button onclick="filterItems('')" id="botao-filtro">Todos</button>
            <span>
        </aside>
    </div>

    <div class="col s12 m10 l0" id="celulares">
        <div class="item" name="apple">
            <img src="img/cll-apple-13aaaa.svg" alt="">
            <div class="item-info">
                <p>Iphone 13</p>
                <h5>R$ 3.700,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Iphone 13">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="apple">
            <img src="img/cll-apple-15promax.svg" alt="">
            <div class="item-info">
                <p>Iphone 15 Pro Max</p>
                <h5>R$ 7.500,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Iphone 13">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="apple">
            <img src="img/cll-apple-11.svg" alt="">
            <div class="item-info">
                <p>Iphone 11</p>
                <h5>R$ 3.100,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Iphone 11">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="apple">
            <img src="img/cll-apple-15.svg" alt="">
            <div class="item-info">
                <p>Iphone 15</p>
                <h5>R$ 5.500,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Iphone 15">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="apple">
            <img src="img/cll-apple-12.svg" alt="">
            <div class="item-info">
                <p>Iphone 12</p>
                <h5>R$ 2.900,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Iphone 12">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="apple">
            <img src="img/cll-apple-xr.svg" alt="">
            <div class="item-info">
                <p>Iphone XR</p>
                <h5>R$ 2.400,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Iphone XR">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="apple">
            <img src="img/cll-apple-8.svg" alt="">
            <div class="item-info">
                <p>Iphone 8</p>
                <h5>R$ 1.300,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Iphone 8">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="apple">
            <img src="img/cll-apple-13pro.svg" alt="">
            <div class="item-info">
                <p>Iphone 13 Pro</p>
                <h5>R$ 3.800,00</h5>
                <form action="user/compra.php" method="POST">
                    <input type=hidden name=celular value="Iphone 13 Pro">
                    <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
                </form>
            </div>
        </div>
        <div class="item" name="samsung">
    <img src="img/cll-samsung-s24.svg" alt="">
    <div class="item-info">
        <p>Samsung S24</p>
        <h5>R$ 4.700,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Samsung S24">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="samsung">
    <img src="img/cll-samsung-s23.svg" alt="">
    <div class="item-info">
        <p>Samsung S23</p>
        <h5>R$ 2.800,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Samsung S23">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="samsung">
    <img src="img/cll-samsung-a14.svg" alt="">
    <div class="item-info">
        <p>Samsung A14</p>
        <h5>R$ 700,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Samsung A14">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="samsung">
    <img src="img/cll-samsung-a54.svg" alt="">
    <div class="item-info">
        <p>Samsung A54</p>
        <h5>R$ 1.480,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Samsung A54">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="samsung">
    <img src="img/cll-samsung-a05.svg" alt="">
    <div class="item-info">
        <p>Samsung A05</p>
        <h5>R$ 675,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Samsung A05">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="samsung">
    <img src="img/cll-samsung-m55.svg" alt="">
    <div class="item-info">
        <p>Samsung M55</p>
        <h5>R$ 5.800,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Samsung M55">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="samsung">
    <img src="img/cll-samsung-s24ultra.svg" alt="">
    <div class="item-info">
        <p>Samsung S24 Ultra</p>
        <h5>R$ 7.800,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Samsung S24 Ultra">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="samsung">
    <img src="img/cll-samsung-zfold.svg" alt="">
    <div class="item-info">
        <p>Samsung Z Fold 5 </p>
        <h5>R$ 2.500,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Samsung Z Fold 5">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="samsung">
    <img src="img/cll-samsung-a25.svg" alt="">
    <div class="item-info">
        <p>Samsung A25</p>
        <h5>R$ 1.400,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Samsung A25">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="samsung">
    <img src="img/cll-samsung-a54.svg" alt="">
    <div class="item-info">
        <p>Samsung A54</p>
        <h5>R$ 2.180,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Samsung A54">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="samsung">
    <img src="img/cll-samsung-s23fe.svg" alt="">
    <div class="item-info">
        <p>Samsung S23 FE</p>
        <h5>R$ 2.400,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Samsung S23 FE">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="samsung">
    <img src="img/cll-samsung-m15.svg" alt="">
    <div class="item-info">
        <p>Samsung M15</p>
        <h5>R$ 1.200,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Samsung M15">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="motorola">
    <img src="img/cll-motorola-edge40.svg" alt="">
    <div class="item-info">
        <p>Motorola Edge 40</p>
        <h5>R$ 1.800,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Motorola Edge 40">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="motorola">
    <img src="img/cll-motorola-edge50.svg" alt="">
    <div class="item-info">
        <p>Motorola Edge 50</p>
        <h5>R$ 2.600,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Motorola Edge 50">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="motorola">
    <img src="img/cll-motorola-g31.svg" alt="">
    <div class="item-info">
        <p>Motorola G31</p>
        <h5>R$ 800,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Motorola G31">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="motorola">
    <img src="img/cll-motorola-g54.svg" alt="">
    <div class="item-info">
        <p>Motorola G54</p>
        <h5>R$ 1.100,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Motorola G54">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="motorola">
    <img src="img/cll-motorola-g34.svg" alt="">
    <div class="item-info">
        <p>Motorola G34</p>
        <h5>R$ 800,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Motorola G43">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="motorola">
    <img src="img/cll-motorola-g84.svg" alt="">
    <div class="item-info">
        <p>Motorola G84</p>
        <h5>R$ 1.300,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Motorola G84">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="motorola">
    <img src="img/cll-motorola-g24.svg" alt="">
    <div class="item-info">
        <p>Motorola G24</p>
        <h5>R$ 650,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Motorola G24">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="motorola">
    <img src="img/cll-motorola-g04s.svg" alt="">
    <div class="item-info">
        <p>Motorola G04s</p>
        <h5>R$ 580,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Motorola G04s">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="xiaomi">
    <img src="img/poco-x6.svg" alt="">
    <div class="item-info">
        <p>Poco X6</p>
        <h5>R$ 1700,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Poco X6">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="xiaomi">
    <img src="img/redmi-13c.svg" alt="">
    <div class="item-info">
        <p>Redmi 13C</p>
        <h5>R$ 900,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Redmi 13C">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="xiaomi">
    <img src="img/poco-c65.svg" alt="">
    <div class="item-info">
        <p>Poco C65</p>
        <h5>R$ 800,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Poco C65">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="xiaomi">
    <img src="img/redmi-note-13.svg" alt="">
    <div class="item-info">
        <p>Redmi Note 13</p>
        <h5>R$ 1200,00</h5>
        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Redmi Note 13">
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




