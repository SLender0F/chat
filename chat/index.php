<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="manifest" href="sys/manifest.json"> -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/general.css">
    <link rel="icon" href="sys/favicon.ico" type="image/x-icon">
    <title>CHAT - Место анонимности</title>
</head>

<body>
    <div class="conpad page-container">
        <div class="container" id="messagesContainer"></div>


        <div id="floatMenuPhantom"></div>
        <div class="conpad floatMenu" id="floatMenu">
            <div class="resize-handle" id="resizeHandle">
                <div></div>
            </div>
            <div>
                <textarea name="" id="messageInput" placeholder="Напишите, пожалуйста, своё любое сообщение"></textarea>
                <div id="sendBtn" tabindex="0">🚀</div>
            </div>
        </div>
    </div>


    <script src="script/resize.js"></script>
    <script src="script/general.js"></script>
    <script src="script/load-msg.js"></script>
    <script src="script/send-msg.js"></script>
    <script src="script/check-update.js"></script>
</body>

</html>