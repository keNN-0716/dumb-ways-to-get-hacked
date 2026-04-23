<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dumb Ways to Get Hacked</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(120, 0, 255, 0.3) 0%, transparent 40%),
                radial-gradient(circle at 80% 20%, rgba(0, 200, 255, 0.2) 0%, transparent 40%),
                radial-gradient(circle at 50% 50%, rgba(255, 0, 150, 0.15) 0%, transparent 50%);
            animation: backgroundFloat 15s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes backgroundFloat {
            0%, 100% { transform: translate(0, 0); }
            33% { transform: translate(-30px, 30px); }
            66% { transform: translate(30px, -30px); }
        }

        .screen {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s ease;
            z-index: 1;
        }

        .screen.active {
            opacity: 1;
            pointer-events: all;
        }

        .menu-container {
            position: relative;
            z-index: 10;
            text-align: center;
            padding: 2rem;
        }

        .game-title {
            font-size: 4.5rem;
            font-weight: 900;
            color: #ffffff;
            text-shadow: 
                0 0 10px rgba(255, 255, 255, 0.7),
                0 0 20px rgba(150, 0, 255, 0.5),
                0 0 40px rgba(150, 0, 255, 0.3),
                0 4px 8px rgba(0, 0, 0, 0.5);
            margin-bottom: 1rem;
            letter-spacing: 2px;
            animation: titleGlow 3s ease-in-out infinite alternate;
            user-select: none;
        }

        @keyframes titleGlow {
            0% {
                text-shadow: 
                    0 0 10px rgba(255, 255, 255, 0.7),
                    0 0 20px rgba(150, 0, 255, 0.5),
                    0 0 40px rgba(150, 0, 255, 0.3),
                    0 4px 8px rgba(0, 0, 0, 0.5);
            }
            100% {
                text-shadow: 
                    0 0 15px rgba(255, 255, 255, 0.9),
                    0 0 30px rgba(0, 200, 255, 0.6),
                    0 0 60px rgba(0, 200, 255, 0.4),
                    0 4px 8px rgba(0, 0, 0, 0.5);
            }
        }

        .subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 4rem;
            letter-spacing: 6px;
            text-transform: uppercase;
            font-weight: 300;
        }

        .menu-buttons {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
            margin-bottom: 3rem;
        }

        .menu-btn {
            padding: 0.9rem 1.8rem;
            font-size: 1.05rem;
            font-weight: 600;
            color: #ffffff;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            letter-spacing: 1px;
            backdrop-filter: blur(10px);
            width: fit-content;
            margin: 0 auto;
            display: block;
        }

        .menu-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .menu-btn:hover {
            transform: scale(1.08) translateY(-3px);
            border-color: rgba(0, 200, 255, 0.8);
            box-shadow: 
                0 10px 30px rgba(0, 200, 255, 0.3),
                0 0 15px rgba(0, 200, 255, 0.2);
            background: linear-gradient(90deg, rgba(0, 200, 255, 0.1), rgba(255, 255, 255, 0.15), rgba(0, 200, 255, 0.1));
        }

        .menu-btn:hover::before {
            left: 100%;
        }

        .menu-btn:active {
            transform: scale(1.02) translateY(0);
            transition: all 0.1s ease;
        }

        .copyright {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        /* VIRUS POPPING GAME STYLES */
        .game-screen {
            background: radial-gradient(circle, #1a1a2e 0%, #16213e 100%);
        }

        .game-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            z-index: 100;
        }

        .game-info {
            color: #ffffff;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .back-btn {
            padding: 0.6rem 1.5rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: rgba(255, 80, 80, 0.4);
            border-color: rgba(255, 100, 100, 0.6);
        }

        .game-area {
            position: relative;
            width: 100%;
            height: calc(100vh - 85px);
            overflow: hidden;
            cursor: crosshair;
        }

        .virus {
            position: absolute;
            width: 70px;
            height: 70px;
            background: radial-gradient(circle at 30% 30%, #ff4444, #aa0000);
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 
                0 0 20px rgba(255, 0, 0, 0.6),
                inset 0 -10px 20px rgba(0, 0, 0, 0.3);
            animation: virusSpawn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), virusFloat 2s ease-in-out infinite;
            transition: transform 0.15s ease;
            z-index: 10;
        }

        .virus::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 20px;
            width: 10px;
            height: 10px;
            background: white;
            border-radius: 50%;
            opacity: 0.7;
        }

        .virus::after {
            content: '';
            position: absolute;
            top: 15px;
            right: 20px;
            width: 10px;
            height: 10px;
            background: white;
            border-radius: 50%;
            opacity: 0.7;
        }

        .virus:hover {
            transform: scale(1.15);
        }

        .virus.popped {
            animation: virusPop 0.4s ease forwards;
            pointer-events: none;
        }

        @keyframes virusSpawn {
            0% { transform: scale(0); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        @keyframes virusFloat {
            0%, 100% { transform: translateY(0px) rotate(-3deg); }
            50% { transform: translateY(-8px) rotate(3deg); }
        }

        @keyframes virusPop {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.5); opacity: 0.5; }
            100% { transform: scale(0); opacity: 0; }
        }

        /* ANTIVIRUS ICON STYLES */
        .antivirus {
            position: absolute;
            width: 90px;
            height: 90px;
            background: radial-gradient(circle at 30% 30%, #00c853, #00796b);
            border-radius: 50%;
            cursor: pointer;
            box-shadow:
                0 0 30px rgba(0, 200, 83, 0.7),
                inset 0 -10px 20px rgba(0, 0, 0, 0.3);
            animation: antivirusSpawn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275), antivirusPulse 1.5s ease-in-out infinite;
            transition: all 0.15s ease;
            z-index: 20;
            bottom: 40px;
            right: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
        }

        .antivirus:hover {
            transform: scale(1.2);
            box-shadow: 0 0 50px rgba(0, 200, 83, 0.9);
        }

        .antivirus:active {
            transform: scale(0.95);
        }

        @keyframes antivirusSpawn {
            0% { transform: scale(0); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        @keyframes antivirusPulse {
            0%, 100% { box-shadow: 0 0 30px rgba(0, 200, 83, 0.7); }
            50% { box-shadow: 0 0 50px rgba(0, 200, 83, 0.9), 0 0 70px rgba(0, 200, 83, 0.4); }
        }

        .antivirus.activated {
            animation: antivirusActivate 0.6s ease forwards;
            pointer-events: none;
        }

        @keyframes antivirusActivate {
            0% { transform: scale(1); }
            50% { transform: scale(2); opacity: 0.7; }
            100% { transform: scale(3); opacity: 0; }
        }

        /* EMAIL SPAM DETECTION GAME STYLES */
        .email-game-screen {
            background: radial-gradient(circle, #0f172a 0%, #1e293b 100%);
        }

        .email-container {
            padding: 2rem;
            max-width: 600px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            height: calc(100vh - 85px);
            justify-content: center;
        }

        .email-card {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 2rem;
            backdrop-filter: blur(10px);
            animation: emailSlideIn 0.4s ease-out;
        }

        @keyframes emailSlideIn {
            0% { transform: translateY(30px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }

        .email-from-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .email-address {
            font-size: 1.7rem;
            color: #ffffff;
            font-weight: 600;
            font-family: monospace;
            margin-bottom: 2rem;
            text-align: center;
            padding: 1rem;
            background: rgba(0,0,0,0.2);
            border-radius: 8px;
        }

        .email-actions {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
        }

        .email-btn {
            padding: 1rem 2rem;
            font-size: 1.8rem;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            min-width: 120px;
            transition: all 0.2s ease;
        }

        .email-btn.legitimate {
            background: linear-gradient(135deg, #00c853, #009624);
            box-shadow: 0 0 20px rgba(0, 200, 83, 0.4);
        }

        .email-btn.spam {
            background: linear-gradient(135deg, #ff5252, #c62828);
            box-shadow: 0 0 20px rgba(255, 82, 82, 0.4);
        }

        .email-btn:hover {
            transform: scale(1.1);
        }

        .email-btn:active {
            transform: scale(0.95);
        }

        .email-progress {
            text-align: center;
            color: rgba(255, 255, 255,0.6);
            font-size: 1rem;
        }

        /* POPUP AD GAME STYLES */
        .popup-game-screen {
            background: radial-gradient(circle, #0d1117 0%, #161b22 100%);
        }

        .pop-up-ad {
            position: absolute;
            width: 280px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
            animation: popupSlideIn 0.3s ease-out;
            z-index: 50;
        }

        .popup-header {
            background: linear-gradient(90deg, #e74c3c, #c0392b);
            color: white;
            padding: 0.6rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px 8px 0 0;
        }

        .popup-close-btn {
            width: 28px;
            height: 28px;
            background: rgba(255,255,255,0.2);
            border: none;
            border-radius: 50%;
            color: white;
            font-weight: bold;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        .popup-close-btn:hover {
            background: rgba(255,255,255,0.4);
            transform: scale(1.15);
        }

        .popup-content {
            padding: 1rem;
            color: #333;
            text-align: center;
        }

        @keyframes popupSlideIn {
            0% { transform: scale(0) translateY(50px); opacity: 0; }
            100% { transform: scale(1) translateY(0); opacity: 1; }
        }

        /* EMAIL SORTING GAME STYLES */
        .sort-game-screen {
            background: radial-gradient(circle, #12121f 0%, #1a1a2e 100%);
        }

        /* TRASH FILE GAME STYLES */
        .trash-game-screen {
            background: radial-gradient(circle, #1e1b36 0%, #272044 100%);
        }

        .trash-game-area {
            height: calc(100vh - 85px);
            display: flex;
            flex-direction: column;
            padding: 2rem;
            gap: 2rem;
        }

        .file-container {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 1.5rem;
            align-content: start;
            padding: 2rem;
            border: 2px dashed rgba(255,255,255,0.2);
            border-radius: 12px;
        }

        .trash-file {
            background: rgba(255,255,255,0.1);
            border: 2px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            padding: 1rem;
            cursor: grab;
            text-align: center;
            transition: all 0.2s ease;
            user-select: none;
        }

        .trash-file:hover {
            transform: scale(1.05);
            border-color: rgba(255,255,255,0.5);
            background: rgba(255,255,255,0.15);
        }

        .trash-file.dragging {
            opacity: 0.5;
            transform: scale(1.1);
        }

        .file-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .file-name {
            color: white;
            font-size: 0.8rem;
            word-break: break-all;
        }

        .trash-bin {
            width: 200px;
            height: 150px;
            margin: 0 auto;
            background: rgba(255, 80, 80, 0.2);
            border: 3px dashed #ff5252;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #ff5252;
            font-weight: bold;
            transition: all 0.2s ease;
        }

        .trash-bin.drag-over {
            background: rgba(255, 80, 80, 0.4);
            transform: scale(1.1);
        }

        .delete-trash-btn {
            margin: 0 auto;
            padding: 1rem 2.5rem;
            background: linear-gradient(135deg, #ff5252, #c62828);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .delete-trash-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(255, 82, 82, 0.5);
        }

        .sort-game-area {
            height: calc(100vh - 85px);
            display: flex;
            padding: 2rem;
            gap: 2rem;
        }

        .drop-zone {
            flex: 1;
            border: 3px dashed rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.05);
        }

        .drop-zone.drag-over {
            border-color: #00ff88;
            background: rgba(0, 255, 136, 0.1);
            transform: scale(1.02);
        }

        .drop-zone-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: white;
        }

        .drop-zone.left .drop-zone-title {
            color: #4fc3f7;
        }

        .drop-zone.right .drop-zone-title {
            color: #ff5252;
        }

        .sort-items-container {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            z-index: 50;
        }

        .sort-item {
            width: 120px;
            height: 100px;
            border-radius: 8px;
            cursor: grab;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: white;
            text-align: center;
            padding: 0.5rem;
            user-select: none;
            transition: all 0.2s ease;
            z-index: 100;
        }

        .sort-item {
            background: linear-gradient(135deg, #5a5a6a, #7a7a8a);
        }

        .sort-item.dragging {
            opacity: 0.7;
            transform: scale(1.1);
            cursor: grabbing;
        }

        .confirm-btn {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            padding: 1rem 3rem;
            font-size: 1.2rem;
            font-weight: 700;
            background: #00c853;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            z-index: 100;
            transition: all 0.3s ease;
        }

        .confirm-btn:hover {
            transform: translateX(-50%) scale(1.08);
            box-shadow: 0 10px 30px rgba(0, 200, 83, 0.4);
        }

        @media (max-width: 768px) {
            .game-title {
                font-size: 3rem;
            }

            .subtitle {
                font-size: 1rem;
                margin-bottom: 3rem;
            }

            .menu-btn {
                padding: 1rem 3rem;
                font-size: 1.1rem;
            }
        }

        @media (max-width: 480px) {
            .game-title {
                font-size: 2.2rem;
                letter-spacing: 1px;
            }

            .menu-container {
                padding: 1rem;
            }

            .menu-btn {
                padding: 0.9rem 2.5rem;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Main Menu Screen -->
    <div id="mainMenu" class="menu-container screen active">
        <h1 class="game-title">Dumb Ways to Get Hacked</h1>
        <p class="subtitle">Main Menu</p>

        <div class="menu-buttons">
            <button id="startGameBtn" class="menu-btn">START</button>
            <button class="menu-btn">OPTIONS</button>
            <button class="menu-btn">CREDITS</button>
            <button class="menu-btn">EXIT</button>
        </div>
    </div>

    <!-- Virus Popping Game Screen -->
    <div id="virusGameScreen" class="game-screen screen">
        <div class="game-header">
            <div class="game-info">
                <span>Viruses Left: <span id="virusCount">0</span></span>
                <span style="margin-left: 2rem;">Time: <span id="timerDisplay">30</span>s</span>
            </div>
            <button id="backToMenuBtn" class="back-btn">BACK TO MENU</button>
        </div>
        <div id="gameArea" class="game-area"></div>
    </div>

    <!-- Email Sorting Game Screen -->
    <div id="sortGameScreen" class="sort-game-screen screen">
        <div class="game-header">
            <div class="game-info">
                <span>Sort: Emails LEFT | Malware RIGHT</span>
            </div>
            <button id="sortBackBtn" class="back-btn">BACK TO MENU</button>
        </div>
        <div class="sort-game-area">
            <div id="leftZone" class="drop-zone left" data-type="email">
                <div class="drop-zone-title">✉️ EMAIL</div>
                <div class="zone-items"></div>
            </div>
            
            <div class="sort-items-container" id="sortItemsContainer"></div>

            <div id="rightZone" class="drop-zone right" data-type="malware">
                <div class="drop-zone-title">☠️ MALWARE</div>
                <div class="zone-items"></div>
            </div>
        </div>
        <button id="confirmSortBtn" class="confirm-btn">CONFIRM</button>
    </div>

    <!-- Popup Ad Closing Game Screen -->
    <div id="popupGameScreen" class="popup-game-screen screen">
        <div class="game-header">
            <div class="game-info">
                <span>Pop-ups Left: <span id="popupCount">0</span></span>
                <span style="margin-left: 2rem;">Time: <span id="popupTimer">30</span>s</span>
            </div>
            <button id="popupBackBtn" class="back-btn">BACK TO MENU</button>
        </div>
        <div id="popupGameArea" class="game-area"></div>
    </div>

    <!-- Email Spam Detection Game Screen -->
    <div id="emailGameScreen" class="email-game-screen screen">
        <div class="game-header">
            <div class="game-info">
                <span>Email: <span id="emailProgress">0</span>/6</span>
            </div>
            <button id="emailBackBtn" class="back-btn">BACK TO MENU</button>
        </div>
        <div id="emailContainer" class="email-container"></div>
    </div>

    <!-- Trash File Sorting Game Screen -->
    <div id="trashGameScreen" class="trash-game-screen screen">
        <div class="game-header">
            <div class="game-info">
                <span>Drag UNKNOWN files to trash only</span>
            </div>
            <button id="trashBackBtn" class="back-btn">BACK TO MENU</button>
        </div>
        <div class="trash-game-area">
            <div id="fileContainer" class="file-container"></div>
            <div id="trashBin" class="trash-bin">
                🗑️ TRASH
            </div>
            <button id="deleteTrashBtn" class="delete-trash-btn">✅ DELETE SELECTED FILES</button>
        </div>
    </div>

    <!-- You Lose Screen -->
    <div id="loseScreen" class="screen">
        <div style="text-align: center; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 100;">
            <h1 style="font-size: 5rem; font-weight: 900; color: #ff5252; text-shadow: 0 0 30px rgba(255, 82, 82, 0.6); margin-bottom: 2rem;">YOU LOSE</h1>
            <p style="font-size: 1.3rem; color: rgba(255, 255, 255, 0.7); margin-bottom: 3rem;">Time ran out or failed challenge!</p>
            <div style="display: flex; gap: 1.5rem; justify-content: center;">
                <button id="loseRetryBtn" class="menu-btn" style="background: rgba(0, 200, 83, 0.3); border-color: rgba(0, 200, 83, 0.6);">TRY AGAIN</button>
                <button id="loseMenuBtn" class="menu-btn" style="background: rgba(255, 255, 255, 0.1);">MAIN MENU</button>
            </div>
        </div>
    </div>

    <div class="copyright">
        © 2026 DWTGH All rights reserved.
    </div>

    <script>
        // Global elements
        const mainMenu = document.getElementById('mainMenu');
        const virusGameScreen = document.getElementById('virusGameScreen');
        const sortGameScreen = document.getElementById('sortGameScreen');
        const loseScreen = document.getElementById('loseScreen');
        const gameArea = document.getElementById('gameArea');
        const startGameBtn = document.getElementById('startGameBtn');
        const backToMenuBtn = document.getElementById('backToMenuBtn');
        const virusCountEl = document.getElementById('virusCount');
        const timerDisplay = document.getElementById('timerDisplay');
        
        const leftZone = document.getElementById('leftZone');
        const rightZone = document.getElementById('rightZone');
        const sortItemsContainer = document.getElementById('sortItemsContainer');
        const confirmSortBtn = document.getElementById('confirmSortBtn');
        const sortBackBtn = document.getElementById('sortBackBtn');
        const loseRetryBtn = document.getElementById('loseRetryBtn');
        const loseMenuBtn = document.getElementById('loseMenuBtn');
        const popupGameScreen = document.getElementById('popupGameScreen');
        const popupGameArea = document.getElementById('popupGameArea');
        const popupCount = document.getElementById('popupCount');
        const popupTimer = document.getElementById('popupTimer');
        const popupBackBtn = document.getElementById('popupBackBtn');
        let lastActiveGame = null;

        // Game sequence randomizer
        let currentGameOrder = [];
        let currentGameIndex = 0;
        
        // Fisher-Yates shuffle algorithm
        function shuffleArray(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
            return array;
        }
        
        function initializeRandomGameSequence() {
            currentGameOrder = shuffleArray(['virus', 'sort', 'popup', 'email', 'trash']);
            currentGameIndex = 0;
            console.log('Random game sequence generated:', currentGameOrder);
        }
        
        function startNextGameInSequence() {
            currentGameIndex++;
            if (currentGameIndex < currentGameOrder.length) {
                const nextGame = currentGameOrder[currentGameIndex];
                setTimeout(() => {
                    switch(nextGame) {
                        case 'virus': showVirusGame(); break;
                        case 'sort': showSortGame(); break;
                        case 'popup': showPopupGame(); break;
                        case 'email': showEmailGame(); break;
                        case 'trash': showTrashGame(); break;
                    }
                }, 500);
            } else {
                setTimeout(showMainMenu, 1000);
            }
        }

        // Game state
        const totalViruses = 15;
        let activeViruses = 0;
        let gameActive = false;
        let gameTimer = null;
        let timeRemaining = 30;

        // Screen navigation
        function showMainMenu() {
            virusGameScreen.classList.remove('active');
            sortGameScreen.classList.remove('active');
            popupGameScreen.classList.remove('active');
            emailGameScreen.classList.remove('active');
            trashGameScreen.classList.remove('active');
            loseScreen.classList.remove('active');
            mainMenu.classList.add('active');
            gameActive = false;
            clearGameArea();
            clearInterval(gameTimer);
            lastActiveGame = null;
        }

        function showVirusGame() {
            mainMenu.classList.remove('active');
            virusGameScreen.classList.add('active');
            startVirusGame();
        }

        function showSortGame() {
            virusGameScreen.classList.remove('active');
            sortGameScreen.classList.add('active');
            startSortGame();
        }

        function showPopupGame() {
            sortGameScreen.classList.remove('active');
            popupGameScreen.classList.add('active');
            startPopupGame();
        }

        // --------------------------
        // VIRUS POPPING GAME
        // --------------------------
        function startVirusGame() {
            clearGameArea();
            gameActive = true;
            activeViruses = 0;
            timeRemaining = 30;
            virusCountEl.textContent = totalViruses;
            timerDisplay.textContent = timeRemaining;
            
            gameTimer = setInterval(() => {
                timeRemaining--;
                timerDisplay.textContent = timeRemaining;
                
                if (timeRemaining <= 0) {
                    clearInterval(gameTimer);
                    lastActiveGame = 'virus';
                    showLoseScreen();
                }
            }, 1000);
            
            // Spawn all viruses INSTANTLY at once
            for (let i = 0; i < totalViruses; i++) {
                spawnVirus();
            }
            
            // Add antivirus icon
            spawnAntivirus();
        }

        function clearGameArea() {
            gameArea.innerHTML = '';
        }

        function spawnVirus() {
            if (!gameActive) return;
            
            const virus = document.createElement('div');
            virus.classList.add('virus');
            
            const maxX = gameArea.clientWidth - 80;
            const maxY = gameArea.clientHeight - 80;
            
            virus.style.left = Math.random() * maxX + 'px';
            virus.style.top = Math.random() * maxY + 'px';
            
            gameArea.appendChild(virus);
            activeViruses++;
        }
        
        function spawnAntivirus() {
            const antivirus = document.createElement('div');
            antivirus.classList.add('antivirus');
            antivirus.textContent = '🛡️';
            
            antivirus.addEventListener('click', () => {
                if (antivirus.classList.contains('activated')) return;
                
                antivirus.classList.add('activated');
                
                // Destroy ALL viruses at once
                const allViruses = document.querySelectorAll('.virus');
                allViruses.forEach((virus, index) => {
                    setTimeout(() => {
                        virus.classList.add('popped');
                        setTimeout(() => virus.remove(), 400);
                        activeViruses--;
                        virusCountEl.textContent = activeViruses;
                    }, index * 50);
                });
                
                // Wait for all viruses to be destroyed then proceed to next level
                setTimeout(() => {
                    clearInterval(gameTimer);
                    startNextGameInSequence();
                }, (allViruses.length * 50) + 500);
            });
            
            gameArea.appendChild(antivirus);
        }

        // --------------------------
        // EMAIL / MALWARE SORT GAME
        // --------------------------
        let sortItems = [];
        let draggedItem = null;

        function startSortGame() {
            gameActive = true;
            sortItems = [];
            leftZone.querySelector('.zone-items').innerHTML = '';
            rightZone.querySelector('.zone-items').innerHTML = '';
            sortItemsContainer.innerHTML = '';

            const items = [
                { type: 'email', label: 'Invoice.pdf' },
                { type: 'email', label: 'Meeting.docx' },
                { type: 'malware', label: 'Setup.exe' },
                { type: 'email', label: 'Report.pdf' },
                { type: 'malware', label: 'FreeGift.zip' },
                { type: 'malware', label: 'Update.bat' }
            ];

            items.sort(() => Math.random() - 0.5);

            items.forEach(item => {
                const el = document.createElement('div');
                el.classList.add('sort-item', item.type);
                el.dataset.type = item.type;
                el.textContent = item.label;
                el.draggable = true;

                el.addEventListener('dragstart', handleDragStart);
                el.addEventListener('dragend', handleDragEnd);

                sortItems.push({ el, correctZone: item.type, placed: false });
                sortItemsContainer.appendChild(el);
            });

            leftZone.addEventListener('dragover', handleDragOver);
            leftZone.addEventListener('drop', handleDrop);
            leftZone.addEventListener('dragleave', handleDragLeave);

            rightZone.addEventListener('dragover', handleDragOver);
            rightZone.addEventListener('drop', handleDrop);
            rightZone.addEventListener('dragleave', handleDragLeave);
        }

        function handleDragStart(e) {
            draggedItem = e.target;
            draggedItem.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
        }

        function handleDragEnd(e) {
            draggedItem.classList.remove('dragging');
            draggedItem = null;
            leftZone.classList.remove('drag-over');
            rightZone.classList.remove('drag-over');
        }

        function handleDragOver(e) {
            e.preventDefault();
            e.currentTarget.classList.add('drag-over');
        }

        function handleDragLeave(e) {
            e.currentTarget.classList.remove('drag-over');
        }

        function handleDrop(e) {
            e.preventDefault();
            e.currentTarget.classList.remove('drag-over');
            
            if (draggedItem) {
                const zoneType = e.currentTarget.dataset.type;
                const itemType = draggedItem.dataset.type;

                draggedItem.style.position = 'static';
                draggedItem.style.left = '';
                draggedItem.style.top = '';
                e.currentTarget.querySelector('.zone-items').appendChild(draggedItem);

                const item = sortItems.find(i => i.el === draggedItem);
                if (item) {
                    item.placedIn = zoneType;
                    item.placed = true;
                }
            }
        }

        function showLoseScreen() {
            virusGameScreen.classList.remove('active');
            sortGameScreen.classList.remove('active');
            popupGameScreen.classList.remove('active');
            emailGameScreen.classList.remove('active');
            trashGameScreen.classList.remove('active');
            sortGameScreen.classList.remove('active');
            popupGameScreen.classList.remove('active');
            emailGameScreen.classList.remove('active');
            loseScreen.classList.add('active');
            gameActive = false;
            clearInterval(gameTimer);
        }

        function checkSortAnswers() {
            let allCorrect = true;

            for (const item of sortItems) {
                if (!item.placed || item.placedIn !== item.correctZone) {
                    allCorrect = false;
                    break;
                }
            }

            if (!allCorrect) {
                lastActiveGame = 'sort';
                showLoseScreen();
            } else {
                // Correct answers - proceed to popup game
                sortGameScreen.classList.remove('active');
                startNextGameInSequence();
            }
        }

        function retryLastGame() {
            loseScreen.classList.remove('active');
            virusGameScreen.classList.remove('active');
            sortGameScreen.classList.remove('active');
            popupGameScreen.classList.remove('active');
            emailGameScreen.classList.remove('active');
            
            if (lastActiveGame === 'virus') {
                showVirusGame();
            } else if (lastActiveGame === 'sort') {
                showSortGame();
            } else if (lastActiveGame === 'popup') {
                showPopupGame();
            } else if (lastActiveGame === 'email') {
                showEmailGame();
            } else {
                showMainMenu();
            }
        }

        // Event Listeners
        startGameBtn.addEventListener('click', () => {
            initializeRandomGameSequence();
            const firstGame = currentGameOrder[0];
            mainMenu.classList.remove('active');
            switch(firstGame) {
                case 'virus': showVirusGame(); break;
                case 'sort': showSortGame(); break;
                case 'popup': showPopupGame(); break;
                case 'email': showEmailGame(); break;
                case 'trash': showTrashGame(); break;
            }
        });
        backToMenuBtn.addEventListener('click', showMainMenu);
        sortBackBtn.addEventListener('click', showMainMenu);
        confirmSortBtn.addEventListener('click', checkSortAnswers);
        loseRetryBtn.addEventListener('click', retryLastGame);
        loseMenuBtn.addEventListener('click', showMainMenu);
        popupBackBtn.addEventListener('click', showMainMenu);

        // --------------------------
        // POPUP AD CLOSING GAME
        // --------------------------
        let popupActiveCount = 0;
        const totalPopups = 10;

        function startPopupGame() {
            popupGameArea.innerHTML = '';
            gameActive = true;
            popupActiveCount = 0;
            timeRemaining = 30;
            popupCount.textContent = totalPopups;
            popupTimer.textContent = timeRemaining;

            gameTimer = setInterval(() => {
                timeRemaining--;
                popupTimer.textContent = timeRemaining;

                if (timeRemaining <= 0) {
                    clearInterval(gameTimer);
                    lastActiveGame = 'popup';
                    showLoseScreen();
                }
            }, 1000);

            for (let i = 0; i < totalPopups; i++) {
                setTimeout(() => {
                    if (gameActive) spawnPopup();
                }, 400 + i * 600);
            }
        }

        function spawnPopup() {
            if (!gameActive) return;

            const popup = document.createElement('div');
            popup.classList.add('pop-up-ad');

            const maxX = popupGameArea.clientWidth - 300;
            const maxY = popupGameArea.clientHeight - 150;

            popup.style.left = Math.random() * maxX + 'px';
            popup.style.top = Math.random() * maxY + 'px';

            const messages = [
                "You Won $1000!",
                "Update Required",
                "Download Now",
                "Congratulations!",
                "Security Alert"
            ];

            popup.innerHTML = `
                <div class="popup-header">
                    <span>Alert</span>
                    <button class="popup-close-btn">✕</button>
                </div>
                <div class="popup-content">
                    ${messages[Math.floor(Math.random() * messages.length)]}
                </div>
            `;

            popup.querySelector('.popup-close-btn').addEventListener('click', (e) => {
                e.stopPropagation();
                popup.style.transform = 'scale(0)';
                popup.style.opacity = '0';
                setTimeout(() => popup.remove(), 250);
                popupActiveCount--;
                popupCount.textContent = popupActiveCount;

                if (popupActiveCount <= 0) {
                    clearInterval(gameTimer);
                    popupGameScreen.classList.remove('active');
                    startNextGameInSequence();
                }
            });

            popupGameArea.appendChild(popup);
            popupActiveCount++;
        }

        // --------------------------
        // EMAIL SPAM DETECTION GAME
        // --------------------------
        let emailList = [];
        let currentEmailIndex = 0;
        const emailContainer = document.getElementById('emailContainer');
        const emailGameScreen = document.getElementById('emailGameScreen');
        const emailProgress = document.getElementById('emailProgress');
        const emailBackBtn = document.getElementById('emailBackBtn');
        
        function showEmailGame() {
            popupGameScreen.classList.remove('active');
            emailGameScreen.classList.add('active');
            startEmailGame();
        }
        
        function startEmailGame() {
            gameActive = true;
            currentEmailIndex = 0;
            emailList = [
                { address: 'support@paypal.com', isSpam: false },
                { address: 'admin@facebook-security-alert.ru', isSpam: true },
                { address: 'notifications@github.com', isSpam: false },
                { address: 'free-iphone13-winner@lottery-win.biz', isSpam: true },
                { address: 'billing@amazon.com', isSpam: false },
                { address: 'your-bank-verify@secure-login-xyz.co', isSpam: true }
            ];
            
            // Shuffle emails
            emailList.sort(() => Math.random() - 0.5);
            emailProgress.textContent = `${currentEmailIndex + 1}`;
            renderCurrentEmail();
        }
        
        function renderCurrentEmail() {
            if (currentEmailIndex >= emailList.length) {
                // All emails correctly classified - game complete
                emailGameScreen.classList.remove('active');
                startNextGameInSequence();
                return;
            }
            
            const email = emailList[currentEmailIndex];
            emailContainer.innerHTML = `
                <div class="email-card">
                    <div class="email-from-label">From Address</div>
                    <div class="email-address">${email.address}</div>
                    <div class="email-actions">
                        <button class="email-btn legitimate" onclick="classifyEmail(false)">✅</button>
                        <button class="email-btn spam" onclick="classifyEmail(true)">❌</button>
                    </div>
                </div>
                <div class="email-progress">Email ${currentEmailIndex + 1} / ${emailList.length}</div>
            `;
        }
        
        function classifyEmail(userMarkedSpam) {
            if (!gameActive) return;
            
            const currentEmail = emailList[currentEmailIndex];
            
            if (currentEmail.isSpam !== userMarkedSpam) {
                // Wrong answer - immediate game over
                lastActiveGame = 'email';
                showLoseScreen();
                return;
            }
            
            // Correct answer - proceed to next email
            currentEmailIndex++;
            emailProgress.textContent = `${currentEmailIndex + 1}`;
            renderCurrentEmail();
        }

        // --------------------------
        // TRASH FILE SORTING GAME
        // --------------------------
        const trashGameScreen = document.getElementById('trashGameScreen');
        const trashBin = document.getElementById('trashBin');
        const fileContainer = document.getElementById('fileContainer');
        const deleteTrashBtn = document.getElementById('deleteTrashBtn');
        const trashBackBtn = document.getElementById('trashBackBtn');
        
        let trashFiles = [];
        let filesInTrash = [];
        
        function showTrashGame() {
            mainMenu.classList.remove('active');
            virusGameScreen.classList.remove('active');
            sortGameScreen.classList.remove('active');
            popupGameScreen.classList.remove('active');
            emailGameScreen.classList.remove('active');
            trashGameScreen.classList.add('active');
            startTrashGame();
        }
        
        function startTrashGame() {
            gameActive = true;
            fileContainer.innerHTML = '';
            filesInTrash = [];
            
            trashFiles = [
                { name: 'report_2026.pdf', important: true },
                { name: 'win_free_money.exe', important: false },
                { name: 'family_photos.zip', important: true },
                { name: 'unknown_setup.msi', important: false },
                { name: 'tax_documents.docx', important: true },
                { name: 'virus_scan_results.txt', important: false },
                { name: 'work_presentation.pptx', important: true },
                { name: 'spam_attachment.bin', important: false },
            ];
            
            // Shuffle files
            trashFiles.sort(() => Math.random() - 0.5);
            
            trashFiles.forEach((file, index) => {
                const fileEl = document.createElement('div');
                fileEl.classList.add('trash-file');
                fileEl.dataset.index = index;
                fileEl.draggable = true;
                fileEl.innerHTML = `<div class="file-icon">📄</div><div class="file-name">${file.name}</div>`;
                
                fileEl.addEventListener('dragstart', handleFileDragStart);
                fileEl.addEventListener('dragend', handleFileDragEnd);
                
                fileContainer.appendChild(fileEl);
            });
            
            trashBin.addEventListener('dragover', handleBinDragOver);
            trashBin.addEventListener('drop', handleBinDrop);
            deleteTrashBtn.addEventListener('click', checkTrashCompletion);
        }
        
        function handleFileDragStart(e) {
            e.target.classList.add('dragging');
            e.dataTransfer.setData('text/plain', e.target.dataset.index);
        }
        
        function handleFileDragEnd(e) {
            e.target.classList.remove('dragging');
        }
        
        function handleBinDragOver(e) {
            e.preventDefault();
            trashBin.classList.add('drag-over');
        }
        
        function handleBinDrop(e) {
            e.preventDefault();
            trashBin.classList.remove('drag-over');
            const fileIndex = e.dataTransfer.getData('text/plain');
            const fileEl = document.querySelector(`[data-index="${fileIndex}"]`);
            
            if (fileEl) {
                fileEl.remove();
                filesInTrash.push(trashFiles[fileIndex]);
            }
        }
        
        function checkTrashCompletion() {
            if (!gameActive) return;
            
            const remainingFiles = document.querySelectorAll('.trash-file');
            let hasImportantFileInTrash = filesInTrash.some(f => f.important);
            let hasUnknownFileLeft = Array.from(remainingFiles).some(el => !trashFiles[el.dataset.index].important);
            
            if (hasImportantFileInTrash || hasUnknownFileLeft) {
                lastActiveGame = 'trash';
                showLoseScreen();
            } else {
                trashGameScreen.classList.remove('active');
                startNextGameInSequence();
            }
        }

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            const menuButtons = Array.from(document.querySelectorAll('#mainMenu .menu-btn'));
            const focusedIndex = menuButtons.findIndex(btn => btn === document.activeElement);

            if (mainMenu.classList.contains('active')) {
                if (e.key === 'ArrowDown' && focusedIndex < menuButtons.length - 1) {
                    menuButtons[focusedIndex + 1].focus();
                    e.preventDefault();
                } else if (e.key === 'ArrowUp' && focusedIndex > 0) {
                    menuButtons[focusedIndex - 1].focus();
                    e.preventDefault();
                } else if (e.key === 'Enter' && document.activeElement === startGameBtn) {
                    showVirusGame();
                }
            }
            
            if (e.key === 'Escape') {
                showMainMenu();
            }
        });
    </script>
</body>
</html>
