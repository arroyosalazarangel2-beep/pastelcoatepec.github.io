<!DOCTYPE html>
<?php 
 
include ("conexion.php");
$cliente = "";
$telefono ="";
$mensaje = "";

if(isset($_POST ['enviar'])){
$cliente = ($_POST[ 'cliente']);
$telefono = ($_POST[ 'telefono']);
$producto = ($_POST[ 'producto']);
$cantidad = ($_POST[ 'cantidad']);
$comentario  = ($_POST[ 'comentario']);

//sentencia sql 

$sql = "INSERT INTO pedido (cliente, telefono, producto , cantidad , comentario) VALUES ('$cliente','$telefono','$producto','$cantidad','$comentario')";


//consulta
$query = mysqli_query ($con,$sql);

if ($query){
    echo"Usuario Insertado correctamente ";
}
else{
    echo "Usuario no Agregado";
}
}

?>

<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title class="titulo-header">PASTELERIA COATEPEC</title>
    <link rel="stylesheet" type="text/css" href="pacss.css">
    <link rel="icon" href="pas.png" type="image/png">
</head>
<body>
    <header>
        <div>
            <h1> PASTELERIA COATEPEC </h1>
            <center><label> Una pastelería de gustos finos </label></center>
            <img src="img/logospas.png" class="logo-header">
        </div>
    </header>
    <center>
    <nav>
        <a href="#productos">Productos</a> 
        <a href="#promocion">Promociones</a> 
        <a href="#pedido">Pedido</a> 
    </nav>
