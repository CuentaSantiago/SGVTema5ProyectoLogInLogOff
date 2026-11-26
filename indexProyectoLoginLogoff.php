<!DOCTYPE html>
<html lang="es">
    <!--
    Autor: Santiago González Vicente
    Fecha Modificacion: 2026-09-28
    Descripcion: Indice DAW2
    -->
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" type="image/jpg" href="webroot/favicon/favicon.ico">
        <link rel="stylesheet" type="text/css" href="webroot/css/estilos.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <title>Santiago González Vicente</title>
    </head>
    <body>
        <header>
            <img src="webroot/images/images.png" alt="Logo"/>
            <h1>UT5: Proyecto LogIn LogOff</h1>
            <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
                <select name="idioma" id="idioma" onchange="this.form.submit()">
                    <option value="es" <?php echo ($_COOKIE['cookieIdioma'] == 'es') ? 'selected' : ''; ?>>🇪🇸 Español</option>
                    <option value="en" <?php echo ($_COOKIE['cookieIdioma'] == 'en') ? 'selected' : ''; ?>>🇬🇧 English</option>
                    <option value="pt" <?php echo ($_COOKIE['cookieIdioma'] == 'pt') ? 'selected' : ''; ?>>🇵🇹 Português</option>
                </select>
            </form>
        </header>
        <main>
            <form name="input" action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
                <div class="botones"><input type="submit" name="submit" value="Entrar"/></div>
            </form>
        </main>
        <footer>
            <p><time datetime="2026-09-14">2026-2027</time> IES LOS SAUCES. ©Todos los derechos reservados</p>
            <p>Santiago González Vicente. 14/09/2026</p>
            <a href="https://github.com/CuentaSantiago/SGVDWESProyectoTema5" target="_blank" rel="noopener"><i class="fa fa-github" style="font-size:40px; margin-right: 15px;"></i></a>
            <a href="../SGVDWESProyectoDWES/indexProyectoDWES.php"><i class="fa fa-home" style="font-size:40px; margin-right: 15px;"></i></a>
        </footer>
    </body>
</html>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (!isset($_COOKIE['cookieIdioma'])) {
    setcookie("cookieIdioma", "es", strtotime("+1 week"));
}
//si el usuario cambia de idioma a uno no saleccionado 
if (isset($_REQUEST['idioma'])&&$_COOKIE['cookieIdioma']!=$_REQUEST['idioma']) {
    setcookie("cookieIdioma", $_REQUEST['idioma'], strtotime("+1 week"));
    // Recargamos la pagina para que $_COOKIE ya tenga el idioma nuevo y se marque su bandera
    header("Location: ". $_SERVER['PHP_SELF']);
    exit;
}
if (isset($_POST['submit'])) {
    header("Location: codigoPHP/Login.php");
    exit();
}
?>