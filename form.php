<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP SMS</title>
</head>
<body>
     <h1> SMS</h1>

     <form method="post" action="send.php">

        <label for="number">Number</label>
        <input type="text" name="number" id="number" />

        <label for="message">Message</label>
        <textarea name="message" id="message"></textarea>

        <feildset>
             <legend>Provider</legend>

             <label>
            <input type="radio" name="provider" value="infobip" checked /> infobip
</label>

 <button>Send</button>




</body>
</html>