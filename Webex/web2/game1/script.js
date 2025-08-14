   // DOM elements
        const bunny = document.getElementById('bunny');
        const gameContainer = document.getElementById('game-container');
        const startBtn = document.getElementById('start-btn');
        const scoreElement = document.getElementById('score');
        const timeElement = document.getElementById('time');
        const gameOverElement = document.getElementById('game-over');
        const finalScoreElement = document.getElementById('final-score');
        const levelUpMessageElement = document.getElementById('level-up-message');
        const nightToggle = document.getElementById('night-toggle');
        const mainMenu = document.getElementById('main-menu');
        const gameScreen = document.getElementById('game-screen');
        const playBtn = document.getElementById('play-btn');
        const menuBtn = document.getElementById('menu-btn');
        const levelProgressBar = document.getElementById('level-progress');
        const highestScoreElement = document.getElementById('highest-score');
        const levelSelectBtns = document.querySelectorAll('.level-select-btn');
        const levelBtns = document.querySelectorAll('.level-btn');
        
        // Game variables
        let score = 0;
        let timeLeft = 30;
        let gameRunning = false;
        let gameInterval;
        let moveTimeout;
        let currentLevel = 1;
        let isNightMode = false;
        
        // Level settings
        const levelSettings = {
            1: { moveSpeed: 1500, scoreMultiplier: 1, bunnySpeed: 1, timeLimit: 60 },
            2: { moveSpeed: 1300, scoreMultiplier: 2, bunnySpeed: 1.5, timeLimit: 45 },
            3: { moveSpeed: 1000, scoreMultiplier: 3, bunnySpeed: 1.6, timeLimit: 30 }
        };
        
        // Player progress data
        let playerData = {
            highestScore: 0,
            levelProgress: {
                1: 0,
                2: 0,
                3: 0
            },
            unlockedLevels: [1]
        };
        
        // Load player data from localStorage if available
        function loadPlayerData() {
            const savedData = localStorage.getItem('bunnyGameData');
            if (savedData) {
                playerData = JSON.parse(savedData);
                updateProgressUI();
            }
        }
        
        // Save player data to localStorage
        function savePlayerData() {
            localStorage.setItem('bunnyGameData', JSON.stringify(playerData));
        }
        
        // Update UI elements based on player progress
        function updateProgressUI() {
            highestScoreElement.textContent = playerData.highestScore;
            
            // Update level progress bar
            const levelProgress = playerData.levelProgress[currentLevel];
            levelProgressBar.style.width = `${levelProgress}%`;
            
            // Update unlocked levels
            levelSelectBtns.forEach(btn => {
                const level = parseInt(btn.dataset.level);
                if (playerData.unlockedLevels.includes(level)) {
                    btn.disabled = false;
                    btn.style.opacity = 1;
                } else {
                    btn.disabled = true;
                    btn.style.opacity = 0.5;
                }
            });
            
            levelBtns.forEach(btn => {
                const level = parseInt(btn.dataset.level);
                if (playerData.unlockedLevels.includes(level)) {
                    btn.disabled = false;
                    btn.style.opacity = 1;
                } else {
                    btn.disabled = true;
                    btn.style.opacity = 0.5;
                }
                
                // Highlight active level
                if (level === currentLevel) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
        }
        
        // Create stars for night mode
        function createStars() {
            for (let i = 0; i < 50; i++) {
                const star = document.createElement('div');
                star.classList.add('stars');
                star.style.left = `${Math.random() * 100}%`;
                star.style.top = `${Math.random() * 80}%`;
                star.style.animationDelay = `${Math.random() * 2}s`;
                gameContainer.appendChild(star);
            }
        }
        
        // Move bunny to a random position
        function moveBunny() {
            const containerWidth = gameContainer.clientWidth;
            const containerHeight = gameContainer.clientHeight;
            const bunnyWidth = bunny.clientWidth;
            const bunnyHeight = bunny.clientHeight;
            
            const maxX = containerWidth - bunnyWidth;
            const maxY = containerHeight - bunnyHeight - 40;  // 40px for grass
            
            const newX = Math.floor(Math.random() * maxX);
            const newY = Math.floor(Math.random() * maxY);
            
            bunny.style.left = `${newX}px`;
            bunny.style.top = `${newY}px`;
            
            if (gameRunning) {
                const moveSpeed = levelSettings[currentLevel].moveSpeed / levelSettings[currentLevel].bunnySpeed;
                moveTimeout = setTimeout(moveBunny, moveSpeed);
            }
        }
        
        // Handle bunny click
        function catchBunny() {
            if (!gameRunning) return;
            
            score += 1 * levelSettings[currentLevel].scoreMultiplier;
            scoreElement.textContent = score;
            
            // Create carrot animation
            const carrot = document.createElement('div');
            carrot.classList.add('carrot');
            carrot.style.left = `${parseInt(bunny.style.left) + 40}px`;
            carrot.style.top = `${parseInt(bunny.style.top) + 40}px`;
            carrot.innerHTML = '🥕';
            carrot.style.animation = 'pop 0.5s forwards';
            carrot.style.opacity = 1;
            gameContainer.appendChild(carrot);
            
            setTimeout(() => {
                carrot.style.opacity = 0;
                setTimeout(() => {
                    gameContainer.removeChild(carrot);
                }, 500);
            }, 500);
            
            // Move bunny immediately
            clearTimeout(moveTimeout);
            moveBunny();
        }
        
        // Start the game
        function startGame() {
            if (gameRunning) return;
            
            score = 0;
            scoreElement.textContent = score;
            timeLeft = levelSettings[currentLevel].timeLimit;
            timeElement.textContent = timeLeft;
            gameRunning = true;
            gameOverElement.style.visibility = 'hidden';
            startBtn.textContent = 'Game Running';
            startBtn.disabled = true;
            
            // Start the game loop
            moveBunny();
            gameInterval = setInterval(() => {
                timeLeft--;
                timeElement.textContent = timeLeft;
                
                if (timeLeft <= 0) {
                    endGame();
                }
            }, 1000);
        }
        
        // End the game
        function endGame() {
            gameRunning = false;
            clearInterval(gameInterval);
            clearTimeout(moveTimeout);
            startBtn.textContent = 'Start Game';
            startBtn.disabled = false;
            
            // Update player data
            if (score > playerData.highestScore) {
                playerData.highestScore = score;
            }
            
            // Calculate level progress
            const levelThresholds = {
                1: 10,  // Need 10 points to reach 100% on level 1
                2: 20,  // Need 20 points to reach 100% on level 2
                3: 30   // Need 30 points to reach 100% on level 3
            };
            
            const threshold = levelThresholds[currentLevel];
            const progress = Math.min(Math.floor((score / threshold) * 100), 100);
            
            if (progress > playerData.levelProgress[currentLevel]) {
                playerData.levelProgress[currentLevel] = progress;
            }
            
            // Check for level unlock
            if (currentLevel < 3 && playerData.levelProgress[currentLevel] >= 100) {
                const nextLevel = currentLevel + 1;
                if (!playerData.unlockedLevels.includes(nextLevel)) {
                    playerData.unlockedLevels.push(nextLevel);
                    levelUpMessageElement.textContent = `Level ${nextLevel} unlocked!`;
                } else {
                    levelUpMessageElement.textContent = `${playerData.levelProgress[currentLevel]}% complete`;
                }
            } else {
                levelUpMessageElement.textContent = `${playerData.levelProgress[currentLevel]}% complete`;
            }
            
            // Save player data
            savePlayerData();
            updateProgressUI();
            
            // Show game over screen
            finalScoreElement.textContent = score;
            gameOverElement.style.visibility = 'visible';
        }
        
        // Toggle night mode
        function toggleNightMode() {
            isNightMode = !isNightMode;
            document.body.classList.toggle('night-mode', isNightMode);
        }
        
        // Change level
        function changeLevel(level) {
            if (!playerData.unlockedLevels.includes(level)) return;
            
            currentLevel = level;
            updateProgressUI();
            
            if (gameRunning) {
                endGame();
            }
            
            timeLeft = levelSettings[currentLevel].timeLimit;
            timeElement.textContent = timeLeft;
        }
        
        // Initialize game
        function initGame() {
            // Hide the bunny initially
            bunny.style.display = 'none';
            
            // Create stars for night mode
            createStars();
            
            // Load player data
            loadPlayerData();
            
            // Add event listeners
            bunny.addEventListener('click', catchBunny);
            startBtn.addEventListener('click', startGame);
            nightToggle.addEventListener('click', toggleNightMode);
            
            // Main menu buttons
            playBtn.addEventListener('click', () => {
                mainMenu.classList.add('hidden');
                gameScreen.classList.remove('hidden');
            });
            
            menuBtn.addEventListener('click', () => {
                gameScreen.classList.add('hidden');
                mainMenu.classList.remove('hidden');
                
                if (gameRunning) {
                    endGame();
                }
            });
            
            // Level buttons
            levelSelectBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const level = parseInt(btn.dataset.level);
                    
                    // Remove active class from all buttons
                    levelSelectBtns.forEach(b => b.classList.remove('active'));
                    
                    // Add active class to clicked button
                    btn.classList.add('active');
                    
                    changeLevel(level);
                });
            });
            
            levelBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const level = parseInt(btn.dataset.level);
                    changeLevel(level);
                    
                    // Remove active class from all buttons
                    levelBtns.forEach(b => b.classList.remove('active'));
                    
                    // Add active class to clicked button
                    btn.classList.add('active');
                });
            });
            
            // Show the bunny once the game is fully initialized
            setTimeout(() => {
                bunny.style.display = 'block';
            }, 500);
        }
        
        // Initialize the game when the page loads
        window.addEventListener('load', initGame);