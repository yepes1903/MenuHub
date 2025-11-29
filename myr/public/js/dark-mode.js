// Dark Mode Toggle System
class DarkModeManager {
    constructor() {
        this.darkModeKey = 'darkMode';
        this.handleToggleClick = null;
        console.log('DarkModeManager inicializado');
        this.init();
    }

    init() {
        console.log('Inicializando modo oscuro...');
        
        // Aplicar modo oscuro guardado al cargar la página
        this.applySavedMode();
        
        // Crear botón de toggle si no existe
        this.createToggleButton();
        
        // Añadir event listeners
        this.addEventListeners();
        
        console.log('Modo oscuro inicializado completamente');
    }

    applySavedMode() {
        const savedMode = localStorage.getItem(this.darkModeKey);
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        // Si no hay preferencia guardada, usar la preferencia del sistema
        const shouldBeDark = savedMode !== null ? savedMode === 'true' : prefersDark;
        
        this.setDarkMode(shouldBeDark);
    }

    setDarkMode(isDark) {
        const html = document.documentElement;
        
        console.log('Cambiando modo oscuro a:', isDark);
        
        if (isDark) {
            html.classList.add('dark');
            localStorage.setItem(this.darkModeKey, 'true');
            console.log('Modo oscuro activado');
        } else {
            html.classList.remove('dark');
            localStorage.setItem(this.darkModeKey, 'false');
            console.log('Modo claro activado');
        }
        
        // Actualizar icono del botón
        this.updateToggleIcon(isDark);
        
        // Disparar evento personalizado
        window.dispatchEvent(new CustomEvent('darkModeChanged', { 
            detail: { isDark: isDark } 
        }));
    }

    toggleDarkMode() {
        const isCurrentlyDark = document.documentElement.classList.contains('dark');
        this.setDarkMode(!isCurrentlyDark);
    }

    createToggleButton() {
        // Buscar si ya existe un botón de modo oscuro
        let toggleButton = document.getElementById('dark-mode-toggle');
        
        if (!toggleButton && document.body) {
            // Crear el botón
            toggleButton = document.createElement('button');
            toggleButton.id = 'dark-mode-toggle';
            toggleButton.className = 'fixed bottom-6 right-6 z-50 w-14 h-14 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center group';
            toggleButton.title = 'Alternar modo oscuro';
            toggleButton.setAttribute('aria-label', 'Alternar modo oscuro');
            
            // Añadir icono
            const icon = document.createElement('i');
            icon.id = 'dark-mode-icon';
            icon.className = 'fas fa-moon text-xl group-hover:scale-110 transition-transform duration-300';
            toggleButton.appendChild(icon);
            
            // Añadir al body
            document.body.appendChild(toggleButton);
            
            console.log('Botón de modo oscuro creado');
        }
    }

    updateToggleIcon(isDark) {
        const icon = document.getElementById('dark-mode-icon');
        if (icon) {
            if (isDark) {
                icon.className = 'fas fa-sun text-xl group-hover:scale-110 transition-transform duration-300';
            } else {
                icon.className = 'fas fa-moon text-xl group-hover:scale-110 transition-transform duration-300';
            }
        }
    }

    addEventListeners() {
        // Usar setTimeout para asegurar que el botón esté creado
        setTimeout(() => {
            const toggleButton = document.getElementById('dark-mode-toggle');
            if (toggleButton) {
                // Remover event listeners existentes para evitar duplicados
                toggleButton.removeEventListener('click', this.handleToggleClick);
                
                // Crear función bound para el event listener
                this.handleToggleClick = () => {
                    console.log('Botón de modo oscuro clickeado');
                    this.toggleDarkMode();
                };
                
                toggleButton.addEventListener('click', this.handleToggleClick);
                console.log('Event listener añadido al botón de modo oscuro');
            } else {
                console.log('No se encontró el botón de modo oscuro');
            }
        }, 200);

        // Escuchar cambios en la preferencia del sistema
        if (window.matchMedia) {
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                // Solo aplicar si no hay preferencia guardada
                if (localStorage.getItem(this.darkModeKey) === null) {
                    this.setDarkMode(e.matches);
                }
            });
        }
    }

    // Método público para obtener el estado actual
    isDarkMode() {
        return document.documentElement.classList.contains('dark');
    }
}

// Función para inicializar el modo oscuro
function initDarkMode() {
    if (typeof window.darkModeManager === 'undefined') {
        window.darkModeManager = new DarkModeManager();
    }
}

// Inicializar cuando el DOM esté listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDarkMode);
} else {
    // Si el DOM ya está listo, inicializar inmediatamente
    initDarkMode();
}

// También inicializar después de un pequeño delay para asegurar que todo esté cargado
setTimeout(initDarkMode, 100);
