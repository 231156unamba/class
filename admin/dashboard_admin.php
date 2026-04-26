<?php include_once '../config/config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $APP_NAME; ?></title>

    <link rel="icon" href="<?php echo $LOGO; ?>">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            text-align: center;
            background-image: url('../assets/img/cui.jpg');
            background-size: center;
            background-repeat: no-repeat;
            background-position: center;

        }

        h1 {
            margin-top: 50px;
            font-size: 45px;
            color: red;
        }

        .contenedor {
            margin-top: 80px;
        }

        .btn {
            display: inline-block;
            padding: 20px 40px;
            margin: 20px;
            font-size: 20px;
            border: none;
            cursor: pointer;
            border-radius: 10px;
            background-color: red;  
            color: white;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #4d6bff;
        }
    </style>
</head>
<body>

    <h1><?php echo $APP_NAME; ?></h1>

    <div class="contenedor">
        <a href="admin/dashboard_admin" class="btn">ADMIN</a>
        <a href="cliente/" class="btn">CLIENTE</a>
        <a href="conductor/" class="btn">CONDUCTOR</a>
    </div>

</body>
</html>