<?php

$host = "localhost";

$port = "5432";

$dbname = "cine_je";

$user = "postgres";

$password = "info2023";




$connection = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");




$query1 = "SELECT * FROM salas";

$resultado3 = pg_query($connection, $query1);

?>




<!DOCTYPE HTML>

<html>

<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Magic Cinema</title>




<link href="templatemo_style.css" rel="stylesheet" type="text/css" />




<script type="text/javascript" src="js/jquery.min.js"></script>

<link rel="stylesheet" href="css/slimbox2.css" type="text/css" media="screen" />

<script type="text/JavaScript" src="js/slimbox2.js"></script>

<script type="text/JavaScript" src="funciones.js"></script>




<script language="javascript" type="text/javascript">

function clearText(field)

{

    if (field.defaultValue == field.value) field.value = '';

    else if (field.value == '') field.value = field.defaultValue;

}

</script>

</head>

<body>

<div id="templatemo_body_wrapper">

<div id="templatemo_wrapper">

    <p></p>

   

    <div id="templatemo_middle" align="center">

    <table id="table" width="1000">

    <td>

    <table align="center" width="800" height="300">

    <form name="savesala" onsubmit="return formu(this)" method="POST" action="savesala.php" enctype="multipart/form-data">

        <tr>

            <td colspan="2">

                <center><h1>Add Cinema Room</h1></center>

            </td>

        </tr>

        <tr>

            <td>

                <img width="250" height="300" src="imag/sala1.jpg">

            </td>

            <td align="right">

                <b>Name: </b> <input type="text" name="nombre" size="33" onkeypress="soloLetras()" onfocus="if (this.value == 'Escriba un titulo') {this.value='', this.style.border = '',this.style.color =''}"/><p></p>

                <b>Capacity:</b> <input type="text" name="capa" size="33" onkeypress="soloLetras()" /><p></p>

                <b>Tipo de sala:</b>

                <select maxlength="1" name="tipo">

                    <option value="Convensional">Convensional</option>

                    <option value="Vip">Vip</option>

                </select><p></p>

            </td>

        </tr>

        <tr>

            <td colspan="2">

                <center>

                    <input type="submit" name="guardar" value="Upgrade" />

                    <button type='button' class="btn blue  darken-4" value='Back' onClick='history.go(-1);'>Cancel</button>

                </center>

            </td>

        </tr>

    </form>

    </table>




    <table align="center" width="500">

        <td colspan="6">

            <center><h1 style="color:orange">Cinema Room</h1></center>

        </td>

        <div>

            <tr>

                <td><strong style="color:orange">Cinema Room</strong></td>

                <td><strong style="color:orange">Capacity</strong></td>

                <td><strong style="color:orange">Type</strong></td><br><br>

            </tr>

        </div>

        <tr>

            <?php

            while ($row3 = pg_fetch_assoc($resultado3)) {

            ?>

            <td>

                <strong><?php echo $row3['nombre']; ?></strong>

            </td>

            <td align="left" valign="top" width="100">

                <strong><?php echo $row3['capasidad']; ?></strong>

            </td>

            <td align="left" valign="top">

                <strong><?php echo $row3['tipo']; ?></strong>

            </td>

        </tr>

        <?php } ?>

    </table>

</body>

</html>