<!DOCTYPE html>
<html lang="es">
<head>
    <title>Juegos - MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        },
                        accent: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }

        .nav-link {
            position: relative;
            font-weight: 500;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #2563eb;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }
        
        .product-card {
            transition: all 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .badge {
            top: 10px;
            right: 10px;
        }
        
        .payment-method {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .payment-method:hover {
            transform: translateY(-5px);
            border-color: #3b82f6;
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.1);
        }
        
        .payment-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding-top: 80px; /* Espacio para la navegación fija */
        }

        /* Estilos de navegación removidos - usando Tailwind CSS */
        
        header {
            text-align: center;
            margin-bottom: 40px;
            padding: 50px 20px;
            background: rgb(37 99 235 / var(--tw-bg-opacity, 1));
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        h1 {
            font-size: 5px;
            margin-bottom: 10px;
            color: white;
            font-weight: bold;
        }
        
        .subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            color: white;
        }
        
        .games-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .game-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .game-card:hover {
            transform: translateY(-8px) scale(1.02);
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(96, 165, 250, 0.5);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        
        .game-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .game-title {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }
        
        .game-desc {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-bottom: 15px;
        }
        
        .game-area {
            display: none;
            background: rgba(0, 0, 0, 0.5);
            padding: 20px;
            border-radius: 15px;
            margin-top: 20px;
            text-align: center;
        }
        
        .active {
            display: block;
        }
        
        .reset-btn {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .reset-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
        }
        
        /* Estilos específicos para cada juego */
        .game-canvas {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            margin: 0 auto;
            display: block;
        }
        
        .game-controls {
            margin: 15px 0;
        }
        
        .game-controls button {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 8px 15px;
            margin: 0 5px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .game-controls button:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .game-stats {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 15px 0;
            font-size: 1.2rem;
        }
        
        .game-input {
            padding: 8px 12px;
            border-radius: 5px;
            border: none;
            margin: 0 5px;
            font-size: 1rem;
        }
        
        .game-message {
            margin: 15px 0;
            font-size: 1.2rem;
            min-height: 30px;
        }
        
        .cards-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }
        
        .card {
            width: 80px;
            height: 120px;
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #333;
            cursor: pointer;
            transition: transform 0.3s;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
        }
        
        .card:hover {
            transform: scale(1.05);
        }
        
        .card.flipped {
            background: #3498db;
            color: white;
        }
        
        .puzzle-container {
            display: grid;
            grid-template-columns: repeat(3, 100px);
            grid-gap: 5px;
            margin: 20px auto;
            justify-content: center;
        }
        
        .puzzle-piece {
            width: 100px;
            height: 100px;
            background: #3498db;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .puzzle-piece.empty {
            background: transparent;
            cursor: default;
        }
        
        .snake-container {
            position: relative;
            margin: 0 auto;
        }
        
        .snake-grid {
            display: grid;
            grid-template-columns: repeat(20, 20px);
            grid-template-rows: repeat(20, 20px);
            gap: 1px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .snake-cell {
            width: 20px;
            height: 20px;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .snake-cell.snake {
            background: #2ecc71;
            border-radius: 3px;
        }
        
        .snake-cell.food {
            background: #e74c3c;
            border-radius: 50%;
        }
        
        @media (max-width: 768px) {
            .games-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
            
            h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <!-- Navbar -->
    <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="<?= base_url() ?>" class="flex items-center space-x-3">
                        <span class="ml-64 text-xl font-bold text-primary-800 dark:text-white">
                            Menu<span class="text-accent-600">Hub</span> - Juegos
                        </span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-10">
                    <a href="<?= base_url('quemas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">
                        Inicio
                    </a>
                    <a href="<?= base_url('productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('locales') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Locales</a>
                    <a href="<?= base_url('resenas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                    <a href="<?= base_url('logout') ?>" class="block w-full text-center px-6 py-3 bg-accent-600 text-white rounded-full 
                         hover:bg-accent-700 transform hover:scale-105 transition duration-300 ease-in-out" id="btn-logout">
                        Cerrar sesión
                    </a>
                    <a href="<?= base_url('profile') ?>" class="px-6 py-3 rounded-full border-2 border-accent-600 text-accent-600 hover:bg-accent-50 transition-all duration-300 transform hover:scale-105 hover:shadow-xl relative">
                        Perfil
                        <span id="profile-notification-badge" class="absolute -top-1 -right-1 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                    </a>
                    <a href="<?= base_url('juego-volver') ?>" class="px-6 py-3 rounded-full bg-accent-600 text-white hover:bg-accent-700 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                        Volver
                    </a>
                </div>
                <div class="ml-16 mt-6 relative">

                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-primary-600 hover:text-primary-800 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-gray-800 border-t border-gray-200">
            <div class="px-4 py-2 space-y-3">
                <a href="<?= base_url() ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                <a href="<?= base_url('locales') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Locales</a>
                <a href="<?= base_url('productos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('resenas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
            </div>
        </div>
    </nav>
    
    <div class="h-20"></div>

    <div class="container">
        <header>
            <h1 class=" text-2xl font-bold"> 20 Juegos - MenuHub</h1>
            <p class="subtitle text-white">Diviértete con nuestros juegos exclusivos mientras decides qué comprar</p>
        </header>
        
        <div class="games-grid" id="gamesGrid">
            <!-- Los juegos se cargarán aquí mediante JavaScript -->
        </div>
        
        <div class="game-area" id="gameArea">
            <!-- Aquí se cargará el juego seleccionado -->
        </div>
        
    </div>
    <div class="h-20"></div>

    <script>
        // Datos de los juegos
        const games = [
            {
                id: 1,
                title: "Adivina el Número",
                desc: "Intenta adivinar el número secreto entre 1 y 100",
                icon: "🔢",
                init: initGuessNumber
            },
            {
                id: 2,
                title: "Piedra, Papel o Tijera",
                desc: "El clásico juego de manos",
                icon: "✂️",
                init: initRockPaperScissors
            },
            {
                id: 3,
                title: "Memoria",
                desc: "Encuentra las parejas de cartas iguales",
                icon: "🧠",
                init: initMemory
            },
            {
                id: 4,
                title: "Tres en Raya",
                desc: "Juega contra la máquina",
                icon: "⭕",
                init: initTicTacToe
            },
            {
                id: 5,
                title: "Snake",
                desc: "Controla la serpiente y come la comida",
                icon: "🐍",
                init: initSnake
            },
            {
                id: 6,
                title: "Quiz de Preguntas",
                desc: "Responde preguntas de cultura general",
                icon: "❓",
                init: initQuiz
            },
            {
                id: 7,
                title: "Ahorcado",
                desc: "Adivina la palabra antes de que se complete el ahorcado",
                icon: "🪢",
                init: initHangman
            },
            {
                id: 8,
                title: "Rompecabezas Deslizante",
                desc: "Ordena los números del 1 al 8",
                icon: "🧩",
                init: initSliderPuzzle
            },
            {
                id: 9,
                title: "Simon Dice",
                desc: "Repite la secuencia de colores",
                icon: "🎮",
                init: initSimon
            },
            {
                id: 10,
                title: "Buscaminas",
                desc: "Encuentra todas las minas sin explotar",
                icon: "💣",
                init: initMinesweeper
            },
            {
                id: 11,
                title: "Tetris",
                desc: "Encaja las piezas que caen",
                icon: "🧊",
                init: initTetris
            },
            {
                id: 12,
                title: "Juego de Dados",
                desc: "Tira los dados y consigue la puntuación más alta",
                icon: "🎲",
                init: initDiceGame
            },
            {
                id: 13,
                title: "Laberinto",
                desc: "Encuentra la salida del laberinto",
                icon: "🧱",
                init: initMaze
            },
            {
                id: 14,
                title: "Juego de Colores",
                desc: "Selecciona el color correcto",
                icon: "🎨",
                init: initColorGame
            },
            {
                id: 15,
                title: "Juego de Palabras",
                desc: "Forma palabras con las letras disponibles",
                icon: "🔤",
                init: initWordGame
            },
            {
                id: 16,
                title: "Juego de Reacción",
                desc: "Haz clic tan rápido como puedas",
                icon: "⚡",
                init: initReactionGame
            },
            {
                id: 17,
                title: "Juego de Matemáticas",
                desc: "Resuelve problemas matemáticos rápidamente",
                icon: "➕",
                init: initMathGame
            },
            {
                id: 18,
                title: "Juego de Nave Espacial",
                desc: "Destruye los asteroides",
                icon: "🚀",
                init: initSpaceGame
            },
            {
                id: 19,
                title: "Juego de Carreras",
                desc: "Esquiva los obstáculos en la carretera",
                icon: "🏎️",
                init: initRacingGame
            },
            {
                id: 20,
                title: "Juego de Pesca",
                desc: "Atrapa tantos peces como puedas",
                icon: "🎣",
                init: initFishingGame
            }
        ];

        // Inicializar la lista de juegos
        function initGamesList() {
            const gamesGrid = document.getElementById('gamesGrid');
            
            games.forEach(game => {
                const gameCard = document.createElement('div');
                gameCard.className = 'game-card';
                gameCard.innerHTML = `
                    <div class="game-icon">${game.icon}</div>
                    <div class="game-title">${game.title}</div>
                    <div class="game-desc">${game.desc}</div>
                `;
                
                gameCard.addEventListener('click', () => {
                    showGame(game);
                });
                
                gamesGrid.appendChild(gameCard);
            });
        }

        // Mostrar un juego específico
        function showGame(game) {
            const gameArea = document.getElementById('gameArea');
            gameArea.innerHTML = `
                <h2>${game.title}</h2>
                <p>${game.desc}</p>
            `;
            
            game.init(gameArea);
            
            gameArea.classList.add('active');
            
            // Desplazar hacia el área del juego
            gameArea.scrollIntoView({ behavior: 'smooth' });
        }

        // Juego 1: Adivina el Número
        function initGuessNumber(container) {
            const randomNumber = Math.floor(Math.random() * 100) + 1;
            let attempts = 0;
            
            const gameHTML = `
                <div class="game-message" id="message">Adivina un número entre 1 y 100</div>
                <input type="number" id="guessInput" class="game-input" min="1" max="100">
                <button id="guessButton">Adivinar</button>
                <div class="game-stats">
                    <div>Intentos: <span id="attempts">0</span></div>
                </div>
            `;
            
            container.innerHTML += gameHTML;
            
            const message = document.getElementById('message');
            const guessInput = document.getElementById('guessInput');
            const guessButton = document.getElementById('guessButton');
            const attemptsDisplay = document.getElementById('attempts');
            
            guessButton.addEventListener('click', checkGuess);
            guessInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') checkGuess();
            });
            
            function checkGuess() {
                const userGuess = parseInt(guessInput.value);
                
                if (isNaN(userGuess) || userGuess < 1 || userGuess > 100) {
                    message.textContent = 'Por favor, ingresa un número válido entre 1 y 100';
                    return;
                }
                
                attempts++;
                attemptsDisplay.textContent = attempts;
                
                if (userGuess === randomNumber) {
                    message.textContent = `¡Felicidades! Adivinaste el número en ${attempts} intentos`;
                    guessInput.disabled = true;
                    guessButton.disabled = true;
                } else if (userGuess < randomNumber) {
                    message.textContent = 'El número es mayor';
                } else {
                    message.textContent = 'El número es menor';
                }
                
                guessInput.value = '';
                guessInput.focus();
            }
        }

        // Juego 2: Piedra, Papel o Tijera
        function initRockPaperScissors(container) {
            const choices = ['piedra', 'papel', 'tijera'];
            let userScore = 0;
            let computerScore = 0;
            
            const gameHTML = `
                <div class="game-controls">
                    <button id="rock">✊ Piedra</button>
                    <button id="paper">✋ Papel</button>
                    <button id="scissors">✌️ Tijera</button>
                </div>
                <div class="game-message" id="message">Elige una opción para comenzar</div>
                <div class="game-stats">
                    <div>Jugador: <span id="userScore">0</span></div>
                    <div>Computadora: <span id="computerScore">0</span></div>
                </div>
            `;
            
            container.innerHTML += gameHTML;
            
            const message = document.getElementById('message');
            const userScoreDisplay = document.getElementById('userScore');
            const computerScoreDisplay = document.getElementById('computerScore');
            
            document.getElementById('rock').addEventListener('click', () => playGame('piedra'));
            document.getElementById('paper').addEventListener('click', () => playGame('papel'));
            document.getElementById('scissors').addEventListener('click', () => playGame('tijera'));
            
            function playGame(userChoice) {
                const computerChoice = choices[Math.floor(Math.random() * 3)];
                
                let result;
                
                if (userChoice === computerChoice) {
                    result = 'Empate';
                } else if (
                    (userChoice === 'piedra' && computerChoice === 'tijera') ||
                    (userChoice === 'papel' && computerChoice === 'piedra') ||
                    (userChoice === 'tijera' && computerChoice === 'papel')
                ) {
                    result = '¡Ganaste!';
                    userScore++;
                } else {
                    result = 'Perdiste';
                    computerScore++;
                }
                
                message.textContent = `Elegiste ${userChoice}, la computadora eligió ${computerChoice}. ${result}`;
                userScoreDisplay.textContent = userScore;
                computerScoreDisplay.textContent = computerScore;
            }
        }

        // Juego 3: Memoria
        function initMemory(container) {
            const symbols = ['🍎', '🍌', '🍒', '🍇', '🍊', '🍓', '🍉', '🍑'];
            const cards = [...symbols, ...symbols];
            let flippedCards = [];
            let matchedPairs = 0;
            let moves = 0;
            
            // Mezclar las cartas
            for (let i = cards.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [cards[i], cards[j]] = [cards[j], cards[i]];
            }
            
            const gameHTML = `
                <div class="game-stats">
                    <div>Movimientos: <span id="moves">0</span></div>
                    <div>Pares encontrados: <span id="pairs">0</span>/8</div>
                </div>
                <div class="cards-container" id="cardsContainer"></div>
                <div class="game-message" id="message">Encuentra todas las parejas</div>
            `;
            
            container.innerHTML += gameHTML;
            
            const cardsContainer = document.getElementById('cardsContainer');
            const movesDisplay = document.getElementById('moves');
            const pairsDisplay = document.getElementById('pairs');
            const message = document.getElementById('message');
            
            // Crear las cartas
            cards.forEach((symbol, index) => {
                const card = document.createElement('div');
                card.className = 'card';
                card.dataset.index = index;
                card.dataset.symbol = symbol;
                card.textContent = '?';
                
                card.addEventListener('click', flipCard);
                cardsContainer.appendChild(card);
            });
            
            function flipCard() {
                const card = this;
                
                // No hacer nada si la carta ya está volteada o si ya hay dos cartas volteadas
                if (card.classList.contains('flipped') || flippedCards.length === 2) {
                    return;
                }
                
                card.textContent = card.dataset.symbol;
                card.classList.add('flipped');
                flippedCards.push(card);
                
                if (flippedCards.length === 2) {
                    moves++;
                    movesDisplay.textContent = moves;
                    
                    const [card1, card2] = flippedCards;
                    
                    if (card1.dataset.symbol === card2.dataset.symbol) {
                        // Las cartas coinciden
                        matchedPairs++;
                        pairsDisplay.textContent = matchedPairs;
                        flippedCards = [];
                        
                        if (matchedPairs === 8) {
                            message.textContent = `¡Felicidades! Completaste el juego en ${moves} movimientos`;
                        }
                    } else {
                        // Las cartas no coinciden, voltearlas de nuevo después de un tiempo
                        setTimeout(() => {
                            card1.textContent = '?';
                            card2.textContent = '?';
                            card1.classList.remove('flipped');
                            card2.classList.remove('flipped');
                            flippedCards = [];
                        }, 1000);
                    }
                }
            }
        }

        // Juego 4: Tres en Raya
        function initTicTacToe(container) {
            let currentPlayer = 'X';
            let gameBoard = ['', '', '', '', '', '', '', '', ''];
            let gameActive = true;
            
            const gameHTML = `
                <div class="game-message" id="message">Turno del jugador X</div>
                <div class="tic-tac-toe-board" style="display: grid; grid-template-columns: repeat(3, 100px); grid-gap: 5px; margin: 20px auto; justify-content: center;">
                    ${Array(9).fill().map((_, index) => 
                        `<div class="tic-tac-toe-cell" style="width: 100px; height: 100px; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 2rem; cursor: pointer;" data-index="${index}"></div>`
                    ).join('')}
                </div>
                <button id="resetTicTacToe">Reiniciar Juego</button>
            `;
            
            container.innerHTML += gameHTML;
            
            const message = document.getElementById('message');
            const cells = document.querySelectorAll('.tic-tac-toe-cell');
            const resetButton = document.getElementById('resetTicTacToe');
            
            cells.forEach(cell => {
                cell.addEventListener('click', handleCellClick);
            });
            
            resetButton.addEventListener('click', resetGame);
            
            function handleCellClick(e) {
                const cell = e.target;
                const index = parseInt(cell.dataset.index);
                
                if (gameBoard[index] !== '' || !gameActive) {
                    return;
                }
                
                gameBoard[index] = currentPlayer;
                cell.textContent = currentPlayer;
                
                if (checkWinner()) {
                    message.textContent = `¡El jugador ${currentPlayer} ha ganado!`;
                    gameActive = false;
                    return;
                }
                
                if (gameBoard.every(cell => cell !== '')) {
                    message.textContent = '¡Empate!';
                    gameActive = false;
                    return;
                }
                
                currentPlayer = currentPlayer === 'X' ? 'O' : 'X';
                message.textContent = `Turno del jugador ${currentPlayer}`;
            }
            
            function checkWinner() {
                const winPatterns = [
                    [0, 1, 2], [3, 4, 5], [6, 7, 8], // Filas
                    [0, 3, 6], [1, 4, 7], [2, 5, 8], // Columnas
                    [0, 4, 8], [2, 4, 6] // Diagonales
                ];
                
                return winPatterns.some(pattern => {
                    const [a, b, c] = pattern;
                    return gameBoard[a] !== '' && 
                           gameBoard[a] === gameBoard[b] && 
                           gameBoard[a] === gameBoard[c];
                });
            }
            
            function resetGame() {
                gameBoard = ['', '', '', '', '', '', '', '', ''];
                gameActive = true;
                currentPlayer = 'X';
                message.textContent = 'Turno del jugador X';
                
                cells.forEach(cell => {
                    cell.textContent = '';
                });
            }
        }

        // Juego 5: Snake
        function initSnake(container) {
            const gameHTML = `
                <div class="game-stats">
                    <div>Puntuación: <span id="score">0</span></div>
                    <div>Nivel: <span id="level">1</span></div>
                </div>
                <div class="snake-container">
                    <div class="snake-grid" id="snakeGrid"></div>
                </div>
                <div class="game-controls">
                    <button id="startSnake">Comenzar Juego</button>
                    <button id="resetSnake">Reiniciar</button>
                </div>
                <div class="game-message" id="message">Presiona "Comenzar Juego" para empezar</div>
            `;
            
            container.innerHTML += gameHTML;
            
            const snakeGrid = document.getElementById('snakeGrid');
            const scoreDisplay = document.getElementById('score');
            const levelDisplay = document.getElementById('level');
            const message = document.getElementById('message');
            const startButton = document.getElementById('startSnake');
            const resetButton = document.getElementById('resetSnake');
            
            // Crear la cuadrícula
            for (let i = 0; i < 400; i++) {
                const cell = document.createElement('div');
                cell.className = 'snake-cell';
                cell.id = `cell-${i}`;
                snakeGrid.appendChild(cell);
            }
            
            let snake = [202, 201, 200];
            let direction = 'right';
            let foodIndex;
            let score = 0;
            let level = 1;
            let gameInterval;
            let gameSpeed = 200;
            
            startButton.addEventListener('click', startGame);
            resetButton.addEventListener('click', resetGame);
            
            document.addEventListener('keydown', changeDirection);
            
            function startGame() {
                if (gameInterval) clearInterval(gameInterval);
                
                resetGame();
                placeFood();
                gameInterval = setInterval(moveSnake, gameSpeed);
                message.textContent = '¡Juego en marcha! Usa las flechas para mover la serpiente';
                startButton.disabled = true;
            }
            
            function resetGame() {
                if (gameInterval) clearInterval(gameInterval);
                
                // Limpiar la serpiente anterior
                snake.forEach(index => {
                    const cell = document.getElementById(`cell-${index}`);
                    cell.classList.remove('snake');
                });
                
                // Limpiar la comida
                if (foodIndex !== undefined) {
                    const foodCell = document.getElementById(`cell-${foodIndex}`);
                    foodCell.classList.remove('food');
                }
                
                snake = [202, 201, 200];
                direction = 'right';
                score = 0;
                level = 1;
                gameSpeed = 200;
                
                scoreDisplay.textContent = score;
                levelDisplay.textContent = level;
                
                // Dibujar la nueva serpiente
                snake.forEach(index => {
                    const cell = document.getElementById(`cell-${index}`);
                    cell.classList.add('snake');
                });
                
                startButton.disabled = false;
                message.textContent = 'Presiona "Comenzar Juego" para empezar';
            }
            
            function placeFood() {
                // Limpiar comida anterior
                if (foodIndex !== undefined) {
                    const foodCell = document.getElementById(`cell-${foodIndex}`);
                    foodCell.classList.remove('food');
                }
                
                // Colocar nueva comida en una posición aleatoria que no esté ocupada por la serpiente
                do {
                    foodIndex = Math.floor(Math.random() * 400);
                } while (snake.includes(foodIndex));
                
                const foodCell = document.getElementById(`cell-${foodIndex}`);
                foodCell.classList.add('food');
            }
            
            function moveSnake() {
                // Calcular la nueva cabeza
                let head = snake[0];
                let newHead;
                
                switch(direction) {
                    case 'up': newHead = head - 20; break;
                    case 'down': newHead = head + 20; break;
                    case 'left': newHead = head - 1; break;
                    case 'right': newHead = head + 1; break;
                }
                
                // Verificar colisiones con los bordes
                if (
                    (direction === 'up' && head < 20) ||
                    (direction === 'down' && head >= 380) ||
                    (direction === 'left' && head % 20 === 0) ||
                    (direction === 'right' && head % 20 === 19) ||
                    snake.includes(newHead)
                ) {
                    clearInterval(gameInterval);
                    message.textContent = '¡Game Over! Presiona "Reiniciar" para jugar de nuevo';
                    return;
                }
                
                // Mover la serpiente
                snake.unshift(newHead);
                
                // Verificar si comió la comida
                if (newHead === foodIndex) {
                    score += 10;
                    scoreDisplay.textContent = score;
                    
                    // Aumentar nivel cada 50 puntos
                    if (score % 50 === 0) {
                        level++;
                        levelDisplay.textContent = level;
                        gameSpeed = Math.max(50, gameSpeed - 20);
                        clearInterval(gameInterval);
                        gameInterval = setInterval(moveSnake, gameSpeed);
                    }
                    
                    placeFood();
                } else {
                    // Si no comió, quitar la cola
                    const tail = snake.pop();
                    const tailCell = document.getElementById(`cell-${tail}`);
                    tailCell.classList.remove('snake');
                }
                
                // Dibujar la nueva cabeza
                const headCell = document.getElementById(`cell-${newHead}`);
                headCell.classList.add('snake');
            }
            
            function changeDirection(e) {
                switch(e.key) {
                    case 'ArrowUp':
                        if (direction !== 'down') direction = 'up';
                        break;
                    case 'ArrowDown':
                        if (direction !== 'up') direction = 'down';
                        break;
                    case 'ArrowLeft':
                        if (direction !== 'right') direction = 'left';
                        break;
                    case 'ArrowRight':
                        if (direction !== 'left') direction = 'right';
                        break;
                }
            }
        }

        // Juego 6: Quiz de Preguntas
        function initQuiz(container) {
            const questions = [
                {
                    question: "¿Cuál es la capital de Francia?",
                    options: ["Londres", "Berlín", "París", "Madrid"],
                    answer: 2
                },
                {
                    question: "¿En qué año llegó el hombre a la Luna?",
                    options: ["1965", "1969", "1972", "1975"],
                    answer: 1
                },
                {
                    question: "¿Cuál es el río más largo del mundo?",
                    options: ["Nilo", "Amazonas", "Misisipi", "Yangtsé"],
                    answer: 1
                },
                {
                    question: "¿Quién pintó la Mona Lisa?",
                    options: ["Vincent van Gogh", "Pablo Picasso", "Leonardo da Vinci", "Michelangelo"],
                    answer: 2
                },
                {
                    question: "¿Cuál es el planeta más grande del sistema solar?",
                    options: ["Tierra", "Marte", "Júpiter", "Saturno"],
                    answer: 2
                }
            ];
            
            let currentQuestion = 0;
            let score = 0;
            
            const gameHTML = `
                <div class="game-stats">
                    <div>Puntuación: <span id="quizScore">0</span></div>
                    <div>Pregunta: <span id="questionNumber">1</span>/5</div>
                </div>
                <div class="game-message" id="question"></div>
                <div id="options" style="margin: 20px 0;"></div>
                <button id="nextQuestion" style="display: none;">Siguiente Pregunta</button>
            `;
            
            container.innerHTML += gameHTML;
            
            const questionDisplay = document.getElementById('question');
            const optionsContainer = document.getElementById('options');
            const nextButton = document.getElementById('nextQuestion');
            const quizScoreDisplay = document.getElementById('quizScore');
            const questionNumberDisplay = document.getElementById('questionNumber');
            
            function loadQuestion() {
                const question = questions[currentQuestion];
                questionDisplay.textContent = question.question;
                questionNumberDisplay.textContent = currentQuestion + 1;
                
                optionsContainer.innerHTML = '';
                question.options.forEach((option, index) => {
                    const button = document.createElement('button');
                    button.className = 'game-controls';
                    button.textContent = option;
                    button.addEventListener('click', () => checkAnswer(index));
                    optionsContainer.appendChild(button);
                });
                
                nextButton.style.display = 'none';
            }
            
            function checkAnswer(selectedIndex) {
                const question = questions[currentQuestion];
                const buttons = optionsContainer.querySelectorAll('button');
                
                buttons.forEach((button, index) => {
                    if (index === question.answer) {
                        button.style.background = '#2ecc71';
                    } else if (index === selectedIndex) {
                        button.style.background = '#e74c3c';
                    }
                    button.disabled = true;
                });
                
                if (selectedIndex === question.answer) {
                    score++;
                    quizScoreDisplay.textContent = score;
                    questionDisplay.textContent = '¡Correcto!';
                } else {
                    questionDisplay.textContent = 'Incorrecto. La respuesta correcta es: ' + question.options[question.answer];
                }
                
                nextButton.style.display = 'inline-block';
            }
            
            nextButton.addEventListener('click', () => {
                currentQuestion++;
                if (currentQuestion < questions.length) {
                    loadQuestion();
                } else {
                    questionDisplay.textContent = `¡Juego terminado! Tu puntuación final es: ${score}/${questions.length}`;
                    optionsContainer.innerHTML = '';
                    nextButton.style.display = 'none';
                }
            });
            
            loadQuestion();
        }

        // Juego 7: Ahorcado
        function initHangman(container) {
            const words = ['javascript', 'html', 'css', 'programacion', 'computadora', 'teclado', 'internet', 'navegador'];
            const word = words[Math.floor(Math.random() * words.length)];
            let guessedLetters = [];
            let incorrectGuesses = 0;
            const maxIncorrectGuesses = 6;
            
            const gameHTML = `
                <div class="game-stats">
                    <div>Intentos restantes: <span id="remaining">${maxIncorrectGuesses}</span></div>
                </div>
                <div id="hangmanDisplay" style="font-family: monospace; white-space: pre; margin: 20px 0; font-size: 1.2rem;"></div>
                <div id="wordDisplay" style="font-size: 2rem; letter-spacing: 10px; margin: 20px 0;"></div>
                <div id="letters" style="margin: 20px 0;"></div>
                <div class="game-message" id="message"></div>
                <button id="resetHangman">Jugar de nuevo</button>
            `;
            
            container.innerHTML += gameHTML;
            
            const hangmanDisplay = document.getElementById('hangmanDisplay');
            const wordDisplay = document.getElementById('wordDisplay');
            const lettersContainer = document.getElementById('letters');
            const message = document.getElementById('message');
            const remainingDisplay = document.getElementById('remaining');
            const resetButton = document.getElementById('resetHangman');
            
            // Crear teclado de letras
            'abcdefghijklmnopqrstuvwxyz'.split('').forEach(letter => {
                const button = document.createElement('button');
                button.textContent = letter;
                button.addEventListener('click', () => guessLetter(letter));
                lettersContainer.appendChild(button);
            });
            
            function updateDisplay() {
                // Mostrar la palabra con las letras adivinadas
                const displayWord = word.split('').map(letter => 
                    guessedLetters.includes(letter) ? letter : '_'
                ).join(' ');
                
                wordDisplay.textContent = displayWord;
                
                // Mostrar el estado del ahorcado
                const hangmanStates = [
                    `
                      
                      
                      
                      
                      
                    `,
                    `
                      
                      
                      
                      
                      
                      =======
                    `,
                    `
                      
                      |
                      |
                      |
                      |
                      =======
                    `,
                    `
                      +---+
                      |
                      |
                      |
                      |
                      =======
                    `,
                    `
                      +---+
                      |   |
                      |
                      |
                      |
                      =======
                    `,
                    `
                      +---+
                      |   |
                      O   |
                      |
                      |
                      =======
                    `,
                    `
                      +---+
                      |   |
                      O   |
                     /|\\  |
                      |
                      =======
                    `,
                    `
                      +---+
                      |   |
                      O   |
                     /|\\  |
                     / \\  |
                      =======
                    `
                ];
                
                hangmanDisplay.textContent = hangmanStates[incorrectGuesses];
                remainingDisplay.textContent = maxIncorrectGuesses - incorrectGuesses;
                
                // Verificar si ganó
                if (!displayWord.includes('_')) {
                    message.textContent = '¡Felicidades! Has adivinado la palabra';
                    disableLetters();
                }
                
                // Verificar si perdió
                if (incorrectGuesses >= maxIncorrectGuesses) {
                    message.textContent = `¡Game Over! La palabra era: ${word}`;
                    disableLetters();
                }
            }
            
            function guessLetter(letter) {
                if (guessedLetters.includes(letter)) {
                    return;
                }
                
                guessedLetters.push(letter);
                
                if (!word.includes(letter)) {
                    incorrectGuesses++;
                }
                
                updateDisplay();
            }
            
            function disableLetters() {
                const buttons = lettersContainer.querySelectorAll('button');
                buttons.forEach(button => {
                    button.disabled = true;
                });
            }
            
            resetButton.addEventListener('click', () => {
                // Recargar la página para reiniciar el juego
                location.reload();
            });
            
            updateDisplay();
        }

        // Juego 8: Rompecabezas Deslizante
        function initSliderPuzzle(container) {
            let tiles = [1, 2, 3, 4, 5, 6, 7, 8, 0]; // 0 representa el espacio vacío
            let emptyIndex = 8;
            let moves = 0;
            
            // Mezclar las fichas
            for (let i = 0; i < 100; i++) {
                const possibleMoves = getPossibleMoves();
                const randomMove = possibleMoves[Math.floor(Math.random() * possibleMoves.length)];
                moveTile(randomMove);
            }
            
            moves = 0; // Reiniciar contador después de mezclar
            
            const gameHTML = `
                <div class="game-stats">
                    <div>Movimientos: <span id="movesCount">0</span></div>
                </div>
                <div class="puzzle-container" id="puzzleContainer"></div>
                <div class="game-message" id="message">Ordena los números del 1 al 8</div>
                <button id="resetPuzzle">Reiniciar</button>
            `;
            
            container.innerHTML += gameHTML;
            
            const puzzleContainer = document.getElementById('puzzleContainer');
            const movesCount = document.getElementById('movesCount');
            const message = document.getElementById('message');
            const resetButton = document.getElementById('resetPuzzle');
            
            function renderPuzzle() {
                puzzleContainer.innerHTML = '';
                
                tiles.forEach((tile, index) => {
                    const piece = document.createElement('div');
                    piece.className = 'puzzle-piece';
                    
                    if (tile === 0) {
                        piece.className += ' empty';
                        piece.textContent = '';
                    } else {
                        piece.textContent = tile;
                    }
                    
                    piece.addEventListener('click', () => {
                        if (isAdjacent(index, emptyIndex)) {
                            moveTile(index);
                            moves++;
                            movesCount.textContent = moves;
                            renderPuzzle();
                            
                            if (isSolved()) {
                                message.textContent = `¡Felicidades! Resolviste el puzzle en ${moves} movimientos`;
                            }
                        }
                    });
                    
                    puzzleContainer.appendChild(piece);
                });
            }
            
            function moveTile(index) {
                [tiles[index], tiles[emptyIndex]] = [tiles[emptyIndex], tiles[index]];
                emptyIndex = index;
            }
            
            function isAdjacent(index1, index2) {
                const row1 = Math.floor(index1 / 3);
                const col1 = index1 % 3;
                const row2 = Math.floor(index2 / 3);
                const col2 = index2 % 3;
                
                return (
                    (Math.abs(row1 - row2) === 1 && col1 === col2) ||
                    (Math.abs(col1 - col2) === 1 && row1 === row2)
                );
            }
            
            function getPossibleMoves() {
                const possibleMoves = [];
                const row = Math.floor(emptyIndex / 3);
                const col = emptyIndex % 3;
                
                if (row > 0) possibleMoves.push(emptyIndex - 3); // Arriba
                if (row < 2) possibleMoves.push(emptyIndex + 3); // Abajo
                if (col > 0) possibleMoves.push(emptyIndex - 1); // Izquierda
                if (col < 2) possibleMoves.push(emptyIndex + 1); // Derecha
                
                return possibleMoves;
            }
            
            function isSolved() {
                for (let i = 0; i < 8; i++) {
                    if (tiles[i] !== i + 1) {
                        return false;
                    }
                }
                return tiles[8] === 0;
            }
            
            resetButton.addEventListener('click', () => {
                tiles = [1, 2, 3, 4, 5, 6, 7, 8, 0];
                emptyIndex = 8;
                moves = 0;
                movesCount.textContent = moves;
                message.textContent = 'Ordena los números del 1 al 8';
                
                // Mezclar las fichas
                for (let i = 0; i < 100; i++) {
                    const possibleMoves = getPossibleMoves();
                    const randomMove = possibleMoves[Math.floor(Math.random() * possibleMoves.length)];
                    moveTile(randomMove);
                }
                
                moves = 0; // Reiniciar contador después de mezclar
                movesCount.textContent = moves;
                
                renderPuzzle();
            });
            
            renderPuzzle();
        }

        // Juego 9: Simon Dice
        function initSimon(container) {
            const colors = ['red', 'green', 'blue', 'yellow'];
            let sequence = [];
            let playerSequence = [];
            let level = 1;
            let isPlayerTurn = false;
            
            const gameHTML = `
                <div class="game-stats">
                    <div>Nivel: <span id="simonLevel">1</span></div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; grid-gap: 10px; max-width: 200px; margin: 20px auto;">
                    <div id="red" style="width: 100px; height: 100px; background: #e74c3c; border-radius: 50%; cursor: pointer;"></div>
                    <div id="green" style="width: 100px; height: 100px; background: #2ecc71; border-radius: 50%; cursor: pointer;"></div>
                    <div id="blue" style="width: 100px; height: 100px; background: #3498db; border-radius: 50%; cursor: pointer;"></div>
                    <div id="yellow" style="width: 100px; height: 100px; background: #f1c40f; border-radius: 50%; cursor: pointer;"></div>
                </div>
                <div class="game-message" id="message">Presiona "Comenzar" para jugar</div>
                <button id="startSimon">Comenzar</button>
                <button id="resetSimon">Reiniciar</button>
            `;
            
            container.innerHTML += gameHTML;
            
            const message = document.getElementById('message');
            const levelDisplay = document.getElementById('simonLevel');
            const startButton = document.getElementById('startSimon');
            const resetButton = document.getElementById('resetSimon');
            
            const colorElements = {};
            colors.forEach(color => {
                colorElements[color] = document.getElementById(color);
                colorElements[color].addEventListener('click', () => handlePlayerInput(color));
            });
            
            startButton.addEventListener('click', startGame);
            resetButton.addEventListener('click', resetGame);
            
            function startGame() {
                sequence = [];
                playerSequence = [];
                level = 1;
                levelDisplay.textContent = level;
                isPlayerTurn = false;
                message.textContent = 'Observa la secuencia...';
                startButton.disabled = true;
                
                nextRound();
            }
            
            function resetGame() {
                sequence = [];
                playerSequence = [];
                level = 1;
                levelDisplay.textContent = level;
                isPlayerTurn = false;
                message.textContent = 'Presiona "Comenzar" para jugar';
                startButton.disabled = false;
                
                // Apagar todos los colores
                colors.forEach(color => {
                    colorElements[color].style.opacity = '1';
                });
            }
            
            function nextRound() {
                playerSequence = [];
                isPlayerTurn = false;
                
                // Agregar un color aleatorio a la secuencia
                const randomColor = colors[Math.floor(Math.random() * colors.length)];
                sequence.push(randomColor);
                
                message.textContent = 'Observa la secuencia...';
                
                // Mostrar la secuencia
                let delay = 0;
                sequence.forEach((color, index) => {
                    setTimeout(() => {
                        highlightColor(color);
                        
                        if (index === sequence.length - 1) {
                            setTimeout(() => {
                                message.textContent = '¡Tu turno! Repite la secuencia';
                                isPlayerTurn = true;
                            }, 1000);
                        }
                    }, delay);
                    delay += 1000;
                });
            }
            
            function highlightColor(color) {
                colorElements[color].style.opacity = '0.5';
                setTimeout(() => {
                    colorElements[color].style.opacity = '1';
                }, 500);
            }
            
            function handlePlayerInput(color) {
                if (!isPlayerTurn) return;
                
                highlightColor(color);
                playerSequence.push(color);
                
                // Verificar si la secuencia del jugador es correcta
                const currentIndex = playerSequence.length - 1;
                if (playerSequence[currentIndex] !== sequence[currentIndex]) {
                    message.textContent = `¡Game Over! Llegaste al nivel ${level}`;
                    isPlayerTurn = false;
                    startButton.disabled = false;
                    return;
                }
                
                // Si la secuencia completa es correcta
                if (playerSequence.length === sequence.length) {
                    level++;
                    levelDisplay.textContent = level;
                    message.textContent = '¡Correcto! Siguiente nivel...';
                    isPlayerTurn = false;
                    
                    setTimeout(() => {
                        nextRound();
                    }, 1000);
                }
            }
        }

        // Juego 10: Buscaminas
        function initMinesweeper(container) {
            const gridSize = 8;
            const mineCount = 10;
            let grid = [];
            let gameOver = false;
            let revealedCount = 0;
            
            // Inicializar la cuadrícula
            function initializeGrid() {
                grid = [];
                for (let i = 0; i < gridSize; i++) {
                    grid[i] = [];
                    for (let j = 0; j < gridSize; j++) {
                        grid[i][j] = {
                            isMine: false,
                            isRevealed: false,
                            isFlagged: false,
                            neighborMines: 0
                        };
                    }
                }
                
                // Colocar minas aleatoriamente
                let minesPlaced = 0;
                while (minesPlaced < mineCount) {
                    const row = Math.floor(Math.random() * gridSize);
                    const col = Math.floor(Math.random() * gridSize);
                    
                    if (!grid[row][col].isMine) {
                        grid[row][col].isMine = true;
                        minesPlaced++;
                    }
                }
                
                // Calcular minas vecinas
                for (let i = 0; i < gridSize; i++) {
                    for (let j = 0; j < gridSize; j++) {
                        if (!grid[i][j].isMine) {
                            let count = 0;
                            for (let di = -1; di <= 1; di++) {
                                for (let dj = -1; dj <= 1; dj++) {
                                    const ni = i + di;
                                    const nj = j + dj;
                                    if (ni >= 0 && ni < gridSize && nj >= 0 && nj < gridSize && grid[ni][nj].isMine) {
                                        count++;
                                    }
                                }
                            }
                            grid[i][j].neighborMines = count;
                        }
                    }
                }
                
                revealedCount = 0;
                gameOver = false;
            }
            
            const gameHTML = `
                <div class="game-stats">
                    <div>Minas: <span id="mineCount">${mineCount}</span></div>
                    <div>Banderas: <span id="flagCount">0</span></div>
                </div>
                <div id="minesweeperGrid" style="display: grid; grid-template-columns: repeat(${gridSize}, 30px); grid-gap: 2px; margin: 20px auto; justify-content: center;"></div>
                <div class="game-message" id="message">Haz clic para revelar una casilla. Haz clic derecho para colocar una bandera.</div>
                <button id="resetMinesweeper">Reiniciar</button>
            `;
            
            container.innerHTML += gameHTML;
            
            const minesweeperGrid = document.getElementById('minesweeperGrid');
            const mineCountDisplay = document.getElementById('mineCount');
            const flagCountDisplay = document.getElementById('flagCount');
            const message = document.getElementById('message');
            const resetButton = document.getElementById('resetMinesweeper');
            
            function renderGrid() {
                minesweeperGrid.innerHTML = '';
                
                for (let i = 0; i < gridSize; i++) {
                    for (let j = 0; j < gridSize; j++) {
                        const cell = document.createElement('div');
                        cell.style.width = '30px';
                        cell.style.height = '30px';
                        cell.style.display = 'flex';
                        cell.style.alignItems = 'center';
                        cell.style.justifyContent = 'center';
                        cell.style.border = '1px solid #ccc';
                        cell.style.cursor = 'pointer';
                        cell.style.fontSize = '12px';
                        cell.style.fontWeight = 'bold';
                        
                        const cellData = grid[i][j];
                        
                        if (cellData.isRevealed) {
                            if (cellData.isMine) {
                                cell.style.background = '#e74c3c';
                                cell.textContent = '💣';
                            } else {
                                cell.style.background = '#ecf0f1';
                                if (cellData.neighborMines > 0) {
                                    cell.textContent = cellData.neighborMines;
                                    // Colores diferentes para diferentes números
                                    const colors = [
                                        '', '#3498db', '#2ecc71', '#e74c3c', '#9b59b6', 
                                        '#f39c12', '#1abc9c', '#34495e', '#7f8c8d'
                                    ];
                                    cell.style.color = colors[cellData.neighborMines];
                                }
                            }
                        } else {
                            cell.style.background = '#bdc3c7';
                            if (cellData.isFlagged) {
                                cell.textContent = '🚩';
                            }
                        }
                        
                        if (!gameOver) {
                            cell.addEventListener('click', () => revealCell(i, j));
                            cell.addEventListener('contextmenu', (e) => {
                                e.preventDefault();
                                toggleFlag(i, j);
                            });
                        }
                        
                        minesweeperGrid.appendChild(cell);
                    }
                }
                
                // Actualizar contador de banderas
                let flagCount = 0;
                for (let i = 0; i < gridSize; i++) {
                    for (let j = 0; j < gridSize; j++) {
                        if (grid[i][j].isFlagged) {
                            flagCount++;
                        }
                    }
                }
                flagCountDisplay.textContent = flagCount;
            }
            
            function revealCell(row, col) {
                if (gameOver || grid[row][col].isRevealed || grid[row][col].isFlagged) {
                    return;
                }
                
                grid[row][col].isRevealed = true;
                revealedCount++;
                
                if (grid[row][col].isMine) {
                    // Game Over
                    gameOver = true;
                    message.textContent = '¡Game Over! Has pisado una mina.';
                    revealAllMines();
                } else if (grid[row][col].neighborMines === 0) {
                    // Revelar celdas vecinas si no hay minas alrededor
                    for (let di = -1; di <= 1; di++) {
                        for (let dj = -1; dj <= 1; dj++) {
                            const ni = row + di;
                            const nj = col + dj;
                            if (ni >= 0 && ni < gridSize && nj >= 0 && nj < gridSize && !grid[ni][nj].isRevealed) {
                                revealCell(ni, nj);
                            }
                        }
                    }
                }
                
                // Verificar si ganó
                if (revealedCount === gridSize * gridSize - mineCount) {
                    gameOver = true;
                    message.textContent = '¡Felicidades! Has ganado el juego.';
                }
                
                renderGrid();
            }
            
            function toggleFlag(row, col) {
                if (gameOver || grid[row][col].isRevealed) {
                    return;
                }
                
                grid[row][col].isFlagged = !grid[row][col].isFlagged;
                renderGrid();
            }
            
            function revealAllMines() {
                for (let i = 0; i < gridSize; i++) {
                    for (let j = 0; j < gridSize; j++) {
                        if (grid[i][j].isMine) {
                            grid[i][j].isRevealed = true;
                        }
                    }
                }
            }
            
            resetButton.addEventListener('click', () => {
                initializeGrid();
                renderGrid();
                message.textContent = 'Haz clic para revelar una casilla. Haz clic derecho para colocar una bandera.';
            });
            
            // Inicializar el juego
            initializeGrid();
            renderGrid();
        }

        // Juego 11: Tetris (implementación simplificada)
        function initTetris(container) {
            const gameHTML = `
                <div class="game-stats">
                    <div>Puntuación: <span id="tetrisScore">0</span></div>
                    <div>Nivel: <span id="tetrisLevel">1</span></div>
                    <div>Líneas: <span id="tetrisLines">0</span></div>
                </div>
                <canvas id="tetrisCanvas" width="300" height="600" class="game-canvas"></canvas>
                <div class="game-controls">
                    <button id="startTetris">Comenzar</button>
                    <button id="resetTetris">Reiniciar</button>
                </div>
                <div class="game-message" id="message">Presiona "Comenzar" para jugar. Usa las flechas para mover las piezas.</div>
            `;
            
            container.innerHTML += gameHTML;
            
            const canvas = document.getElementById('tetrisCanvas');
            const ctx = canvas.getContext('2d');
            const scoreDisplay = document.getElementById('tetrisScore');
            const levelDisplay = document.getElementById('tetrisLevel');
            const linesDisplay = document.getElementById('tetrisLines');
            const message = document.getElementById('message');
            const startButton = document.getElementById('startTetris');
            const resetButton = document.getElementById('resetTetris');
            
            const BLOCK_SIZE = 30;
            const BOARD_WIDTH = 10;
            const BOARD_HEIGHT = 20;
            
            let board = Array(BOARD_HEIGHT).fill().map(() => Array(BOARD_WIDTH).fill(0));
            let currentPiece = null;
            let score = 0;
            let level = 1;
            let lines = 0;
            let gameInterval;
            let gameSpeed = 1000;
            
            const PIECES = [
                { shape: [[1, 1, 1, 1]], color: '#00f0f0' }, // I
                { shape: [[1, 1], [1, 1]], color: '#f0f000' }, // O
                { shape: [[0, 1, 0], [1, 1, 1]], color: '#a000f0' }, // T
                { shape: [[1, 1, 0], [0, 1, 1]], color: '#00f000' }, // S
                { shape: [[0, 1, 1], [1, 1, 0]], color: '#f00000' }, // Z
                { shape: [[1, 0, 0], [1, 1, 1]], color: '#0000f0' }, // J
                { shape: [[0, 0, 1], [1, 1, 1]], color: '#f0a000' }  // L
            ];
            
            function createPiece() {
                const piece = PIECES[Math.floor(Math.random() * PIECES.length)];
                return {
                    shape: piece.shape,
                    color: piece.color,
                    x: Math.floor(BOARD_WIDTH / 2) - Math.floor(piece.shape[0].length / 2),
                    y: 0
                };
            }
            
            function drawBoard() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                // Dibujar el tablero
                for (let y = 0; y < BOARD_HEIGHT; y++) {
                    for (let x = 0; x < BOARD_WIDTH; x++) {
                        if (board[y][x]) {
                            ctx.fillStyle = board[y][x];
                            ctx.fillRect(x * BLOCK_SIZE, y * BLOCK_SIZE, BLOCK_SIZE, BLOCK_SIZE);
                            ctx.strokeStyle = '#000';
                            ctx.strokeRect(x * BLOCK_SIZE, y * BLOCK_SIZE, BLOCK_SIZE, BLOCK_SIZE);
                        }
                    }
                }
                
                // Dibujar la pieza actual
                if (currentPiece) {
                    ctx.fillStyle = currentPiece.color;
                    for (let y = 0; y < currentPiece.shape.length; y++) {
                        for (let x = 0; x < currentPiece.shape[y].length; x++) {
                            if (currentPiece.shape[y][x]) {
                                ctx.fillRect(
                                    (currentPiece.x + x) * BLOCK_SIZE,
                                    (currentPiece.y + y) * BLOCK_SIZE,
                                    BLOCK_SIZE,
                                    BLOCK_SIZE
                                );
                                ctx.strokeStyle = '#000';
                                ctx.strokeRect(
                                    (currentPiece.x + x) * BLOCK_SIZE,
                                    (currentPiece.y + y) * BLOCK_SIZE,
                                    BLOCK_SIZE,
                                    BLOCK_SIZE
                                );
                            }
                        }
                    }
                }
            }
            
            function movePiece(dx, dy) {
                if (!currentPiece) return;
                
                currentPiece.x += dx;
                currentPiece.y += dy;
                
                if (isCollision()) {
                    currentPiece.x -= dx;
                    currentPiece.y -= dy;
                    
                    if (dy > 0) {
                        // Si la colisión es hacia abajo, fijar la pieza al tablero
                        lockPiece();
                        checkLines();
                        currentPiece = createPiece();
                        
                        if (isCollision()) {
                            // Game Over
                            clearInterval(gameInterval);
                            message.textContent = '¡Game Over! Presiona "Reiniciar" para jugar de nuevo.';
                        }
                    }
                    
                    return false;
                }
                
                return true;
            }
            
            function rotatePiece() {
                if (!currentPiece) return;
                
                const originalShape = currentPiece.shape;
                // Transponer la matriz (rotar 90 grados)
                const rows = originalShape.length;
                const cols = originalShape[0].length;
                const newShape = Array(cols).fill().map(() => Array(rows).fill(0));
                
                for (let y = 0; y < rows; y++) {
                    for (let x = 0; x < cols; x++) {
                        newShape[x][rows - 1 - y] = originalShape[y][x];
                    }
                }
                
                currentPiece.shape = newShape;
                
                if (isCollision()) {
                    currentPiece.shape = originalShape;
                }
            }
            
            function isCollision() {
                if (!currentPiece) return false;
                
                for (let y = 0; y < currentPiece.shape.length; y++) {
                    for (let x = 0; x < currentPiece.shape[y].length; x++) {
                        if (currentPiece.shape[y][x]) {
                            const newX = currentPiece.x + x;
                            const newY = currentPiece.y + y;
                            
                            if (
                                newX < 0 ||
                                newX >= BOARD_WIDTH ||
                                newY >= BOARD_HEIGHT ||
                                (newY >= 0 && board[newY][newX])
                            ) {
                                return true;
                            }
                        }
                    }
                }
                
                return false;
            }
            
            function lockPiece() {
                if (!currentPiece) return;
                
                for (let y = 0; y < currentPiece.shape.length; y++) {
                    for (let x = 0; x < currentPiece.shape[y].length; x++) {
                        if (currentPiece.shape[y][x]) {
                            const boardY = currentPiece.y + y;
                            if (boardY >= 0) {
                                board[boardY][currentPiece.x + x] = currentPiece.color;
                            }
                        }
                    }
                }
            }
            
            function checkLines() {
                let linesCleared = 0;
                
                for (let y = BOARD_HEIGHT - 1; y >= 0; y--) {
                    if (board[y].every(cell => cell !== 0)) {
                        // Eliminar la línea
                        board.splice(y, 1);
                        // Agregar una nueva línea vacía en la parte superior
                        board.unshift(Array(BOARD_WIDTH).fill(0));
                        linesCleared++;
                        y++; // Revisar la misma posición nuevamente
                    }
                }
                
                if (linesCleared > 0) {
                    // Actualizar puntuación
                    lines += linesCleared;
                    score += linesCleared * 100 * level;
                    level = Math.floor(lines / 10) + 1;
                    gameSpeed = Math.max(100, 1000 - (level - 1) * 100);
                    
                    scoreDisplay.textContent = score;
                    levelDisplay.textContent = level;
                    linesDisplay.textContent = lines;
                    
                    // Actualizar la velocidad del juego
                    if (gameInterval) {
                        clearInterval(gameInterval);
                        gameInterval = setInterval(gameLoop, gameSpeed);
                    }
                }
            }
            
            function gameLoop() {
                movePiece(0, 1);
                drawBoard();
            }
            
            function startGame() {
                if (gameInterval) clearInterval(gameInterval);
                
                // Reiniciar el juego
                board = Array(BOARD_HEIGHT).fill().map(() => Array(BOARD_WIDTH).fill(0));
                currentPiece = createPiece();
                score = 0;
                level = 1;
                lines = 0;
                gameSpeed = 1000;
                
                scoreDisplay.textContent = score;
                levelDisplay.textContent = level;
                linesDisplay.textContent = lines;
                
                gameInterval = setInterval(gameLoop, gameSpeed);
                message.textContent = '¡Juego en marcha! Usa las flechas para mover las piezas.';
                startButton.disabled = true;
            }
            
            function resetGame() {
                if (gameInterval) clearInterval(gameInterval);
                
                board = Array(BOARD_HEIGHT).fill().map(() => Array(BOARD_WIDTH).fill(0));
                currentPiece = createPiece();
                score = 0;
                level = 1;
                lines = 0;
                gameSpeed = 1000;
                
                scoreDisplay.textContent = score;
                levelDisplay.textContent = level;
                linesDisplay.textContent = lines;
                
                drawBoard();
                message.textContent = 'Presiona "Comenzar" para jugar. Usa las flechas para mover las piezas.';
                startButton.disabled = false;
            }
            
            // Controles del teclado
            document.addEventListener('keydown', (e) => {
                if (!gameInterval) return;
                
                switch(e.key) {
                    case 'ArrowLeft':
                        movePiece(-1, 0);
                        break;
                    case 'ArrowRight':
                        movePiece(1, 0);
                        break;
                    case 'ArrowDown':
                        movePiece(0, 1);
                        break;
                    case 'ArrowUp':
                        rotatePiece();
                        break;
                }
                drawBoard();
            });
            
            startButton.addEventListener('click', startGame);
            resetButton.addEventListener('click', resetGame);
            
            // Dibujar el tablero inicial
            drawBoard();
        }

        // Juego 12: Juego de Dados
        function initDiceGame(container) {
            let playerScore = 0;
            let computerScore = 0;
            let rounds = 0;
            const maxRounds = 5;
            
            const gameHTML = `
                <div class="game-stats">
                    <div>Ronda: <span id="round">1</span>/5</div>
                    <div>Jugador: <span id="playerScore">0</span></div>
                    <div>Computadora: <span id="computerScore">0</span></div>
                </div>
                <div style="display: flex; justify-content: center; gap: 50px; margin: 20px 0;">
                    <div>
                        <div>Tu dado:</div>
                        <div id="playerDice" style="font-size: 5rem; margin: 10px 0;">🎲</div>
                    </div>
                    <div>
                        <div>Computadora:</div>
                        <div id="computerDice" style="font-size: 5rem; margin: 10px 0;">🎲</div>
                    </div>
                </div>
                <button id="rollDice">Lanzar Dados</button>
                <div class="game-message" id="message">Presiona "Lanzar Dados" para comenzar</div>
                <button id="resetDice" style="display: none;">Jugar de nuevo</button>
            `;
            
            container.innerHTML += gameHTML;
            
            const roundDisplay = document.getElementById('round');
            const playerScoreDisplay = document.getElementById('playerScore');
            const computerScoreDisplay = document.getElementById('computerScore');
            const playerDice = document.getElementById('playerDice');
            const computerDice = document.getElementById('computerDice');
            const message = document.getElementById('message');
            const rollButton = document.getElementById('rollDice');
            const resetButton = document.getElementById('resetDice');
            
            const diceFaces = ['⚀', '⚁', '⚂', '⚃', '⚄', '⚅'];
            
            rollButton.addEventListener('click', rollDice);
            resetButton.addEventListener('click', resetGame);
            
            function rollDice() {
                if (rounds >= maxRounds) return;
                
                const playerRoll = Math.floor(Math.random() * 6);
                const computerRoll = Math.floor(Math.random() * 6);
                
                playerDice.textContent = diceFaces[playerRoll];
                computerDice.textContent = diceFaces[computerRoll];
                
                const playerValue = playerRoll + 1;
                const computerValue = computerRoll + 1;
                
                if (playerValue > computerValue) {
                    playerScore++;
                    message.textContent = `¡Ganaste esta ronda! ${playerValue} vs ${computerValue}`;
                } else if (computerValue > playerValue) {
                    computerScore++;
                    message.textContent = `La computadora ganó esta ronda. ${playerValue} vs ${computerValue}`;
                } else {
                    message.textContent = `Empate. ${playerValue} vs ${computerValue}`;
                }
                
                playerScoreDisplay.textContent = playerScore;
                computerScoreDisplay.textContent = computerScore;
                
                rounds++;
                roundDisplay.textContent = rounds;
                
                if (rounds >= maxRounds) {
                    if (playerScore > computerScore) {
                        message.textContent = `¡Felicidades! Ganaste el juego ${playerScore} a ${computerScore}`;
                    } else if (computerScore > playerScore) {
                        message.textContent = `La computadora ganó el juego ${computerScore} a ${playerScore}`;
                    } else {
                        message.textContent = `El juego terminó en empate ${playerScore} a ${computerScore}`;
                    }
                    
                    rollButton.style.display = 'none';
                    resetButton.style.display = 'inline-block';
                }
            }
            
            function resetGame() {
                playerScore = 0;
                computerScore = 0;
                rounds = 0;
                
                playerScoreDisplay.textContent = playerScore;
                computerScoreDisplay.textContent = computerScore;
                roundDisplay.textContent = 1;
                
                playerDice.textContent = '🎲';
                computerDice.textContent = '🎲';
                
                message.textContent = 'Presiona "Lanzar Dados" para comenzar';
                
                rollButton.style.display = 'inline-block';
                resetButton.style.display = 'none';
            }
        }

        // Juego 13: Laberinto (implementación simplificada)
        function initMaze(container) {
            const gameHTML = `
                <div class="game-stats">
                    <div>Movimientos: <span id="mazeMoves">0</span></div>
                    <div>Tiempo: <span id="mazeTime">0</span>s</div>
                </div>
                <canvas id="mazeCanvas" width="400" height="400" class="game-canvas"></canvas>
                <div class="game-message" id="message">Usa las flechas para mover el círculo azul hasta la salida (verde)</div>
                <button id="resetMaze">Reiniciar</button>
            `;
            
            container.innerHTML += gameHTML;
            
            const canvas = document.getElementById('mazeCanvas');
            const ctx = canvas.getContext('2d');
            const movesDisplay = document.getElementById('mazeMoves');
            const timeDisplay = document.getElementById('mazeTime');
            const message = document.getElementById('message');
            const resetButton = document.getElementById('resetMaze');
            
            const CELL_SIZE = 40;
            const COLS = 10;
            const ROWS = 10;
            
            // Laberinto predefinido (0 = camino, 1 = pared)
            const maze = [
                [1, 1, 1, 1, 1, 1, 1, 1, 1, 1],
                [1, 0, 0, 0, 1, 0, 0, 0, 0, 1],
                [1, 0, 1, 0, 1, 0, 1, 1, 0, 1],
                [1, 0, 1, 0, 0, 0, 1, 0, 0, 1],
                [1, 0, 1, 1, 1, 1, 1, 0, 1, 1],
                [1, 0, 0, 0, 0, 0, 1, 0, 0, 1],
                [1, 1, 1, 1, 1, 0, 1, 1, 0, 1],
                [1, 0, 0, 0, 0, 0, 0, 0, 0, 1],
                [1, 0, 1, 1, 1, 1, 1, 1, 0, 1],
                [1, 1, 1, 1, 1, 1, 1, 1, 1, 1]
            ];
            
            let player = { x: 1, y: 1 };
            let exit = { x: 8, y: 8 };
            let moves = 0;
            let startTime = Date.now();
            let timerInterval;
            
            function drawMaze() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                // Dibujar el laberinto
                for (let y = 0; y < ROWS; y++) {
                    for (let x = 0; x < COLS; x++) {
                        if (maze[y][x] === 1) {
                            ctx.fillStyle = '#34495e';
                            ctx.fillRect(x * CELL_SIZE, y * CELL_SIZE, CELL_SIZE, CELL_SIZE);
                        }
                    }
                }
                
                // Dibujar la salida
                ctx.fillStyle = '#2ecc71';
                ctx.fillRect(exit.x * CELL_SIZE, exit.y * CELL_SIZE, CELL_SIZE, CELL_SIZE);
                
                // Dibujar al jugador
                ctx.fillStyle = '#3498db';
                ctx.beginPath();
                ctx.arc(
                    player.x * CELL_SIZE + CELL_SIZE / 2,
                    player.y * CELL_SIZE + CELL_SIZE / 2,
                    CELL_SIZE / 3,
                    0,
                    Math.PI * 2
                );
                ctx.fill();
            }
            
            function movePlayer(dx, dy) {
                const newX = player.x + dx;
                const newY = player.y + dy;
                
                if (newX >= 0 && newX < COLS && newY >= 0 && newY < ROWS && maze[newY][newX] === 0) {
                    player.x = newX;
                    player.y = newY;
                    moves++;
                    movesDisplay.textContent = moves;
                    
                    // Verificar si llegó a la salida
                    if (player.x === exit.x && player.y === exit.y) {
                        clearInterval(timerInterval);
                        const elapsedTime = Math.floor((Date.now() - startTime) / 1000);
                        message.textContent = `¡Felicidades! Completaste el laberinto en ${moves} movimientos y ${elapsedTime} segundos`;
                    }
                    
                    drawMaze();
                }
            }
            
            function updateTimer() {
                const elapsedTime = Math.floor((Date.now() - startTime) / 1000);
                timeDisplay.textContent = elapsedTime;
            }
            
            function resetGame() {
                player = { x: 1, y: 1 };
                moves = 0;
                startTime = Date.now();
                
                movesDisplay.textContent = moves;
                timeDisplay.textContent = 0;
                message.textContent = 'Usa las flechas para mover el círculo azul hasta la salida (verde)';
                
                if (timerInterval) clearInterval(timerInterval);
                timerInterval = setInterval(updateTimer, 1000);
                
                drawMaze();
            }
            
            // Controles del teclado
            document.addEventListener('keydown', (e) => {
                switch(e.key) {
                    case 'ArrowUp':
                        movePlayer(0, -1);
                        break;
                    case 'ArrowDown':
                        movePlayer(0, 1);
                        break;
                    case 'ArrowLeft':
                        movePlayer(-1, 0);
                        break;
                    case 'ArrowRight':
                        movePlayer(1, 0);
                        break;
                }
            });
            
            resetButton.addEventListener('click', resetGame);
            
            // Inicializar el juego
            resetGame();
        }

        // Juego 14: Juego de Colores
        function initColorGame(container) {
            const colors = ['red', 'green', 'blue', 'yellow', 'purple', 'orange'];
            let targetColor = '';
            let score = 0;
            let timeLeft = 30;
            let gameInterval;
            
            const gameHTML = `
                <div class="game-stats">
                    <div>Puntuación: <span id="colorScore">0</span></div>
                    <div>Tiempo: <span id="colorTime">30</span>s</div>
                </div>
                <div id="targetColor" style="width: 200px; height: 200px; margin: 20px auto; border-radius: 10px;"></div>
                <div id="colorOptions" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin: 20px 0;"></div>
                <div class="game-message" id="message">Selecciona el color que coincide con el de arriba</div>
                <button id="startColorGame">Comenzar</button>
                <button id="resetColorGame">Reiniciar</button>
            `;
            
            container.innerHTML += gameHTML;
            
            const targetColorDisplay = document.getElementById('targetColor');
            const colorOptionsContainer = document.getElementById('colorOptions');
            const scoreDisplay = document.getElementById('colorScore');
            const timeDisplay = document.getElementById('colorTime');
            const message = document.getElementById('message');
            const startButton = document.getElementById('startColorGame');
            const resetButton = document.getElementById('resetColorGame');
            
            function startGame() {
                score = 0;
                timeLeft = 30;
                
                scoreDisplay.textContent = score;
                timeDisplay.textContent = timeLeft;
                
                startButton.disabled = true;
                message.textContent = 'Selecciona el color que coincide con el de arriba';
                
                if (gameInterval) clearInterval(gameInterval);
                gameInterval = setInterval(updateTimer, 1000);
                
                nextRound();
            }
            
            function resetGame() {
                if (gameInterval) clearInterval(gameInterval);
                
                score = 0;
                timeLeft = 30;
                
                scoreDisplay.textContent = score;
                timeDisplay.textContent = timeLeft;
                
                targetColorDisplay.style.background = '';
                colorOptionsContainer.innerHTML = '';
                
                message.textContent = 'Presiona "Comenzar" para jugar';
                startButton.disabled = false;
            }
            
            function updateTimer() {
                timeLeft--;
                timeDisplay.textContent = timeLeft;
                
                if (timeLeft <= 0) {
                    clearInterval(gameInterval);
                    message.textContent = `¡Tiempo terminado! Tu puntuación final es: ${score}`;
                    startButton.disabled = false;
                }
            }
            
            function nextRound() {
                // Seleccionar un color objetivo aleatorio
                targetColor = colors[Math.floor(Math.random() * colors.length)];
                targetColorDisplay.style.background = targetColor;
                
                // Crear opciones de colores (incluyendo el objetivo y otros aleatorios)
                const options = [targetColor];
                while (options.length < 6) {
                    const randomColor = colors[Math.floor(Math.random() * colors.length)];
                    if (!options.includes(randomColor)) {
                        options.push(randomColor);
                    }
                }
                
                // Mezclar las opciones
                for (let i = options.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [options[i], options[j]] = [options[j], options[i]];
                }
                
                // Mostrar las opciones
                colorOptionsContainer.innerHTML = '';
                options.forEach(color => {
                    const colorOption = document.createElement('div');
                    colorOption.style.width = '80px';
                    colorOption.style.height = '80px';
                    colorOption.style.background = color;
                    colorOption.style.borderRadius = '5px';
                    colorOption.style.cursor = 'pointer';
                    colorOption.addEventListener('click', () => checkAnswer(color));
                    colorOptionsContainer.appendChild(colorOption);
                });
            }
            
            function checkAnswer(selectedColor) {
                if (timeLeft <= 0) return;
                
                if (selectedColor === targetColor) {
                    score++;
                    scoreDisplay.textContent = score;
                    message.textContent = '¡Correcto!';
                } else {
                    message.textContent = 'Incorrecto';
                }
                
                nextRound();
            }
            
            startButton.addEventListener('click', startGame);
            resetButton.addEventListener('click', resetGame);
            
            // Inicializar el juego
            resetGame();
        }

        // Juego 15: Juego de Palabras
        function initWordGame(container) {
            const words = ['javascript', 'html', 'css', 'programacion', 'computadora', 'teclado', 'internet', 'navegador'];
            let currentWord = '';
            let scrambledWord = '';
            let score = 0;
            let timeLeft = 60;
            let gameInterval;
            
            const gameHTML = `
                <div class="game-stats">
                    <div>Puntuación: <span id="wordScore">0</span></div>
                    <div>Tiempo: <span id="wordTime">60</span>s</div>
                </div>
                <div id="scrambledWord" style="font-size: 2rem; letter-spacing: 5px; margin: 20px 0;"></div>
                <input type="text" id="wordInput" class="game-input" placeholder="Escribe la palabra aquí">
                <button id="submitWord">Enviar</button>
                <div class="game-message" id="message">Ordena las letras para formar una palabra</div>
                <button id="startWordGame">Comenzar</button>
                <button id="resetWordGame">Reiniciar</button>
            `;
            
            container.innerHTML += gameHTML;
            
            const scrambledWordDisplay = document.getElementById('scrambledWord');
            const wordInput = document.getElementById('wordInput');
            const scoreDisplay = document.getElementById('wordScore');
            const timeDisplay = document.getElementById('wordTime');
            const message = document.getElementById('message');
            const submitButton = document.getElementById('submitWord');
            const startButton = document.getElementById('startWordGame');
            const resetButton = document.getElementById('resetWordGame');
            
            function scrambleWord(word) {
                const letters = word.split('');
                for (let i = letters.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [letters[i], letters[j]] = [letters[j], letters[i]];
                }
                return letters.join('');
            }
            
            function startGame() {
                score = 0;
                timeLeft = 60;
                
                scoreDisplay.textContent = score;
                timeDisplay.textContent = timeLeft;
                
                startButton.disabled = true;
                wordInput.disabled = false;
                submitButton.disabled = false;
                message.textContent = 'Ordena las letras para formar una palabra';
                
                if (gameInterval) clearInterval(gameInterval);
                gameInterval = setInterval(updateTimer, 1000);
                
                nextWord();
            }
            
            function resetGame() {
                if (gameInterval) clearInterval(gameInterval);
                
                score = 0;
                timeLeft = 60;
                
                scoreDisplay.textContent = score;
                timeDisplay.textContent = timeLeft;
                
                scrambledWordDisplay.textContent = '';
                wordInput.value = '';
                
                message.textContent = 'Presiona "Comenzar" para jugar';
                startButton.disabled = false;
                wordInput.disabled = true;
                submitButton.disabled = true;
            }
            
            function updateTimer() {
                timeLeft--;
                timeDisplay.textContent = timeLeft;
                
                if (timeLeft <= 0) {
                    clearInterval(gameInterval);
                    message.textContent = `¡Tiempo terminado! Tu puntuación final es: ${score}`;
                    startButton.disabled = false;
                    wordInput.disabled = true;
                    submitButton.disabled = true;
                }
            }
            
            function nextWord() {
                currentWord = words[Math.floor(Math.random() * words.length)];
                scrambledWord = scrambleWord(currentWord);
                scrambledWordDisplay.textContent = scrambledWord;
                wordInput.value = '';
                wordInput.focus();
            }
            
            function checkAnswer() {
                if (timeLeft <= 0) return;
                
                const userAnswer = wordInput.value.toLowerCase().trim();
                
                if (userAnswer === currentWord) {
                    score++;
                    scoreDisplay.textContent = score;
                    message.textContent = '¡Correcto!';
                    nextWord();
                } else {
                    message.textContent = 'Incorrecto. Intenta de nuevo.';
                    wordInput.focus();
                }
            }
            
            startButton.addEventListener('click', startGame);
            resetButton.addEventListener('click', resetGame);
            submitButton.addEventListener('click', checkAnswer);
            wordInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    checkAnswer();
                }
            });
            
            // Inicializar el juego
            resetGame();
        }

        // Juego 16: Juego de Reacción
        function initReactionGame(container) {
            let reactionTimes = [];
            let gameStarted = false;
            let startTime;
            let timeoutId;
            
            const gameHTML = `
                <div class="game-stats">
                    <div>Intentos: <span id="attemptsCount">0</span></div>
                    <div>Mejor tiempo: <span id="bestTime">-</span>ms</div>
                    <div>Tiempo promedio: <span id="averageTime">-</span>ms</div>
                </div>
                <div id="reactionArea" style="width: 300px; height: 300px; background: #e74c3c; margin: 20px auto; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; cursor: pointer;"></div>
                <div class="game-message" id="message">Haz clic cuando el cuadro se vuelva verde</div>
                <button id="startReaction">Comenzar</button>
                <button id="resetReaction">Reiniciar</button>
            `;
            
            container.innerHTML += gameHTML;
            
            const reactionArea = document.getElementById('reactionArea');
            const attemptsDisplay = document.getElementById('attemptsCount');
            const bestTimeDisplay = document.getElementById('bestTime');
            const averageTimeDisplay = document.getElementById('averageTime');
            const message = document.getElementById('message');
            const startButton = document.getElementById('startReaction');
            const resetButton = document.getElementById('resetReaction');
            
            function startGame() {
                gameStarted = true;
                startButton.disabled = true;
                message.textContent = 'Espera a que el cuadro se vuelva verde...';
                reactionArea.style.background = '#e74c3c';
                reactionArea.textContent = 'Espera...';
                
                // Tiempo aleatorio entre 1 y 5 segundos
                const randomTime = Math.floor(Math.random() * 4000) + 1000;
                
                timeoutId = setTimeout(() => {
                    reactionArea.style.background = '#2ecc71';
                    reactionArea.textContent = '¡Haz clic ahora!';
                    startTime = Date.now();
                }, randomTime);
            }
            
            function resetGame() {
                gameStarted = false;
                reactionTimes = [];
                
                attemptsDisplay.textContent = '0';
                bestTimeDisplay.textContent = '-';
                averageTimeDisplay.textContent = '-';
                
                reactionArea.style.background = '#e74c3c';
                reactionArea.textContent = 'Haz clic para comenzar';
                
                message.textContent = 'Haz clic cuando el cuadro se vuelva verde';
                startButton.disabled = false;
                
                if (timeoutId) clearTimeout(timeoutId);
            }
            
            function recordReaction() {
                if (!gameStarted || reactionArea.style.background !== 'rgb(46, 204, 113)') {
                    // Hacer clic demasiado pronto
                    if (gameStarted) {
                        message.textContent = '¡Demasiado pronto! Espera a que el cuadro se vuelva verde.';
                        reactionArea.style.background = '#e74c3c';
                        reactionArea.textContent = 'Demasiado pronto';
                        gameStarted = false;
                        startButton.disabled = false;
                        
                        if (timeoutId) clearTimeout(timeoutId);
                    }
                    return;
                }
                
                const reactionTime = Date.now() - startTime;
                reactionTimes.push(reactionTime);
                
                attemptsDisplay.textContent = reactionTimes.length;
                
                // Actualizar mejor tiempo
                const bestTime = Math.min(...reactionTimes);
                bestTimeDisplay.textContent = bestTime;
                
                // Calcular tiempo promedio
                const averageTime = Math.round(reactionTimes.reduce((a, b) => a + b, 0) / reactionTimes.length);
                averageTimeDisplay.textContent = averageTime;
                
                message.textContent = `Tu tiempo de reacción: ${reactionTime}ms. Haz clic en "Comenzar" para otro intento.`;
                
                reactionArea.style.background = '#e74c3c';
                reactionArea.textContent = `Tiempo: ${reactionTime}ms`;
                
                gameStarted = false;
                startButton.disabled = false;
            }
            
            startButton.addEventListener('click', startGame);
            resetButton.addEventListener('click', resetGame);
            reactionArea.addEventListener('click', recordReaction);
            
            // Inicializar el juego
            resetGame();
        }

        // Juego 17: Juego de Matemáticas
        function initMathGame(container) {
            let score = 0;
            let timeLeft = 60;
            let gameInterval;
            let currentProblem = {};
            
            const gameHTML = `
                <div class="game-stats">
                    <div>Puntuación: <span id="mathScore">0</span></div>
                    <div>Tiempo: <span id="mathTime">60</span>s</div>
                </div>
                <div id="mathProblem" style="font-size: 2rem; margin: 20px 0;"></div>
                <input type="number" id="mathAnswer" class="game-input" placeholder="Respuesta">
                <button id="submitMath">Enviar</button>
                <div class="game-message" id="message">Resuelve el problema matemático</div>
                <button id="startMathGame">Comenzar</button>
                <button id="resetMathGame">Reiniciar</button>
            `;
            
            container.innerHTML += gameHTML;
            
            const mathProblemDisplay = document.getElementById('mathProblem');
            const mathAnswerInput = document.getElementById('mathAnswer');
            const scoreDisplay = document.getElementById('mathScore');
            const timeDisplay = document.getElementById('mathTime');
            const message = document.getElementById('message');
            const submitButton = document.getElementById('submitMath');
            const startButton = document.getElementById('startMathGame');
            const resetButton = document.getElementById('resetMathGame');
            
            function generateProblem() {
                const operations = ['+', '-', '*'];
                const operation = operations[Math.floor(Math.random() * operations.length)];
                
                let num1, num2, answer;
                
                switch(operation) {
                    case '+':
                        num1 = Math.floor(Math.random() * 50) + 1;
                        num2 = Math.floor(Math.random() * 50) + 1;
                        answer = num1 + num2;
                        break;
                    case '-':
                        num1 = Math.floor(Math.random() * 50) + 1;
                        num2 = Math.floor(Math.random() * num1) + 1;
                        answer = num1 - num2;
                        break;
                    case '*':
                        num1 = Math.floor(Math.random() * 12) + 1;
                        num2 = Math.floor(Math.random() * 12) + 1;
                        answer = num1 * num2;
                        break;
                }
                
                currentProblem = {
                    num1,
                    num2,
                    operation,
                    answer
                };
                
                mathProblemDisplay.textContent = `${num1} ${operation} ${num2} = ?`;
            }
            
            function startGame() {
                score = 0;
                timeLeft = 60;
                
                scoreDisplay.textContent = score;
                timeDisplay.textContent = timeLeft;
                
                startButton.disabled = true;
                mathAnswerInput.disabled = false;
                submitButton.disabled = false;
                message.textContent = 'Resuelve el problema matemático';
                
                if (gameInterval) clearInterval(gameInterval);
                gameInterval = setInterval(updateTimer, 1000);
                
                generateProblem();
                mathAnswerInput.value = '';
                mathAnswerInput.focus();
            }
            
            function resetGame() {
                if (gameInterval) clearInterval(gameInterval);
                
                score = 0;
                timeLeft = 60;
                
                scoreDisplay.textContent = score;
                timeDisplay.textContent = timeLeft;
                
                mathProblemDisplay.textContent = '';
                mathAnswerInput.value = '';
                
                message.textContent = 'Presiona "Comenzar" para jugar';
                startButton.disabled = false;
                mathAnswerInput.disabled = true;
                submitButton.disabled = true;
            }
            
            function updateTimer() {
                timeLeft--;
                timeDisplay.textContent = timeLeft;
                
                if (timeLeft <= 0) {
                    clearInterval(gameInterval);
                    message.textContent = `¡Tiempo terminado! Tu puntuación final es: ${score}`;
                    startButton.disabled = false;
                    mathAnswerInput.disabled = true;
                    submitButton.disabled = true;
                }
            }
            
            function checkAnswer() {
                if (timeLeft <= 0) return;
                
                const userAnswer = parseInt(mathAnswerInput.value);
                
                if (isNaN(userAnswer)) {
                    message.textContent = 'Por favor, ingresa un número válido';
                    return;
                }
                
                if (userAnswer === currentProblem.answer) {
                    score++;
                    scoreDisplay.textContent = score;
                    message.textContent = '¡Correcto!';
                } else {
                    message.textContent = `Incorrecto. La respuesta correcta es: ${currentProblem.answer}`;
                }
                
                generateProblem();
                mathAnswerInput.value = '';
                mathAnswerInput.focus();
            }
            
            startButton.addEventListener('click', startGame);
            resetButton.addEventListener('click', resetGame);
            submitButton.addEventListener('click', checkAnswer);
            mathAnswerInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    checkAnswer();
                }
            });
            
            // Inicializar el juego
            resetGame();
        }

        // Juego 18: Juego de Nave Espacial (simplificado)
        function initSpaceGame(container) {
            const gameHTML = `
                <div class="game-stats">
                    <div>Puntuación: <span id="spaceScore">0</span></div>
                    <div>Vidas: <span id="spaceLives">3</span></div>
                </div>
                <canvas id="spaceCanvas" width="400" height="500" class="game-canvas"></canvas>
                <div class="game-controls">
                    <button id="startSpaceGame">Comenzar</button>
                    <button id="resetSpaceGame">Reiniciar</button>
                </div>
                <div class="game-message" id="message">Usa las flechas para mover la nave y la barra espaciadora para disparar</div>
            `;
            
            container.innerHTML += gameHTML;
            
            const canvas = document.getElementById('spaceCanvas');
            const ctx = canvas.getContext('2d');
            const scoreDisplay = document.getElementById('spaceScore');
            const livesDisplay = document.getElementById('spaceLives');
            const message = document.getElementById('message');
            const startButton = document.getElementById('startSpaceGame');
            const resetButton = document.getElementById('resetSpaceGame');
            
            let player = {
                x: canvas.width / 2 - 15,
                y: canvas.height - 50,
                width: 30,
                height: 30,
                speed: 5
            };
            
            let bullets = [];
            let enemies = [];
            let score = 0;
            let lives = 3;
            let gameInterval;
            let enemySpawnRate = 1000; // ms
            let lastEnemySpawn = 0;
            
            function drawPlayer() {
                ctx.fillStyle = '#3498db';
                ctx.fillRect(player.x, player.y, player.width, player.height);
                
                // Dibujar la punta de la nave
                ctx.fillStyle = '#2980b9';
                ctx.beginPath();
                ctx.moveTo(player.x + player.width / 2, player.y - 10);
                ctx.lineTo(player.x, player.y);
                ctx.lineTo(player.x + player.width, player.y);
                ctx.closePath();
                ctx.fill();
            }
            
            function drawBullets() {
                ctx.fillStyle = '#f1c40f';
                bullets.forEach(bullet => {
                    ctx.fillRect(bullet.x, bullet.y, bullet.width, bullet.height);
                });
            }
            
            function drawEnemies() {
                ctx.fillStyle = '#e74c3c';
                enemies.forEach(enemy => {
                    ctx.fillRect(enemy.x, enemy.y, enemy.width, enemy.height);
                });
            }
            
            function updateBullets() {
                // Mover balas
                bullets.forEach((bullet, index) => {
                    bullet.y -= bullet.speed;
                    
                    // Eliminar balas que salen de la pantalla
                    if (bullet.y < 0) {
                        bullets.splice(index, 1);
                    }
                });
            }
            
            function updateEnemies() {
                // Mover enemigos
                enemies.forEach((enemy, index) => {
                    enemy.y += enemy.speed;
                    
                    // Eliminar enemigos que salen de la pantalla
                    if (enemy.y > canvas.height) {
                        enemies.splice(index, 1);
                        lives--;
                        livesDisplay.textContent = lives;
                        
                        if (lives <= 0) {
                            gameOver();
                        }
                    }
                });
                
                // Generar nuevos enemigos
                const now = Date.now();
                if (now - lastEnemySpawn > enemySpawnRate) {
                    spawnEnemy();
                    lastEnemySpawn = now;
                    
                    // Aumentar la dificultad
                    if (score > 0 && score % 10 === 0) {
                        enemySpawnRate = Math.max(200, enemySpawnRate - 50);
                    }
                }
            }
            
            function spawnEnemy() {
                const enemy = {
                    x: Math.random() * (canvas.width - 30),
                    y: 0,
                    width: 30,
                    height: 30,
                    speed: 2 + Math.random() * 2
                };
                enemies.push(enemy);
            }
            
            function checkCollisions() {
                // Verificar colisiones entre balas y enemigos
                bullets.forEach((bullet, bulletIndex) => {
                    enemies.forEach((enemy, enemyIndex) => {
                        if (
                            bullet.x < enemy.x + enemy.width &&
                            bullet.x + bullet.width > enemy.x &&
                            bullet.y < enemy.y + enemy.height &&
                            bullet.y + bullet.height > enemy.y
                        ) {
                            // Colisión detectada
                            bullets.splice(bulletIndex, 1);
                            enemies.splice(enemyIndex, 1);
                            score++;
                            scoreDisplay.textContent = score;
                        }
                    });
                });
                
                // Verificar colisiones entre jugador y enemigos
                enemies.forEach((enemy, index) => {
                    if (
                        player.x < enemy.x + enemy.width &&
                        player.x + player.width > enemy.x &&
                        player.y < enemy.y + enemy.height &&
                        player.y + player.height > enemy.y
                    ) {
                        // Colisión detectada
                        enemies.splice(index, 1);
                        lives--;
                        livesDisplay.textContent = lives;
                        
                        if (lives <= 0) {
                            gameOver();
                        }
                    }
                });
            }
            
            function gameLoop() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                updateBullets();
                updateEnemies();
                checkCollisions();
                
                drawPlayer();
                drawBullets();
                drawEnemies();
            }
            
            function gameOver() {
                clearInterval(gameInterval);
                message.textContent = `¡Game Over! Tu puntuación final es: ${score}`;
                startButton.disabled = false;
            }
            
            function startGame() {
                if (gameInterval) clearInterval(gameInterval);
                
                // Reiniciar el juego
                player.x = canvas.width / 2 - 15;
                player.y = canvas.height - 50;
                bullets = [];
                enemies = [];
                score = 0;
                lives = 3;
                enemySpawnRate = 1000;
                lastEnemySpawn = Date.now();
                
                scoreDisplay.textContent = score;
                livesDisplay.textContent = lives;
                
                gameInterval = setInterval(gameLoop, 1000 / 60); // 60 FPS
                message.textContent = '¡Juego en marcha! Usa las flechas para mover la nave y la barra espaciadora para disparar';
                startButton.disabled = true;
            }
            
            function resetGame() {
                if (gameInterval) clearInterval(gameInterval);
                
                player.x = canvas.width / 2 - 15;
                player.y = canvas.height - 50;
                bullets = [];
                enemies = [];
                score = 0;
                lives = 3;
                enemySpawnRate = 1000;
                
                scoreDisplay.textContent = score;
                livesDisplay.textContent = lives;
                
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                drawPlayer();
                
                message.textContent = 'Usa las flechas para mover la nave y la barra espaciadora para disparar';
                startButton.disabled = false;
            }
            
            // Controles del teclado
            document.addEventListener('keydown', (e) => {
                if (!gameInterval) return;
                
                switch(e.key) {
                    case 'ArrowLeft':
                        player.x = Math.max(0, player.x - player.speed);
                        break;
                    case 'ArrowRight':
                        player.x = Math.min(canvas.width - player.width, player.x + player.speed);
                        break;
                    case ' ':
                        // Disparar
                        bullets.push({
                            x: player.x + player.width / 2 - 2.5,
                            y: player.y,
                            width: 5,
                            height: 10,
                            speed: 7
                        });
                        break;
                }
            });
            
            startButton.addEventListener('click', startGame);
            resetButton.addEventListener('click', resetGame);
            
            // Dibujar el jugador inicial
            drawPlayer();
        }

        // Juego 19: Juego de Carreras (simplificado)
        function initRacingGame(container) {
            const gameHTML = `
                <div class="game-stats">
                    <div>Puntuación: <span id="racingScore">0</span></div>
                    <div>Vidas: <span id="racingLives">3</span></div>
                </div>
                <canvas id="racingCanvas" width="300" height="500" class="game-canvas"></canvas>
                <div class="game-controls">
                    <button id="startRacingGame">Comenzar</button>
                    <button id="resetRacingGame">Reiniciar</button>
                </div>
                <div class="game-message" id="message">Usa las flechas izquierda y derecha para esquivar los obstáculos</div>
            `;
            
            container.innerHTML += gameHTML;
            
            const canvas = document.getElementById('racingCanvas');
            const ctx = canvas.getContext('2d');
            const scoreDisplay = document.getElementById('racingScore');
            const livesDisplay = document.getElementById('racingLives');
            const message = document.getElementById('message');
            const startButton = document.getElementById('startRacingGame');
            const resetButton = document.getElementById('resetRacingGame');
            
            let player = {
                x: canvas.width / 2 - 15,
                y: canvas.height - 50,
                width: 30,
                height: 50,
                speed: 5
            };
            
            let obstacles = [];
            let score = 0;
            let lives = 3;
            let gameInterval;
            let obstacleSpawnRate = 1000; // ms
            let lastObstacleSpawn = 0;
            let roadOffset = 0;
            
            function drawRoad() {
                // Dibujar la carretera
                ctx.fillStyle = '#34495e';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                
                // Dibujar las líneas de la carretera
                ctx.fillStyle = '#f1c40f';
                for (let y = roadOffset % 40; y < canvas.height; y += 40) {
                    ctx.fillRect(canvas.width / 2 - 5, y, 10, 20);
                }
                
                roadOffset += 5;
            }
            
            function drawPlayer() {
                ctx.fillStyle = '#3498db';
                ctx.fillRect(player.x, player.y, player.width, player.height);
                
                // Dibujar detalles del coche
                ctx.fillStyle = '#2980b9';
                ctx.fillRect(player.x, player.y, player.width, 10); // Techo
                ctx.fillRect(player.x, player.y + player.height - 10, player.width, 10); // Parachoques
            }
            
            function drawObstacles() {
                ctx.fillStyle = '#e74c3c';
                obstacles.forEach(obstacle => {
                    ctx.fillRect(obstacle.x, obstacle.y, obstacle.width, obstacle.height);
                });
            }
            
            function updateObstacles() {
                // Mover obstáculos
                obstacles.forEach((obstacle, index) => {
                    obstacle.y += obstacle.speed;
                    
                    // Eliminar obstáculos que salen de la pantalla
                    if (obstacle.y > canvas.height) {
                        obstacles.splice(index, 1);
                        score++;
                        scoreDisplay.textContent = score;
                        
                        // Aumentar la dificultad
                        if (score > 0 && score % 5 === 0) {
                            obstacleSpawnRate = Math.max(300, obstacleSpawnRate - 50);
                        }
                    }
                });
                
                // Generar nuevos obstáculos
                const now = Date.now();
                if (now - lastObstacleSpawn > obstacleSpawnRate) {
                    spawnObstacle();
                    lastObstacleSpawn = now;
                }
            }
            
            function spawnObstacle() {
                const obstacle = {
                    x: Math.random() * (canvas.width - 30),
                    y: 0,
                    width: 30,
                    height: 30,
                    speed: 3 + Math.random() * 2
                };
                obstacles.push(obstacle);
            }
            
            function checkCollisions() {
                // Verificar colisiones entre jugador y obstáculos
                obstacles.forEach((obstacle, index) => {
                    if (
                        player.x < obstacle.x + obstacle.width &&
                        player.x + player.width > obstacle.x &&
                        player.y < obstacle.y + obstacle.height &&
                        player.y + player.height > obstacle.y
                    ) {
                        // Colisión detectada
                        obstacles.splice(index, 1);
                        lives--;
                        livesDisplay.textContent = lives;
                        
                        if (lives <= 0) {
                            gameOver();
                        }
                    }
                });
            }
            
            function gameLoop() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                drawRoad();
                updateObstacles();
                checkCollisions();
                
                drawPlayer();
                drawObstacles();
            }
            
            function gameOver() {
                clearInterval(gameInterval);
                message.textContent = `¡Game Over! Tu puntuación final es: ${score}`;
                startButton.disabled = false;
            }
            
            function startGame() {
                if (gameInterval) clearInterval(gameInterval);
                
                // Reiniciar el juego
                player.x = canvas.width / 2 - 15;
                player.y = canvas.height - 50;
                obstacles = [];
                score = 0;
                lives = 3;
                obstacleSpawnRate = 1000;
                lastObstacleSpawn = Date.now();
                roadOffset = 0;
                
                scoreDisplay.textContent = score;
                livesDisplay.textContent = lives;
                
                gameInterval = setInterval(gameLoop, 1000 / 60); // 60 FPS
                message.textContent = '¡Juego en marcha! Usa las flechas para esquivar los obstáculos';
                startButton.disabled = true;
            }
            
            function resetGame() {
                if (gameInterval) clearInterval(gameInterval);
                
                player.x = canvas.width / 2 - 15;
                player.y = canvas.height - 50;
                obstacles = [];
                score = 0;
                lives = 3;
                obstacleSpawnRate = 1000;
                roadOffset = 0;
                
                scoreDisplay.textContent = score;
                livesDisplay.textContent = lives;
                
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                drawRoad();
                drawPlayer();
                
                message.textContent = 'Usa las flechas izquierda y derecha para esquivar los obstáculos';
                startButton.disabled = false;
            }
            
            // Controles del teclado
            document.addEventListener('keydown', (e) => {
                if (!gameInterval) return;
                
                switch(e.key) {
                    case 'ArrowLeft':
                        player.x = Math.max(0, player.x - player.speed);
                        break;
                    case 'ArrowRight':
                        player.x = Math.min(canvas.width - player.width, player.x + player.speed);
                        break;
                }
            });
            
            startButton.addEventListener('click', startGame);
            resetButton.addEventListener('click', resetGame);
            
            // Dibujar el jugador inicial
            drawRoad();
            drawPlayer();
        }

        // Juego 20: Juego de Pesca
        function initFishingGame(container) {
            const gameHTML = `
                <div class="game-stats">
                    <div>Puntuación: <span id="fishingScore">0</span></div>
                    <div>Tiempo: <span id="fishingTime">60</span>s</div>
                </div>
                <canvas id="fishingCanvas" width="400" height="400" class="game-canvas"></canvas>
                <div class="game-message" id="message">Haz clic en los peces para atraparlos</div>
                <button id="startFishingGame">Comenzar</button>
                <button id="resetFishingGame">Reiniciar</button>
            `;
            
            container.innerHTML += gameHTML;
            
            const canvas = document.getElementById('fishingCanvas');
            const ctx = canvas.getContext('2d');
            const scoreDisplay = document.getElementById('fishingScore');
            const timeDisplay = document.getElementById('fishingTime');
            const message = document.getElementById('message');
            const startButton = document.getElementById('startFishingGame');
            const resetButton = document.getElementById('resetFishingGame');
            
            let fishes = [];
            let score = 0;
            let timeLeft = 60;
            let gameInterval;
            let fishSpawnRate = 1000; // ms
            let lastFishSpawn = 0;
            
            function drawWater() {
                // Dibujar el agua
                ctx.fillStyle = '#3498db';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                
                // Dibujar burbujas
                ctx.fillStyle = 'rgba(255, 255, 255, 0.5)';
                for (let i = 0; i < 10; i++) {
                    const x = Math.random() * canvas.width;
                    const y = Math.random() * canvas.height;
                    const radius = Math.random() * 5 + 2;
                    ctx.beginPath();
                    ctx.arc(x, y, radius, 0, Math.PI * 2);
                    ctx.fill();
                }
            }
            
            function drawFishes() {
                fishes.forEach(fish => {
                    ctx.fillStyle = fish.color;
                    ctx.beginPath();
                    ctx.ellipse(fish.x, fish.y, fish.width / 2, fish.height / 2, 0, 0, Math.PI * 2);
                    ctx.fill();
                    
                    // Dibujar la cola
                    ctx.beginPath();
                    ctx.moveTo(fish.x - fish.width / 2, fish.y);
                    ctx.lineTo(fish.x - fish.width, fish.y - fish.height / 2);
                    ctx.lineTo(fish.x - fish.width, fish.y + fish.height / 2);
                    ctx.closePath();
                    ctx.fill();
                    
                    // Dibujar el ojo
                    ctx.fillStyle = 'white';
                    ctx.beginPath();
                    ctx.arc(fish.x + fish.width / 4, fish.y - fish.height / 4, 2, 0, Math.PI * 2);
                    ctx.fill();
                });
            }
            
            function updateFishes() {
                // Mover peces
                fishes.forEach((fish, index) => {
                    fish.x += fish.speed;
                    
                    // Eliminar peces que salen de la pantalla
                    if (fish.x > canvas.width + fish.width) {
                        fishes.splice(index, 1);
                    }
                });
                
                // Generar nuevos peces
                const now = Date.now();
                if (now - lastFishSpawn > fishSpawnRate) {
                    spawnFish();
                    lastFishSpawn = now;
                    
                    // Aumentar la dificultad
                    if (score > 0 && score % 5 === 0) {
                        fishSpawnRate = Math.max(300, fishSpawnRate - 50);
                    }
                }
            }
            
            function spawnFish() {
                const fishTypes = [
                    { color: '#e74c3c', points: 1, speed: 1 },
                    { color: '#f1c40f', points: 2, speed: 2 },
                    { color: '#9b59b6', points: 3, speed: 3 }
                ];
                
                const fishType = fishTypes[Math.floor(Math.random() * fishTypes.length)];
                
                const fish = {
                    x: -30,
                    y: Math.random() * (canvas.height - 30) + 15,
                    width: 30,
                    height: 15,
                    color: fishType.color,
                    points: fishType.points,
                    speed: fishType.speed
                };
                
                fishes.push(fish);
            }
            
            function checkClick(x, y) {
                fishes.forEach((fish, index) => {
                    const distance = Math.sqrt((x - fish.x) ** 2 + (y - fish.y) ** 2);
                    if (distance < fish.width / 2) {
                        // Pez atrapado
                        score += fish.points;
                        scoreDisplay.textContent = score;
                        fishes.splice(index, 1);
                    }
                });
            }
            
            function updateTimer() {
                timeLeft--;
                timeDisplay.textContent = timeLeft;
                
                if (timeLeft <= 0) {
                    clearInterval(gameInterval);
                    message.textContent = `¡Tiempo terminado! Tu puntuación final es: ${score}`;
                    startButton.disabled = false;
                }
            }
            
            function gameLoop() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                drawWater();
                updateFishes();
                drawFishes();
            }
            
            function startGame() {
                if (gameInterval) clearInterval(gameInterval);
                
                // Reiniciar el juego
                fishes = [];
                score = 0;
                timeLeft = 60;
                fishSpawnRate = 1000;
                lastFishSpawn = Date.now();
                
                scoreDisplay.textContent = score;
                timeDisplay.textContent = timeLeft;
                
                gameInterval = setInterval(gameLoop, 1000 / 60); // 60 FPS
                const timerInterval = setInterval(updateTimer, 1000);
                
                message.textContent = '¡Juego en marcha! Haz clic en los peces para atraparlos';
                startButton.disabled = true;
                
                // Detener el juego cuando el tiempo se acabe
                setTimeout(() => {
                    clearInterval(gameInterval);
                    clearInterval(timerInterval);
                }, 60000);
            }
            
            function resetGame() {
                if (gameInterval) clearInterval(gameInterval);
                
                fishes = [];
                score = 0;
                timeLeft = 60;
                fishSpawnRate = 1000;
                
                scoreDisplay.textContent = score;
                timeDisplay.textContent = timeLeft;
                
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                drawWater();
                
                message.textContent = 'Haz clic en los peces para atraparlos';
                startButton.disabled = false;
            }
            
            // Detectar clics en el canvas
            canvas.addEventListener('click', (e) => {
                if (timeLeft <= 0) return;
                
                const rect = canvas.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                checkClick(x, y);
            });
            
            startButton.addEventListener('click', startGame);
            resetButton.addEventListener('click', resetGame);
            
            // Dibujar el agua inicial
            drawWater();
        }

        // Inicializar la lista de juegos cuando se carga la página
        window.addEventListener('DOMContentLoaded', function() {
            initGamesList();
            
            // Inicializar badges y logout
            initializeBadges();
            initializeLogout();
        });

        // Función para inicializar los badges
        async function initializeBadges() {
            try {
                // Cargar badge de perfil (notificaciones)
                const notificationResponse = await fetch('<?= base_url('user/notifications') ?>?limit=1');
                if (notificationResponse.ok) {
                    const notificationData = await notificationResponse.json();
                    const profileBadge = document.getElementById('profile-notification-badge');
                    
                    if (profileBadge && notificationData.unread_count > 0) {
                        profileBadge.textContent = notificationData.unread_count > 99 ? '99+' : notificationData.unread_count;
                        profileBadge.classList.remove('hidden');
                    }
                }
            } catch (error) {
                console.error('Error cargando badges:', error);
            }
        }

        // Función para inicializar el logout con SweetAlert
        function initializeLogout() {
            const logoutBtn = document.getElementById('btn-logout');
            
            if (logoutBtn) {
                logoutBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: 'Cerrando sesión...',
                        text: 'Estamos finalizando tu sesión.',
                        icon: 'success',
                        background: '#FFFFFF', // Azul claro
                        color: '#1e3a8a',      // Texto azul oscuro
                        iconColor: '#2563eb',  // Ícono azul
                        showConfirmButton: false,
                        timer: 2000,
                        customClass: {
                            popup: 'rounded-xl shadow-lg border border-blue-200',
                        },
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp'
                        }
                    }).then(() => {
                        // Redirigir al logout después de la animación
                        window.location.href = '<?= base_url('logout') ?>';
                    });
                });
            }
        }
    </script>

    <!-- Enhanced Footer -->
    <footer class="bg-primary-900 text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <span class="text-2xl font-bold">Menu<span class="text-accent-400">Hub</span></span>
                    </div>
                    <p class="text-gray-400">
                        Tu plataforma de confianza para ordenar comida de los mejores locales.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-6">Informacion</h4>
                    <ul class="space-y-4">
                        <li><a href="<?= base_url('locales') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300">Sobre Nosotros</a></li>
                        <li>
                        <a href="https://wa.me/573006518829" target="_blank" class="text-gray-400 hover:text-accent-400 transition duration-300">
                                Whatsapp
                                </a>
                                </li>

                        <li><a href="<?= base_url('instructivo') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300">¿Como pedir?</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-6">Servicios</h4>
                    <ul class="space-y-4">
                        <li><a href="<?= base_url('carrito') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300">Pedidos Online</a></li>
                        <li><a href="<?= base_url('productos') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300">Vista de productos</a></li>
                        <li><a href="<?= base_url('resenas') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300">Testimonios o reseñas</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-6">Juegos</h4>
                    <ul class="space-y-4">
                 <li><a href="<?= base_url('juegos/1') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300">Top 20 <br> Juegos</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-primary-800 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm">
                        &copy; 2025 MenuHub. Todos los derechos reservados.
                    </p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>