</center>
    <section id="quienes">
        <div>
            <img src="img/haciendo.png" alt="Haciendo pastel">
        </div>
        <div>
            <center> <h2 style="color: #D4AF37; font-size: 2rem; margin-bottom: 15px;">¿Quiénes somos?</h2> </center>
            <p>Somos una pastelería que tiene una gran variedad de postres, hechos de forma artesanal y con los mejores ingredientes. Ademas contamos con el reconocimiento de la mejor pasteleria a nivel mundial.</p>
        </div>
    </section>

    <section id="productos">
        <center><h2 style="color: #D4AF37; font-size: 2rem; margin-bottom: 40px;">Nuestros Productos Gourmet</h2></center>

        <article>
            <div>
                <h2><i>Pastel de Chocolate</i></h2>
                <h4> * OPCION PREMIUM DE LA SEMANA </h4>
                <p>Pastel relleno de chocolate con almendras y cobertura de alta calidad.</p>
                <p><b>Opciones:</b> Amargo, Blanco o con Almendras.</p>
                <h3>Precio: $380</h3><br>

                <h4> 👀 Observa el gran descuento con el que cuenta !!SOLO ESTA SEMANA ¡¡ </h4>
            </div>
            <div>
                <img src="img/tel.png" alt="Pastel de Chocolate" title="Pastel de Chocolate">
            </div>
        </article>

        <article style="flex-direction: row-reverse;">
            <div>
                <h2><i>Galleta de Fresa</i></h2>
                <p>Galleta crocante rellena de una fina crema de fresa con fruta natural.</p>
                <p><b>Opciones:</b> Con chocolate o con durazno.</p>
                <h3>Precio: $150</h3>
            </div>
            <div>
                <img src="img/galleta.png" alt="Galleta" title="Galleta">
            </div>
        </article>

        <article>
            <div>
                <h2><i>Tiramisú Italiano</i></h2>
                <p>Clásico postre italiano con capas de bizcocho sopeado en café espresso, crema de mascarpone y cocoa espolvoreada.</p>
                <p><b>Detalle:</b> Elaborado con café de altura de Coatepec.</p>
                <h3>Precio: $290</h3>
            </div>
            <div>
                <img src="img/tira.png" alt="Tiramisú" title="Tiramisú">
            </div>
        </article>

        <article style="flex-direction: row-reverse;">
            <div>
                <h2><i>Pay de Queso </i></h2>
                <p>Nuestro exquisito pay de queso hecho sobre una masa de galletas con mantequilla.</p>
                <p><b>Toping opcional:</b> Mermelada de frutos rojos o zarzamora.</p>
                <h3>Precio: $260</h3>
            </div>
            <div>
                <img src="img/pay.png" alt="Pay" title="Pay">
            </div>
        </article>

        <article>
            <div>
                <h2><i>Flan Napolitano</i></h2>
                <p>Suave y cremoso flan casero horneado lentamente a baño maría, bañado en un exquisito caramelo hecho a base de caña de azucar.</p>
                <p><b>Porción:</b> Familiar (8-10 rebanadas).</p>
                <h3>Precio: $190</h3>
            </div>
            <div>
                <img src="img/flan.png" alt="Flan" title="Flan">
            </div>
        </article>

        <article style="flex-direction: row-reverse;">
            <div>
                <h2><i>Besos de Nuez (Caja)</i></h2>
                <p>Delicadas y finas galletas de mantequilla con de nuez pecana picada, cubiertas de azúcar glass.</p>
                <p><b>Presentación:</b> Caja artesanal con 24 piezas.</p>
                <h3>Precio: $135</h3>
            </div>
            <div>
                <img src="img/besos.png" alt="Besos de Nuez"  title="Besos de Nuez">
            </div>
        </article>
    </section>

    <section id="promocion">
        <center><h2 style="color: #D4AF37; font-size: 2rem; margin-bottom: 20px;">¡¡Promocion de la semana!!</h2></center>
        <?php
        $_prod1="Pastel de chocolate";
        $_precio1=380;
        
        echo "<strong>Recomendación:</strong> ¡¡¡Por cada  " . $_prod1 . " que compres esta semana tendras un mayor mayor descuento ¡¡¡¡¡.";
        echo "<hr><br>Descuentos por cantidad:<br>";

        for ($i=1; $i<=5 ; $i++){
            $descuento = $i * 5;
            $total = $_precio1 * $i;
            $total_desc = $total - ($total * ($descuento / 100));
            echo " - En la compra de  " . $i ." ".  $_prod1 ." : $" . $total . " → $" . number_format($total_desc, 2) . " con " . $descuento . "% de descuento<br>";
        }
        ?>
    </section>

    <section id="pedido">
        <center><h2 style="color: #D4AF37; font-size: 2rem; margin-bottom: 20px;">Haz tu pedido</h2></center>
        <form action ="" method="POST">
            <input type="text" name="cliente" placeholder="TU NOMBRE" required="">
            <input type="text" name="telefono" placeholder="NÚMERO DE TELEFONO" required="">

            <label> Elige tu postre:</label>
            <select name="producto">
                <option value="Pastel">Pastel de chocolate $380</option>
                <option value="Galletas">Caja de galletas $150</option>
                <option value="Tiramisú">Tiramisú completo de 800gr $290</option>
                <option value="Pay de queso">Pay entero de 8 rebanadas $260</option>
                <option value="Flan Napolitano">Flan tamaño familiar 8-10 rebanadas $190</option>
                <option value="Besos de Nuez">besos de nuez Caja de 24 piezas  $135</option>
            </select>
 
            <label> Elige la cantidad de postres que compraras </label>
            <select name="cantidad">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            
            <label> Algun comentario que desees agregar para tu postre: </label>
            <textarea rows="3" cols="50" name="comentario" placeholder="ESCRIBE ALGUN COMENTARIO"> </textarea>
            <input type="submit" name="enviar" value="ENVIAR PEDIDO">
        </form>
    </section>

    <footer>
        <label>Estamos ubicados en la 2a Calle Miguel Lerdo 38, Centro, 91500 Centro, Ver.</label><br><br>
        <label>@pastelcoate en ig </label><br>
        <label>&copy; 2026 Pastelería Artesanal</label>
    </footer>
</body>
</html>