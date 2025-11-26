// Versión simplificada del modo oscuro
(function() {
    'use strict';
    
    const DARK_MODE_KEY = 'darkMode';
    
    // Función para aplicar el modo oscuro
    function setDarkMode(isDark) {
        const html = document.documentElement;
        
        if (isDark) {
            html.classList.add('dark');
            localStorage.setItem(DARK_MODE_KEY, 'true');
            console.log('Modo oscuro activado');
        } else {
            html.classList.remove('dark');
            localStorage.setItem(DARK_MODE_KEY, 'false');
            console.log('Modo claro activado');
        }
        
        updateToggleIcon(isDark);
        const btn = document.getElementById('dark-mode-toggle');
        if (btn) btn.setAttribute('aria-pressed', String(isDark));
    }
    
    // Función para alternar el modo oscuro
    function toggleDarkMode() {
        const isCurrentlyDark = document.documentElement.classList.contains('dark');
        setDarkMode(!isCurrentlyDark);
    }
    
    // Función para actualizar el icono del botón
    function updateToggleIcon(isDark) {
        const icon = document.getElementById('dark-mode-icon');
        if (icon) {
            if (isDark) {
                // Sol cuando está en oscuro (sugiere volver a claro)
                icon.className = 'fas fa-sun text-xl transition-transform duration-300';
            } else {
                // Luna cuando está en claro (sugiere ir a oscuro)
                icon.className = 'fas fa-moon text-xl transition-transform duration-300';
            }
        }
    }
    
    // Función para crear el botón de toggle
    function createToggleButton() {
        // Verificar si ya existe
        if (document.getElementById('dark-mode-toggle')) {
            return;
        }
        
        // Crear el botón
        const button = document.createElement('button');
        button.id = 'dark-mode-toggle';
        button.className = 'fixed bottom-6 right-6 z-50 w-12 h-12 bg-blue-500 dark:bg-blue-500 text-white rounded-full shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center hover:scale-105 ring-2 ring-white/50 dark:ring-white/20';
        button.title = 'Alternar modo oscuro';
        button.setAttribute('aria-label', 'Alternar modo oscuro');
        button.setAttribute('aria-pressed', 'false');
        
        // Crear el icono
        const icon = document.createElement('i');
        icon.id = 'dark-mode-icon';
        icon.className = 'fas fa-moon text-xl transition-transform duration-300';
        button.appendChild(icon);
        
        // Añadir event listener
        button.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Botón de modo oscuro clickeado');
            toggleDarkMode();
        });
        
        // Añadir al body
        document.body.appendChild(button);
        console.log('Botón de modo oscuro creado');
    }
    
    // Función para aplicar el modo guardado
    function applySavedMode() {
        const savedMode = localStorage.getItem(DARK_MODE_KEY);
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        const shouldBeDark = savedMode !== null ? savedMode === 'true' : prefersDark;
        setDarkMode(shouldBeDark);
    }
    
    // Función de inicialización
    function init() {
        console.log('Inicializando modo oscuro simple...');
        
        // Aplicar modo guardado
        applySavedMode();
        
        // Crear botón
        createToggleButton();
        
        // Actualizar icono inicial
        const isDark = document.documentElement.classList.contains('dark');
        updateToggleIcon(isDark);
        
        console.log('Modo oscuro simple inicializado');
    }
    
    // Inicializar cuando el DOM esté listo
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
    // También inicializar después de un delay para asegurar que todo esté cargado
    setTimeout(init, 100);
    
    // Exponer funciones globalmente para debug
    window.darkModeSimple = {
        toggle: toggleDarkMode,
        set: setDarkMode,
        isDark: function() {
            return document.documentElement.classList.contains('dark');
        }
    };
    
})();
