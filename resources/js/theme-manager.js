// Luxury Theme Manager
class ThemeManager {
    constructor() {
        this.themes = [
            { id: 'chanel', name: 'Chanel', icon: '✨', description: 'Timeless elegance in black and white' },
            { id: 'gucci', name: 'Gucci', icon: '🎨', description: 'Bold luxury with signature green and red' },
            { id: 'blue-elegance', name: 'Blue Elegance', icon: '💙', description: 'Sophisticated navy and steel blue' },
            { id: 'coffee-beige', name: 'Coffee & Beige', icon: '☕', description: 'Warm browns and creamy beiges' },
            { id: 'emerald-luxury', name: 'Emerald Luxury', icon: '💚', description: 'Rich emerald with gold accents' },
            { id: 'rose-gold', name: 'Rose Gold', icon: '🌹', description: 'Feminine rose and gold tones' }
        ];
        
        this.currentTheme = this.loadTheme();
        this.init();
    }

    init() {
        // Apply saved theme on load
        this.applyTheme(this.currentTheme);
        
        // Set up theme switcher if it exists
        const themeSwitcher = document.getElementById('theme-switcher');
        if (themeSwitcher) {
            this.setupThemeSwitcher(themeSwitcher);
        }

        // Add keyboard shortcuts
        this.setupKeyboardShortcuts();
    }

    loadTheme() {
        return localStorage.getItem('luxury-theme') || 'chanel';
    }

    saveTheme(theme) {
        localStorage.setItem('luxury-theme', theme);
        this.currentTheme = theme;
    }

    applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        this.currentTheme = theme;
        
        // Update theme meta tag for mobile browsers
        const metaTheme = document.querySelector('meta[name="theme-color"]');
        if (metaTheme) {
            const colors = {
                'chanel': '#000000',
                'gucci': '#0E6939',
                'blue-elegance': '#1E3A5F',
                'coffee-beige': '#5C4033',
                'emerald-luxury': '#047857',
                'rose-gold': '#B76E79'
            };
            metaTheme.content = colors[theme] || '#000000';
        }

        // Dispatch custom event
        window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme } }));
    }

    switchTheme(theme) {
        // Add transition class for smooth change
        document.documentElement.classList.add('theme-transitioning');
        
        setTimeout(() => {
            this.applyTheme(theme);
            this.saveTheme(theme);
            
            setTimeout(() => {
                document.documentElement.classList.remove('theme-transitioning');
            }, 300);
        }, 100);
    }

    setupThemeSwitcher(container) {
        // Clear existing content
        container.innerHTML = '';
        
        // Create theme selector
        const selector = document.createElement('div');
        selector.className = 'theme-selector';
        selector.innerHTML = `
            <div class="theme-selector-header">
                <h3 class="text-lg font-semibold mb-2">Select Theme</h3>
                <button id="theme-close" class="theme-close-btn">&times;</button>
            </div>
            <div class="theme-grid">
                ${this.themes.map(theme => `
                    <button 
                        class="theme-option ${theme.id === this.currentTheme ? 'active' : ''}" 
                        data-theme="${theme.id}"
                        title="${theme.description}"
                    >
                        <span class="theme-icon">${theme.icon}</span>
                        <span class="theme-name">${theme.name}</span>
                        <span class="theme-preview">
                            <span class="preview-color preview-primary"></span>
                            <span class="preview-color preview-secondary"></span>
                            <span class="preview-color preview-accent"></span>
                        </span>
                    </button>
                `).join('')}
            </div>
            <div class="theme-selector-footer">
                <button id="theme-random" class="luxury-button-secondary">
                    Surprise Me
                </button>
            </div>
        `;
        
        container.appendChild(selector);
        
        // Add event listeners
        container.querySelectorAll('.theme-option').forEach(button => {
            button.addEventListener('click', () => {
                const theme = button.dataset.theme;
                this.switchTheme(theme);
                
                // Update active state
                container.querySelectorAll('.theme-option').forEach(btn => {
                    btn.classList.remove('active');
                });
                button.classList.add('active');
            });
        });

        // Random theme button
        const randomBtn = document.getElementById('theme-random');
        if (randomBtn) {
            randomBtn.addEventListener('click', () => {
                const randomTheme = this.themes[Math.floor(Math.random() * this.themes.length)];
                this.switchTheme(randomTheme.id);
                this.updateActiveButton(container, randomTheme.id);
            });
        }

        // Close button
        const closeBtn = document.getElementById('theme-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                container.classList.remove('open');
            });
        }
    }

    updateActiveButton(container, theme) {
        container.querySelectorAll('.theme-option').forEach(btn => {
            if (btn.dataset.theme === theme) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
    }

    setupKeyboardShortcuts() {
        document.addEventListener('keydown', (e) => {
            // Alt + T to open theme switcher
            if (e.altKey && e.key === 't') {
                e.preventDefault();
                const switcher = document.getElementById('theme-switcher');
                if (switcher) {
                    switcher.classList.toggle('open');
                }
            }

            // Alt + 1-6 to quick switch themes
            if (e.altKey && e.key >= '1' && e.key <= '6') {
                e.preventDefault();
                const index = parseInt(e.key) - 1;
                if (this.themes[index]) {
                    this.switchTheme(this.themes[index].id);
                }
            }
        });
    }

    // Get current theme info
    getCurrentTheme() {
        return this.themes.find(t => t.id === this.currentTheme);
    }

    // Get all themes
    getAllThemes() {
        return this.themes;
    }
}

// Initialize theme manager when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.themeManager = new ThemeManager();
    });
} else {
    window.themeManager = new ThemeManager();
}

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = ThemeManager;
}