<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title> MRSX - WEBSITE  </title>
    <style>
        body {
            background-color: #000;
            color: #fff;
            margin: 0;
            padding: 20px;
            font-family: 'Courier New', Courier, monospace;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }
        #terminal-bg {
            position: absolute;
            top: 10px;
            left: 10px;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.4);
            line-height: 1.2;
            z-index: 1;
        }
        .container {
            z-index: 10;
            border: 2px solid #fff;
            padding: 30px;
            background: rgba(0, 0, 0, 0.95);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
            text-align: center;
            max-width: 80%;
        }
        .system-header {
            font-weight: bold;
            border-bottom: 1px solid #fff;
            padding-bottom: 10px;
            margin-bottom: 20px;
            letter-spacing: 3px;
        }
        .cursor {
            display: inline-block;
            width: 10px;
            background: #fff;
            animation: blink 0.8s infinite;
        }
        @keyframes blink { 50% { opacity: 0; } }
    </style>
</head>
<body>

    <div id="terminal-bg"></div>

    <div class="container">
        <div class="system-header">[ MRSX OPERATING SYSTEM ]</div>
        <div id="main-status">
            INITIALIZING SECURE PROTOCOLS...
        </div>
        <div style="margin-top: 20px; font-size: 14px; opacity: 0.8;">
            STATUS: <span id="dynamic-status">OFFLINE</span><span class="cursor">&nbsp;</span>
        </div>
    </div>

    <script>
        const bgTerminal = document.getElementById('terminal-bg');
        const dynamicStatus = document.getElementById('dynamic-status');
        
        // قائمة بالأوامر اللي راح تظهر بشكل عشوائي في الخلفية
        const logs = [
            "> FETCHING DATA FROM MRSX_SERVER...",
            "> ENCRYPTING PACKETS [AES-256]...",
            "> BYPASSING FIREWALL... SUCCESS",
            "> CHECKING SYSTEM INTEGRITY...",
            "> ALERT: UNAUTHORIZED ACCESS DETECTED",
            "> TRACING IP... 192.168.1.1",
            "> LOADING ETHICAL_HACKING_TOOLS...",
            "> KERNEL_LOADED: 0x8821AF",
            "> CLEANING CACHE...",
            "> ESTABLISHING VPN TUNNEL..."
        ];

        function addLog() {
            const line = logs[Math.floor(Math.random() * logs.length)];
            const div = document.createElement('div');
            div.textContent = line;
            bgTerminal.appendChild(div);

            // حذف الأسطر القديمة عشان لا يثقل المتصفح
            if (bgTerminal.childNodes.length > 25) {
                bgTerminal.removeChild(bgTerminal.firstChild);
            }
        }

        // تغيير الحالة في المربع النصي كل شوية
        const statuses = ["SHUTDOWN", "MAINTENANCE", "UNDER_CONSTRUCTION", "HIDDEN"];
        setInterval(() => {
            dynamicStatus.textContent = statuses[Math.floor(Math.random() * statuses.length)];
        }, 3000);

        // تشغيل اللوجات في الخلفية بسرعة متغيرة
        setInterval(addLog, 800);
    </script>
</body>
</html>