<!DOCTYPE html>
<html>

<head>
  <title>Text Input Logger</title>
  <link rel="stylesheet" href="toastr/toastr.css">
  <style>
    input,
    button {
      font-size: 20px;
      padding: 10px;
    }
  </style>
</head>

<script src="mqtt/mqttws31.js"></script>
<?php include("mqtt/mqtt.php"); ?>

<body onload="client.connect(options);">
  <h3>Enter something:</h3>
  <input type="text" id="topic" placeholder="Put Topic here!" />
  <input type="text" id="message" placeholder="Put Message here!" />
  <button onclick="logInput()">Send MQTT!</button>

  <script>
    function logInput() {
      const topic = document.getElementById("topic").value;
      const msg = document.getElementById("message").value;

      var message = new Messaging.Message(msg);
      message.destinationName = topic;
      message.qos = 0;
      client.send(message);
    }
  </script>
</body>

<script src="js/jquery.min.js"></script>
<script src="toastr/toastr.min.js"></script>

</html>