<div class="row" id="bg-celulares">
    <div class="col s12 m2 l2" id="sidebar">
        <aside>
            <h6>Adicionar Filtro</h6>
            <hr>
            <span>
                <button onclick="filterItems('fone2')">Fones com fio</button>
            <br>
            <br>
            </span>
            <span>
                <button onclick="filterItems('fone')">Fones bluetooth</button>
            <br>
            <br>
            </span>
            <span>
                <button onclick="filterItems('pau')">Paus de selfie</button>
            <br>
            <br>
            </span>
            <span>
                <button onclick="filterItems('pendrive')">Pendrives</button>
            <br>
            <br>
            </span>
            <span>
                <button onclick="filterItems('carregador')">Carregadores</button>
            <br>
            <br>
            </span>
            <span>
                <button onclick="filterItems('alexa')">Alexas</button>
            <br>
            <br>
            </span>
            <span>
                <button onclick="filterItems('controle')">Controles</button>
            <br>
            <br>
            </span>
                <button onclick="filterItems('')" id="botao-filtro">Todos</button>
            <span>
        </aside>
    </div>

    <div class="col s12 m10 l0" id="celulares">
        <div class="item" name="fone">
            <img src="img/fone-bluetooth1.svg" alt="">
            <div class="item-info">
                <p>Fone Bluetooth</p>
                <h5>R$ 80,00</h5>
                        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Fone Bluetooth">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
            </div>
        </div>
        <div class="item" name="fone2">
        <img src="img/headset2.svg" alt="">
            <div class="item-info">
                <p>Headset Gamer 730</p>
                <h5>R$ 55,00</h5>
                        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Headset Gamer 730">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
            </div>
        </div>
        <div class="item" name="fone">
        <img src="img/fone-bluetooth6.svg" alt="">
            <div class="item-info">
                <p>Air Pods</p>
                <h5>R$ 1200,00</h5>
                        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Air Pods">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
            </div>
        </div>
        <div class="item" name="fone2">
        <img src="img/fone-fio1.svg" alt="">
        <div class="item-info">
                <p>Fone Kz Edx Pro</p>
                <h5>R$ 70,00</h5>
                        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Fone Kz Edx Pro">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
            </div>
        </div>
        <div class="item" name="fone2">
        <img src="img/fone-fio2.svg" alt="">
        <div class="item-info">
                <p>Fone de Ouvido</p>
                <h5>R$ 5,00</h5>
                        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Fone de Ouvido de fio">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
            </div>
        </div>
        <div class="item" name="pendrive">
        <img src="img/pendrive-multilaser.svg" alt="">
        <div class="item-info">
                <p>Pendrive Multilaser</p>
                <h5>R$ 29,80</h5>
                        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Pendrive Multilaser 32GB">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
            </div>
        </div>
        <div class="item" name="pendrive">
        <img src="img/pendrive-sandisk.svg"">
        <div class="item-info">
                <p>Pendrive Sandisk</p>
                <h5>R$ 49,80</h5>
                        <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Pendrive Sandisk 256GB">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
            </div>
        </div>
        <div class="item" name="pendrive">
        <img src="img/pendrive.svg">
        <div class="item-info">
                <p>Pendrive Mini 8GB</p>
                <h5>R$ 4,20</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Pendrive Mini 8GB">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="carregador">
<img src="img/cabo-displayport.svg">
        <div class="item-info">
            <p>Cabo Displayport</p>
            <h5>R$ 20,00</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Cabo Displayport">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="carregador">
