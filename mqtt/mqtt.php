<script>
    var i = 0;
    // var client = new Messaging.Client("innovph.com", 9001, "myclientid_" + parseInt(Math.random() * 100, 10));

    var client = new Messaging.Client("innovph.com", 9002, "myclientid_" + parseInt(Math.random() * 100, 10), "/mqtt", true);


    //a = new AudioContext(); // browsers limit the number of concurrent audio contexts,

    client.onConnectionLost = function(responseObject) {
        toastr.error('Trying to reconnect...', 'Server not responding.', {
            closeButton: true,
            timeOut: 3000,
            progressBar: true,
            allowHtml: true
        });
        MQTTreconnect();
    };

    function MQTTreconnect() {
        if (client.connected) {
            return;
        }
        //console.log("ATTEMPTING TO RECONNECT");
        // Set a timeout before attempting to reconnect
        setTimeout(function() {
            // Try to reconnect
            client.connect(options);
        }, 5000); // You can adjust the timeout duration as needed
    }

    //Connect Options
    var options = {
        timeout: 3,
        useSSL: true,
        keepAliveInterval: 60,
        userName: '****',
        password: '****',
        onSuccess: function() {
            client.subscribe('MEDSPIN/WebUpdate', {
                qos: 0
            });
            client.subscribe('MEDSPIN/LastMedTaken', {
                qos: 0
            });
            toastr.success('', 'Server OK!');

            var message = new Messaging.Message('New Message');
            message.destinationName = 'newTopicTest';
            message.qos = 0;
            client.send(message);
        },

        onFailure: function(message) {
            //beeps(10,1000,1000);
            toastr.error('Trying to reconnect...', 'Server not responding.', {
                closeButton: true,
                timeOut: 3000,
                progressBar: true,
                allowHtml: true
            });
            MQTTreconnect();
        }

    };

    var publish = function(payload, topic, qos) {
        var message = new Messaging.Message(payload);
        message.destinationName = topic;
        message.qos = qos;
        client.send(message);
    }

    client.onMessageArrived = function(message) {
        var x = message.payloadString;
        console.log(x);
        //a = new AudioContext(); // browsers limit the number of concurrent audio contexts,
        if (message.destinationName == "MEDSPIN/WebUpdate") {
            initDisplay();
        }
        //a = new AudioContext(); // browsers limit the number of concurrent audio contexts,
        // if (message.destinationName == "MEDSPIN/LastMedTaken") {

        //     toastr.error('Last med taken', 'Please refill.', {
        //         closeButton: true,
        //         timeOut: 3000,
        //         progressBar: true,
        //         allowHtml: true
        //     });
        // }
    }
</script>