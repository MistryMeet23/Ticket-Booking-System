<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <style>
        .container {
            border-spacing: 10px;
            font-family: Montserrat, sans-serif;
            font-size: 18px !important;
            border: 2px solid grey;
            margin-top: 50px;
            margin-bottom: 200px;
            padding: 50px 120px 50px 150px;
            text-align: center;
        }

        h1 {
            text-transform: capitalize;
        }

        .button-container {
            margin-top: 20px;
        }

        .button {
            background-color: black;
            border: 2px solid black;
            display: inline-block;
            padding: 10px 20px;
            margin-right: 10px;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <?php include 'homehead.php'; ?>

    <h1><center><b><img src="https://img.icons8.com/clouds/90/000000/add-bookmark.png"/> Welcome To Mh-Ticket Booking Portal <img src="https://img.icons8.com/clouds/90/000000/add-bookmark.png"/></b></center></h1>

    <div class="container">
        <div class="button-container">
            <a href="book.php" class="button"><img src="https://img.icons8.com/nolan/54/train.png"/> Book Train Tickets</a>
            <a href="bookbus.php" class="button"><img src="https://img.icons8.com/nolan/54/bus.png"/> Book Bus Tickets</a>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>