<img src="img/carregador-miniusb.svg">
    <div class="item-info">
            <p>Carregador 6 entr...</p>
            <h5>R$ 38,90</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Carregador 6 entradas USB">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="carregador">
    <img src="img/carregador-miniusb2.svg">
    <div class="item-info">
            <p>Carregador minUSB</p>
            <h5>R$ 16,00</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Carregador miniUSB">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="fone">
    <img src="img/fone-bluetooth4.svg">
    <div class="item-info">
            <p>Fone Bluetooth LED</p>
            <h5>R$ 24,00</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Fone Bluetooth com LED">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="fone">
    <img src="img/fone-bluetooth3.svg">
    <div class="item-info">
            <p>Fone Thinkplus</p>
            <h5>R$ 28,00</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Fone Bluetooth ThinkPlus">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="pau">
    <img src="img/pauselfie-1.svg">
    <div class="item-info">
            <p>Pau de Selfie Color</p>
            <h5>R$ 29,00</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Pau de Selfie Colorido">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="pau">
    <img src="img/pauselfie-2.svg">
    <div class="item-info">
            <p>Pau de Selfie e Tripé</p>
            <h5>R$ 27,00</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Pau de Selfie e Tripé">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="pau">
    <img src="img/pauselfie-3.svg">
    <div class="item-info">
            <p>Estabilizador </p>
            <h5>R$ 35,60</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Pau de Selfie e Estabilizador">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="fone2">
    <img src="img/headset1.svg">
    <div class="item-info">
            <p>Headset JBL</p>
            <h5>R$ 400,00</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Headset JBL">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="fone2">
    <img src="img/headset3.svg">
    <div class="item-info">
            <p>Headset Gatinho</p>
            <h5>R$ 239,70</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Headset Gatinho">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="fone">
    <img src="img/headset4.svg">
    <div class="item-info">
            <p>Headset Musical</p>
            <h5>R$ 42,00</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Headset Bluetooth Musical">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="fone">
    <img src="img/fone-bluetooth5.svg">
    <div class="item-info">
            <p>Air Pods Pro</p>
            <h5>R$ 1399,99</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Air Pods Pro">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="carregador">
    <img src="img/carregador-portatil.svg">
    <div class="item-info">
            <p>Carregador Portátil</p>
            <h5>R$ 23,50</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Carregador Portátil">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="carregador">
    <img src="img/carregador-miniusb3.svg">
    <div class="item-info">
            <p>Cabo USB</p>
            <h5>R$ 12,00</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Cabo USB">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="carregador">
    <img src="img/carregador-tipoc1.svg">
    <div class="item-info">
            <p>Carregador tipo C</p>
            <h5>R$ 21,00</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Carregador tipo C">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="carregador">
    <img src="img/carregador-iphone.svg">
    <div class="item-info">
            <p>Carregador Iphone</p>
            <h5>R$ 33,00</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Carregador Iphone">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
    </div>
</div>
<div class="item" name="controle">
    <img src="img/controle-lilas.svg" alt="">
    <div class="item-info">
        <p>Controle Lílas</p>
        <h5>R$ 370,80</h5>
                <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Controle Bluetooth Lílas">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
        </div>
    </div>
    <div class="item" name="controle">
        <img src="img/controle-ps4.svg" alt="">
        <div class="item-info">
            <p>Controle PS4</p>
            <h5>R$ 350,80</h5>
                    <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Controle PS4">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
        </div>
    </div>
    <div class="item" name="controle">
        <img src="img/controle-ps5.svg" alt="">
        <div class="item-info">
            <p>Controle PS5</p>
            <h5>R$ 420,80</h5>
                    <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Controle PS5">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
        </div>
    </div>
    <div class="item" name="controle">
        <img src="img/controle-xbox.svg" alt="">
        <div class="item-info">
            <p>Controle Xbox</p>
            <h5>R$ 365,90</h5>
                    <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Controle Xbox">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
        </div>
    </div>
    <div class="item" name="alexa" id="alexa">
        <img src="img/alexa-echodot5.svg" alt="">
        <div class="item-info">
            <p>Alexa Echo Dot 5</p>
            <h5>R$ 549,80</h5>
                    <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Alexa Echo Dot 5">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
        </div>
    </div>
    <div class="item" name="alexa">
        <img src="img/alexa-echo5.svg" alt="">
        <div class="item-info">
            <p>Alexa Echo 5</p>
            <h5>R$ 346,80</h5>
                    <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Alexa Echo 5">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
        </div>
    </div>
    <div class="item" name="alexa">
        <img src="img/alexa-echospot.svg" alt="">
        <div class="item-info">
            <p>Alexa Echo Spot</p>
            <h5>R$ 274,80</h5>
                    <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Alexa Echo Spot">
            <button class="waves-effect waves-light btn-large" id="item-btn" name="comprar"><i class="material-icons right">shopping_cart</i>Comprar</button>
        </form>
        </div>
    </div>
    <div class="item" name="alexa">
        <img src="img/alexa-pop.svg" alt="">
        <div class="item-info">
            <p>Alexa Pop</p>
            <h5>R$ 298,00</h5>
                    <form action="user/compra.php" method="POST">
            <input type=hidden name=celular value="Alexa Pop">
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