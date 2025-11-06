<!DOCTYPE html>
<html >
<head>
    <title>AnyCable Test</title>
</head>
<body>
    <h1>AnyCable Test Page</h1>
    
    <div>
        <button onclick="sendMessage()">Xabar Yuborish</button>
        <button onclick="connectWebSocket()">WebSocket ga Ulanish</button>
        <button onclick="disconnectWebSocket()">WebSocket dan Chiqish</button>
    </div>
    
    <div id="messages" style="margin-top: 20px; padding: 10px; border: 1px solid #ccc; height: 300px; overflow-y: scroll;">
        <!-- Xabarlar shu yerda ko'rinadi -->
    </div>

    <script>
        let websocket = null;
        
        function connectWebSocket() {
            // WebSocket connection
            websocket = new WebSocket('ws://localhost:8080/cable');
            
            websocket.onopen = function() {
                addMessage('WebSocket ga ulandi');
                
                // Subscribe so'rovi
                const subscribeMsg = {
                    "command": "subscribe",
                    "identifier": JSON.stringify({
                        "channel": "TestChannel"
                    })
                };
                websocket.send(JSON.stringify(subscribeMsg));
            };
            
            websocket.onmessage = function(event) {
                const data = JSON.parse(event.data);
                console.log('Qabul qilindi:', data);
                
                if (data.type === 'welcome') {
                    addMessage('Server: Ulanish muvaffaqiyatli');
                } else if (data.type === 'confirm_subscription') {
                    addMessage('Server: Channel ga ulandi');
                } else if (data.message) {
                    addMessage('Xabar: ' + JSON.stringify(data.message));
                }
            };
            
            websocket.onerror = function(error) {
                addMessage('Xato: ' + error);
            };
            
            websocket.onclose = function() {
                addMessage('WebSocket ulanishi uzildi');
            };
        }
        
        function disconnectWebSocket() {
            if (websocket) {
                websocket.close();
                websocket = null;
                addMessage('WebSocket dan chiqildi');
            }
        }
        
        function sendMessage() {
            // Laravel endpoint-ga POST so'rov
            fetch('/send-message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message: 'Frontend dan yuborilgan xabar - ' + new Date().toLocaleTimeString()
                })
            })
            .then(response => response.json())
            .then(data => {
                addMessage('Yuborildi: ' + data.message);
            })
            .catch(error => {
                addMessage('Xato: ' + error);
            });
        }
        
        function addMessage(text) {
            const messagesDiv = document.getElementById('messages');
            const messageElement = document.createElement('div');
            messageElement.textContent = text;
            messageElement.style.padding = '5px';
            messageElement.style.borderBottom = '1px solid #eee';
            messagesDiv.appendChild(messageElement);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }
        
        // Sahifa yuklanganda avtomatik ulanish
        window.onload = connectWebSocket;
    </script>
</body>
</html>