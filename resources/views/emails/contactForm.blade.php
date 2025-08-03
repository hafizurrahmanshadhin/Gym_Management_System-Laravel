<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Message</title>
    <style>
        h2 {
            font-family: Arial, Helvetica, sans-serif;
            color: #ff6700;
        }

        .title {
            font-size: 16px;
            color: gray;
            font-family: sans-serif;
        }

        .msg {
            font-size: 18px;
            font-family: sans-serif;
            color: black;

        }
    </style>
</head>

<body>
    <h2>You have a new contact request!</h2>
    <p class="title">Name: <span class="msg">{{ $name }}</span></p>
    <p class="title msg">Email: <span class="msg">{{ $email }}</span></p>
    <p class="title">Message:</p>
    <p class="msg">{{ $content }}</p>
</body>

</html>
