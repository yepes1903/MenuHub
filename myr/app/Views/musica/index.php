<!DOCTYPE html>
<html lang="es">
<head>
    <title><?= esc($title) ?></title>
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

        .music-card {
            transition: all 0.3s ease;
        }
        
        .music-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .player-controls {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }

        .progress-bar {
            background: linear-gradient(90deg, #3b82f6 0%, #60a5fa 100%);
        }

        .volume-slider {
            background: linear-gradient(90deg, #3b82f6 0%, #60a5fa 100%);
        }

        .search-results {
            max-height: 400px;
            overflow-y: auto;
        }

        .search-results::-webkit-scrollbar {
            width: 6px;
        }

        .search-results::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .search-results::-webkit-scrollbar-thumb {
            background: #3b82f6;
            border-radius: 3px;
        }

        .search-results::-webkit-scrollbar-thumb:hover {
            background: #2563eb;
        }
    </style>
    <link rel="stylesheet" href="<?= base_url('css/navbar.css') ?>">
</head>

<body class="bg-gray-50 dark:bg-gray-900">
    <!-- Navbar -->
    <nav class="site-navbar bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="nav-wrapper flex justify-between h-20">
                <div class="flex items-center">
                    <a href="<?= base_url('quemas') ?>" class="flex items-center space-x-3">
                        <i class="fas fa-arrow-left text-accent-600 text-xl"></i>
                        <span class="text-xl font-bold text-primary-800 dark:text-white">
                            <i class="fas fa-music mr-2"></i>Reproductor de Música
                        </span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <button id="theme-toggle" class="p-2 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                        <i class="fas fa-moon dark:hidden"></i>
                        <i class="fas fa-sun hidden dark:inline"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="pt-20 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            
            <!-- Barra de Búsqueda -->
            <div class="mb-8" data-aos="fade-up">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1 relative">
                            <input type="text" id="search-input" placeholder="Buscar canciones, artistas o géneros..." 
                                   class="w-full px-4 py-3 pl-12 pr-4 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-500 focus:border-transparent text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400">
                            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        <button id="search-btn" class="px-6 py-3 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition-colors font-medium">
                            <i class="fas fa-search mr-2"></i>Buscar
                        </button>
                    </div>
                    
                    <!-- Filtros Rápidos -->
                    <div class="mt-4 flex flex-wrap gap-2">
                        <button class="filter-btn px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full hover:bg-accent-100 dark:hover:bg-accent-900 hover:text-accent-700 dark:hover:text-accent-300 transition-colors" data-filter="populares">
                            <i class="fas fa-fire mr-1"></i>Populares
                        </button>
                        <button class="filter-btn px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full hover:bg-accent-100 dark:hover:bg-accent-900 hover:text-accent-700 dark:hover:text-accent-300 transition-colors" data-filter="rock">
                            <i class="fas fa-guitar mr-1"></i>Rock
                        </button>
                        <button class="filter-btn px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full hover:bg-accent-100 dark:hover:bg-accent-900 hover:text-accent-700 dark:hover:text-accent-300 transition-colors" data-filter="electronic">
                            <i class="fas fa-music mr-1"></i>Electrónica
                        </button>
                        <button class="filter-btn px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full hover:bg-accent-100 dark:hover:bg-accent-900 hover:text-accent-700 dark:hover:text-accent-300 transition-colors" data-filter="jazz">
                            <i class="fas fa-saxophone mr-1"></i>Jazz
                        </button>
                        <button id="test-api-btn" class="px-4 py-2 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 rounded-full hover:bg-red-200 dark:hover:bg-red-800 transition-colors">
                            <i class="fas fa-bug mr-1"></i>Probar API
                        </button>
                    </div>
                </div>
            </div>

            <!-- Resultados de Búsqueda -->
            <div id="search-results" class="hidden" data-aos="fade-up">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4">
                        <i class="fas fa-list mr-2"></i>Resultados de Búsqueda
                    </h3>
                    <div id="results-container" class="search-results">
                        <!-- Los resultados se cargarán aquí dinámicamente -->
                    </div>
                </div>
            </div>

            <!-- Reproductor de Música -->
            <div class="fixed bottom-0 left-0 right-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 shadow-lg z-40" id="music-player">
                <div class="max-w-7xl mx-auto px-4 py-4">
                    <div class="flex items-center space-x-4">
                        <!-- Información de la canción -->
                        <div class="flex items-center space-x-3 flex-1 min-w-0">
                            <div class="w-12 h-12 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                                <i class="fas fa-music text-gray-500"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate" id="current-song-title">
                                    Selecciona una canción
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate" id="current-song-artist">
                                    Artista
                                </p>
                            </div>
                        </div>

                        <!-- Controles -->
                        <div class="flex items-center space-x-4">
                            <button id="prev-btn" class="p-2 text-gray-600 dark:text-gray-300 hover:text-accent-600 dark:hover:text-accent-400 transition-colors">
                                <i class="fas fa-step-backward"></i>
                            </button>
                            <button id="play-pause-btn" class="p-3 bg-accent-600 text-white rounded-full hover:bg-accent-700 transition-colors">
                                <i class="fas fa-play" id="play-icon"></i>
                            </button>
                            <button id="next-btn" class="p-2 text-gray-600 dark:text-gray-300 hover:text-accent-600 dark:hover:text-accent-400 transition-colors">
                                <i class="fas fa-step-forward"></i>
                            </button>
                        </div>

                        <!-- Barra de Progreso -->
                        <div class="flex-1 max-w-md">
                            <div class="flex items-center space-x-2">
                                <span class="text-xs text-gray-500 dark:text-gray-400" id="current-time">0:00</span>
                                <div class="flex-1 bg-gray-200 dark:bg-gray-700 rounded-full h-1">
                                    <div class="progress-bar h-1 rounded-full transition-all duration-300" id="progress-bar" style="width: 0%"></div>
                                </div>
                                <span class="text-xs text-gray-500 dark:text-gray-400" id="total-time">0:00</span>
                            </div>
                        </div>

                        <!-- Control de Volumen -->
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-volume-down text-gray-500 dark:text-gray-400"></i>
                            <input type="range" id="volume-slider" min="0" max="100" value="50" 
                                   class="w-20 h-1 bg-gray-200 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer">
                            <i class="fas fa-volume-up text-gray-500 dark:text-gray-400"></i>
                        </div>

                        <!-- Lista de Reproducción -->
                        <button id="playlist-btn" class="p-2 text-gray-600 dark:text-gray-300 hover:text-accent-600 dark:hover:text-accent-400 transition-colors">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Lista de Reproducción -->
            <div id="playlist-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
                <div class="flex items-center justify-center min-h-screen p-4">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-2xl w-full max-h-96 overflow-hidden">
                        <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                                <i class="fas fa-list mr-2"></i>Lista de Reproducción
                            </h3>
                            <button id="close-playlist" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div id="playlist-content" class="p-4 overflow-y-auto max-h-80">
                            <!-- La lista de reproducción se cargará aquí -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Elemento de Audio -->
            <audio id="audio-player" preload="none"></audio>
        </div>
    </div>

    <script>
        // Variables globales
        let currentPlaylist = [];
        let currentIndex = -1;
        let isPlaying = false;
        let currentSong = null;

        // Elementos del DOM
        const audioPlayer = document.getElementById('audio-player');
        const playPauseBtn = document.getElementById('play-pause-btn');
        const playIcon = document.getElementById('play-icon');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        const progressBar = document.getElementById('progress-bar');
        const currentTimeSpan = document.getElementById('current-time');
        const totalTimeSpan = document.getElementById('total-time');
        const volumeSlider = document.getElementById('volume-slider');
        const searchInput = document.getElementById('search-input');
        const searchBtn = document.getElementById('search-btn');
        const searchResults = document.getElementById('search-results');
        const resultsContainer = document.getElementById('results-container');
        const musicPlayer = document.getElementById('music-player');
        const playlistModal = document.getElementById('playlist-modal');
        const playlistBtn = document.getElementById('playlist-btn');
        const closePlaylist = document.getElementById('close-playlist');
        const playlistContent = document.getElementById('playlist-content');

        // Inicialización
        document.addEventListener('DOMContentLoaded', function() {
            initializeEventListeners();
            loadPopularSongs();
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
        });

        function initializeEventListeners() {
            // Controles del reproductor
            playPauseBtn.addEventListener('click', togglePlayPause);
            prevBtn.addEventListener('click', playPrevious);
            nextBtn.addEventListener('click', playNext);
            volumeSlider.addEventListener('input', setVolume);
            
            // Búsqueda
            searchBtn.addEventListener('click', performSearch);
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    performSearch();
                }
            });

            // Filtros
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const filter = this.dataset.filter;
                    applyFilter(filter);
                });
            });

            // Botón de prueba de API
            document.getElementById('test-api-btn').addEventListener('click', testAPI);

            // Lista de reproducción
            playlistBtn.addEventListener('click', showPlaylist);
            closePlaylist.addEventListener('click', hidePlaylist);

            // Eventos del audio
            audioPlayer.addEventListener('timeupdate', updateProgress);
            audioPlayer.addEventListener('ended', playNext);
            audioPlayer.addEventListener('loadedmetadata', updateDuration);

            // Tema oscuro
            document.getElementById('theme-toggle').addEventListener('click', toggleTheme);
        }

        async function loadPopularSongs() {
            try {
                showLoading();
                const response = await fetch('<?= base_url('musica/populares') ?>');
                const data = await response.json();
                
                if (data.success && data.data.length > 0) {
                    currentPlaylist = data.data;
                    updatePlaylistDisplay();
                } else {
                    showError('No se pudieron cargar las canciones populares');
                }
            } catch (error) {
                console.error('Error al cargar canciones populares:', error);
                showError('Error de conexión. Verifica tu internet.');
            }
        }

        async function performSearch() {
            const query = searchInput.value.trim();
            if (!query) return;

            try {
                showLoading();
                const response = await fetch(`<?= base_url('musica/buscar') ?>?q=${encodeURIComponent(query)}`);
                const data = await response.json();
                
                if (data.success) {
                    displaySearchResults(data.data);
                } else {
                    showError(data.message);
                }
            } catch (error) {
                console.error('Error en búsqueda:', error);
                showError('Error al buscar canciones');
            }
        }

        async function applyFilter(filter) {
            try {
                showLoading();
                let url;
                
                if (filter === 'populares') {
                    url = '<?= base_url('musica/populares') ?>';
                } else {
                    url = `<?= base_url('musica/genero') ?>/${filter}`;
                }
                
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success && data.data.length > 0) {
                    currentPlaylist = data.data;
                    updatePlaylistDisplay();
                    displaySearchResults(data.data);
                } else {
                    showError(`No se encontraron canciones de ${filter}`);
                }
            } catch (error) {
                console.error('Error al aplicar filtro:', error);
                showError('Error al cargar el género seleccionado');
            }
        }

        function displaySearchResults(songs) {
            resultsContainer.innerHTML = '';
            
            if (songs.length === 0) {
                resultsContainer.innerHTML = '<p class="text-gray-500 dark:text-gray-400 text-center py-8">No se encontraron canciones</p>';
                searchResults.classList.remove('hidden');
                return;
            }

            songs.forEach((song, index) => {
                const songElement = createSongElement(song, index);
                resultsContainer.appendChild(songElement);
            });

            searchResults.classList.remove('hidden');
        }

        function createSongElement(song, index) {
            const div = document.createElement('div');
            div.className = 'flex items-center space-x-4 p-3 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg cursor-pointer transition-colors';
            div.innerHTML = `
                <div class="w-12 h-12 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                    <i class="fas fa-music text-gray-500"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">${song.titulo}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">${song.artista}</p>
                </div>
                <div class="text-xs text-gray-500 dark:text-gray-400">
                    ${formatDuration(song.duracion)}
                </div>
                <button class="p-2 text-accent-600 hover:text-accent-700 transition-colors" onclick="playSong(${index})">
                    <i class="fas fa-play"></i>
                </button>
            `;
            return div;
        }

        function playSong(index) {
            if (currentPlaylist[index]) {
                currentIndex = index;
                currentSong = currentPlaylist[index];
                loadAndPlaySong(currentSong);
            }
        }

        function loadAndPlaySong(song) {
            if (!song.stream_url) {
                showError('Esta canción no está disponible para reproducción');
                return;
            }

            try {
                audioPlayer.src = song.stream_url;
                audioPlayer.load();
                
                // Intentar reproducir
                const playPromise = audioPlayer.play();
                
                if (playPromise !== undefined) {
                    playPromise.then(() => {
                        isPlaying = true;
                        updatePlayButton();
                        updateCurrentSongInfo(song);
                    }).catch(error => {
                        console.error('Error al reproducir:', error);
                        showError('No se puede reproducir esta canción. Puede estar bloqueada por el navegador.');
                    });
                }
            } catch (error) {
                console.error('Error al cargar la canción:', error);
                showError('Error al cargar la canción');
            }
        }

        function togglePlayPause() {
            if (isPlaying) {
                audioPlayer.pause();
                isPlaying = false;
            } else {
                audioPlayer.play();
                isPlaying = true;
            }
            updatePlayButton();
        }

        function playPrevious() {
            if (currentIndex > 0) {
                currentIndex--;
                playSong(currentIndex);
            }
        }

        function playNext() {
            if (currentIndex < currentPlaylist.length - 1) {
                currentIndex++;
                playSong(currentIndex);
            }
        }

        function updatePlayButton() {
            if (isPlaying) {
                playIcon.className = 'fas fa-pause';
            } else {
                playIcon.className = 'fas fa-play';
            }
        }

        function updateCurrentSongInfo(song) {
            document.getElementById('current-song-title').textContent = song.titulo;
            document.getElementById('current-song-artist').textContent = song.artista;
        }

        function updateProgress() {
            if (audioPlayer.duration) {
                const progress = (audioPlayer.currentTime / audioPlayer.duration) * 100;
                progressBar.style.width = progress + '%';
                currentTimeSpan.textContent = formatTime(audioPlayer.currentTime);
            }
        }

        function updateDuration() {
            totalTimeSpan.textContent = formatTime(audioPlayer.duration);
        }

        function setVolume() {
            audioPlayer.volume = volumeSlider.value / 100;
        }

        function formatTime(seconds) {
            if (isNaN(seconds)) return '0:00';
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${mins}:${secs.toString().padStart(2, '0')}`;
        }

        function formatDuration(seconds) {
            return formatTime(seconds);
        }

        function updatePlaylistDisplay() {
            playlistContent.innerHTML = '';
            
            currentPlaylist.forEach((song, index) => {
                const div = document.createElement('div');
                div.className = `flex items-center space-x-3 p-2 rounded-lg cursor-pointer transition-colors ${index === currentIndex ? 'bg-accent-100 dark:bg-accent-900' : 'hover:bg-gray-50 dark:hover:bg-gray-700'}`;
                div.innerHTML = `
                    <div class="w-8 h-8 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center">
                        <i class="fas fa-music text-xs text-gray-500"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">${song.titulo}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">${song.artista}</p>
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        ${formatDuration(song.duracion)}
                    </div>
                `;
                div.addEventListener('click', () => playSong(index));
                playlistContent.appendChild(div);
            });
        }

        function showPlaylist() {
            updatePlaylistDisplay();
            playlistModal.classList.remove('hidden');
        }

        function hidePlaylist() {
            playlistModal.classList.add('hidden');
        }

        function showLoading() {
            resultsContainer.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-accent-600 text-2xl"></i><p class="mt-2 text-gray-500 dark:text-gray-400">Cargando...</p></div>';
        }

        function showError(message) {
            Swal.fire({
                title: 'Error',
                text: message,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }

        function toggleTheme() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
        }

        async function testAPI() {
            try {
                showLoading();
                const response = await fetch('<?= base_url('musica/test') ?>');
                const data = await response.json();
                
                if (data.success) {
                    let diagnosticoHtml = '';
                    if (data.diagnostico) {
                        diagnosticoHtml = `
                            <div style="text-align: left; margin-top: 15px;">
                                <h4>🔍 Diagnóstico del Sistema:</h4>
                                <ul style="list-style: none; padding: 0;">
                                    <li>🖥️ Servidor: ${data.diagnostico.servidor}</li>
                                    <li>🐘 PHP: ${data.diagnostico.php_version}</li>
                                    <li>🌐 cURL: ${data.diagnostico.curl_disponible ? '✅ Disponible' : '❌ No disponible'}</li>
                                    <li>🎵 API Audius: ${data.diagnostico.audius_api}</li>
                                    <li>🎶 Canciones Demo: ${data.diagnostico.canciones_demo}</li>
                                </ul>
                            </div>
                        `;
                    }
                    
                    Swal.fire({
                        title: data.modo_demo ? '⚠️ Modo Demostración' : '✅ Sistema Funcionando',
                        html: `
                            <p><strong>Estado:</strong> ${data.message}</p>
                            <p><strong>Canciones encontradas:</strong> ${data.count}</p>
                            <p><strong>Primera canción:</strong> ${data.data[0]?.titulo || 'N/A'}</p>
                            ${data.modo_demo ? '<p style="color: orange;"><strong>ℹ️ Nota:</strong> Usando canciones de demostración</p>' : ''}
                            ${diagnosticoHtml}
                        `,
                        icon: data.modo_demo ? 'warning' : 'success',
                        confirmButtonText: 'Entendido'
                    });
                } else {
                    Swal.fire({
                        title: '❌ Error del Sistema',
                        html: `
                            <p><strong>Error:</strong> ${data.message}</p>
                            ${data.diagnostico ? `
                                <div style="text-align: left; margin-top: 15px;">
                                    <h4>🔍 Diagnóstico:</h4>
                                    <ul style="list-style: none; padding: 0;">
                                        <li>🖥️ Servidor: ${data.diagnostico.servidor}</li>
                                        <li>🐘 PHP: ${data.diagnostico.php_version}</li>
                                        <li>🌐 cURL: ${data.diagnostico.curl_disponible ? '✅' : '❌'}</li>
                                    </ul>
                                </div>
                            ` : ''}
                        `,
                        icon: 'error',
                        confirmButtonText: 'Entendido'
                    });
                }
            } catch (error) {
                console.error('Error en test de API:', error);
                Swal.fire({
                    title: '❌ Error de Conexión',
                    html: `
                        <p>No se pudo conectar con el servidor.</p>
                        <div style="text-align: left; margin-top: 15px;">
                            <h4>🔧 Posibles Soluciones:</h4>
                            <ul style="text-align: left;">
                                <li>Verifica tu conexión a internet</li>
                                <li>Revisa que el servidor esté funcionando</li>
                                <li>Comprueba los logs del servidor</li>
                                <li>Intenta recargar la página</li>
                            </ul>
                        </div>
                    `,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        }

        // Cargar tema guardado
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
</body>
</html>
