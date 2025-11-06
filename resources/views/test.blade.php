<!DOCTYPE html>
<html>

<head>
    <title>Pusher WebSocket Test</title>
</head>

<body>
    <h1>Pusher WebSocket Test</h1>
    <div>
        <button onclick="connectWebSocket()">Ulanish</button>
        <button onclick="sendMessage()">Xabar yuborish</button>
        <button onclick="disconnectWebSocket()">Chiqish</button>
    </div>

    <div id="messages"
        style="margin-top: 20px; padding: 10px; border: 1px solid #ccc; height: 300px; overflow-y: scroll;">
    </div>

    <script>
        let websocket = null;

        function connectWebSocket() {
            websocket = new WebSocket('ws://localhost:8080/app/tk4os8hoeswoio5sfhdu?protocol=7&client=js&version=8.4.0-rc2&flash=false');

            websocket.onopen = function () {
                addMessage('✅ WebSocket ulandi');

                // Pusher subscribe eventini yuboramiz
                const subscribeMsg = {
                    event: "pusher:subscribe",
                    data: {
                        channel: "orders"
                    }
                };

                websocket.send(JSON.stringify(subscribeMsg));
            };

            websocket.onmessage = function (event) {
                try {
                    const data = JSON.parse(event.data);
                    console.log('Qabul qilindi:', data);

                    if (data.event === 'pusher:connection_established') {
                        addMessage('🎉 Pusher: Connection established');
                    } else if (data.event === 'pusher_internal:subscription_succeeded') {
                        addMessage('📡 Channelga ulandi: orders');
                    } else if (data.event === 'new-order') {
                        addMessage('🧾 Yangi buyurtma: ' + JSON.stringify(data.data));
                    } else {
                        addMessage('💬 ' + JSON.stringify(data));
                    }
                } catch (e) {
                    addMessage('⚠️ JSON parse xato: ' + event.data);
                }
            };

            websocket.onerror = function (error) {
                addMessage('❌ Xato: ' + error.message);
            };

            websocket.onclose = function () {
                addMessage('🔌 WebSocket yopildi');
            };
        }

        function sendMessage() {
            fetch('/send-message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message: 'Frontend dan yuborildi ' + new Date().toLocaleTimeString()
                })
            })
                .then(res => res.json())
                .then(data => addMessage('Yuborildi: ' + data.message))
                .catch(err => addMessage('Xato: ' + err));
        }

        function disconnectWebSocket() {
            if (websocket) {
                websocket.close();
                websocket = null;
                addMessage('🔕 Ulanish yopildi');
            }
        }

        function addMessage(text) {
            const messagesDiv = document.getElementById('messages');
            const el = document.createElement('div');
            el.textContent = text;
            el.style.padding = '5px';
            el.style.borderBottom = '1px solid #eee';
            messagesDiv.appendChild(el);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }

        window.onload = connectWebSocket;
    </script>
</body>

</html>