import './bootstrap';
import '../css/kod.css';
import { Alpine, Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm';
import inputKod from './inputKod.js';

Alpine.store('theme', {
    dark: true,
    matrixEnabled: true,

    init() {
        let userPreference = localStorage.getItem('theme');

        if (userPreference === 'dark') {
            this.dark = true;
        } else this.dark = userPreference !== 'light';

        // Check if matrix preference exists, default to true if not
        this.matrixEnabled = localStorage.getItem('matrixEnabled') !== 'false';

        this.updateDOM();

        window.addEventListener('storage', (event) => {
            if (event.key === 'theme') {
                this.dark = event.newValue === 'dark';
                this.updateDOM();
            }
            if (event.key === 'matrixEnabled') {
                this.matrixEnabled = event.newValue !== 'false';
                this.updateMatrixVisibility();
            }
        });
    },

    toggle() {
        this.dark = !this.dark;
        this.updateDOM();
    },
    
    toggleMatrix() {
        this.matrixEnabled = !this.matrixEnabled;
        this.updateMatrixVisibility();
    },

    updateDOM() {
        document.documentElement.classList.toggle('dark', this.dark);
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');

        const inputKod = document.getElementById('inputKod');
        if (inputKod) {
            this.setCaretToEnd(inputKod);
            inputKod.focus();
        }
    },

    updateMatrixVisibility() {
        const matrixBackground = document.querySelector('.matrix-background');
        if (matrixBackground) {
            matrixBackground.style.display = this.matrixEnabled ? 'block' : 'none';
        }
        localStorage.setItem('matrixEnabled', this.matrixEnabled ? 'true' : 'false');
    },

    setCaretToEnd(inputKod) {
        const range = document.createRange();
        const selection = window.getSelection();
        range.selectNodeContents(inputKod);
        range.collapse(false);
        selection.removeAllRanges();
        selection.addRange(range);
    },
});

// Matrix animation component - clean implementation for application background
Alpine.data('matrixAnimation', () => ({
    chars: 'こんにちは世界ｦｧｨｩｪｫｬｭｮｯｱｲｳｴｵｶｷｸｹｺｻｼｽｾｿﾀﾁﾂﾃﾄﾅﾆﾇﾈﾉﾊﾋﾌﾍﾎﾏﾐﾑﾒﾓﾔﾕﾖﾗﾘﾙﾚﾛﾜﾝｶﾞｷﾞｸﾞｹﾞｺﾞｻﾞｼﾞｽﾞｾﾞｿﾞﾀﾞﾁﾞﾂﾞﾃﾞﾄﾞﾊﾞﾋﾞﾌﾞﾍﾞﾎﾞﾊﾟﾋﾟﾌﾟﾍﾟﾎﾟ',
    streams: [],
    fps: 15,
    canvas: null,
    ctx: null,
    columnCount: 0,
    charSize: 14,
    animation: null,
    
    init() {
        this.canvas = this.$refs.matrix;
        this.ctx = this.canvas.getContext('2d');
        
        this.resizeCanvas();
        this.initializeStreams();
        this.fillScreen();
        this.startAnimation();
        
        // Apply the initial visibility state
        this.$el.style.display = Alpine.store('theme').matrixEnabled ? 'block' : 'none';
        
        window.addEventListener('resize', () => {
            this.resizeCanvas();
            this.initializeStreams();
            this.fillScreen();
        });
    },

    resizeCanvas() {
        this.canvas.width = window.innerWidth;
        this.canvas.height = window.innerHeight;
        this.columnCount = Math.floor(window.innerWidth / this.charSize);
    },
    
    initializeStreams() {
        this.streams = [];
        for (let i = 0; i < this.columnCount; i++) {
            this.streams[i] = {
                x: i * this.charSize,
                y: Math.random() * -1000, // Start above viewport
                speed: Math.random() * 0.8 + 0.4, // Slower, more subtle movement
                length: Math.floor(Math.random() * 10) + 5, 
                head: 0, // Position of the head character
                chars: this.generateChars(15) // Pre-generate characters
            };
        }
    },
    
    generateChars(length) {
        return Array(length).fill().map(() => this.chars[Math.floor(Math.random() * this.chars.length)]);
    },
    
    fillScreen() {
        this.ctx.fillStyle = Alpine.store('theme').dark ? 'rgb(0, 0, 0)' : 'rgb(255, 255, 255)';
        this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);
        
        // Distribute some streams across the screen for initial fill
        this.streams.forEach(stream => {
            stream.y = Math.random() * this.canvas.height;
        });
        
        // Run several frames to populate the screen
        for (let i = 0; i < 15; i++) {
            this.draw();
        }
        
        // Reset all streams to top after fill
        this.streams.forEach(stream => {
            stream.y = Math.random() * -500 - 50; // Reset to above screen
        });
    },
    
    startAnimation() {
        this.animation = setInterval(() => {
            this.draw();
        }, 1000 / this.fps);
    },
    
    draw() {
        // Apply semi-transparent background to create subtle fade effect
        const bgOpacity = 0.18; // Higher opacity = less trail
        this.ctx.fillStyle = Alpine.store('theme').dark ? 
            `rgba(0, 0, 0, ${bgOpacity})` : 
            `rgba(255, 255, 255, ${bgOpacity})`;
        this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);
        
        const isDark = Alpine.store('theme').dark;
        const baseHue = isDark ? 120 : 140; // Green hue
        
        this.streams.forEach(stream => {
            // Update position
            stream.y += stream.speed;
            
            // Reset if stream is off screen
            if (stream.y - (stream.length * this.charSize) > this.canvas.height) {
                stream.y = Math.random() * -100 - 50; // Start again from top
                stream.speed = Math.random() * 0.8 + 0.4;
                stream.length = Math.floor(Math.random() * 10) + 5;
                stream.chars = this.generateChars(15); // New characters
            }
            
            // Occasionally change the head character (1 in 10 frames)
            if (Math.random() < 0.1) {
                stream.head = (stream.head + 1) % stream.chars.length;
            }
            
            // Draw characters in the stream
            for (let i = 0; i < stream.length; i++) {
                const y = stream.y - (i * this.charSize);
                
                // Only draw visible characters
                if (y < -this.charSize || y > this.canvas.height) continue;
                
                // Get character based on head position with wraparound
                const charIndex = (stream.head + i) % stream.chars.length;
                const char = stream.chars[charIndex];
                
                // Color gradient: bright at head, gradually fading
                const posRatio = i / stream.length;
                
                if (i === 0) {
                    // Head character - whitish-green
                    this.ctx.fillStyle = isDark ? '#CCFFCC' : '#00AA00';
                } else if (posRatio < 0.4) {
                    // Upper part - bright to medium green
                    const bright = 200 - Math.floor(posRatio * 150 / 0.4);
                    this.ctx.fillStyle = isDark ? 
                        `hsl(${baseHue}, 100%, ${bright/3}%)` : 
                        `hsl(${baseHue}, 100%, ${40 - posRatio * 15}%)`;
                } else {
                    // Lower part - fading green
                    const alpha = (1 - posRatio) * 0.8;
                    this.ctx.fillStyle = isDark ? 
                        `hsla(${baseHue}, 100%, 30%, ${alpha})` : 
                        `hsla(${baseHue}, 100%, 25%, ${alpha})`;
                }
                
                // Draw the character
                this.ctx.font = `${this.charSize}px monospace`;
                this.ctx.fillText(char, stream.x, y);
            }
        });
    }
}));

// Settings dropdown component for managing appearance
Alpine.data('settingsMenu', () => ({
    isOpen: false,
    hoverTimeout: null,
    
    init() {
        // Close menu on escape key
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.isOpen) {
                this.closeMenu();
            }
        });
    },
    
    showMenu() {
        clearTimeout(this.hoverTimeout);
        this.isOpen = true;
    },
    
    startCloseTimer() {
        this.hoverTimeout = setTimeout(() => {
            this.isOpen = false;
        }, 300); // Small delay before closing to allow moving to menu
    },
    
    keepMenuOpen() {
        clearTimeout(this.hoverTimeout);
    },
    
    closeMenu() {
        this.isOpen = false;
    },
    
    toggleDarkMode() {
        Alpine.store('theme').toggle();
    },
    
    toggleMatrix() {
        Alpine.store('theme').toggleMatrix();
    },
    
    get isDarkMode() {
        return Alpine.store('theme').dark;
    },
    
    get isMatrixEnabled() {
        return Alpine.store('theme').matrixEnabled;
    }
}));

Alpine.data('kod', kodComponent);
Alpine.data('inputKod', inputKod);

Livewire.on('preconnect', preconnect);
Livewire.on('resetAll', () => {
    const inputKod = document.getElementById('inputKod');
    if (inputKod) {
        inputKod.textContent = '';
        inputKod.classList.add('empty');
        setTimeout(() => {
            inputKod.focus();
        }, 100);
    }
});

Livewire.start();

function kodComponent() {
    return {
        init() {
            this.$nextTick(() => {
                this.$wire.getDisplayMessage();
            });

            document.addEventListener('clear', () => {
                if (this.inputKod.classList.contains('empty')) {
                    this.inputKod.focus();
                    return;
                }

                this.$wire.set('inputKod', '');

                this.inputKod.textContent = '';
                this.inputKod.classList.add('empty');

                if (this.$wire.inputType !== 'kod') {
                    this.$wire.set('inputType', 'kod');
                }

                this.validPasscode = false;
                this.validPassword = false;

                this.$nextTick(() => {
                    this.inputKod.focus();
                });

                window.history.replaceState({}, document.title, window.location.origin);
            });

            Livewire.on('invalidPasscode', () => {
                this.invalidPasscode = true;
                this.passcode = [];
                const firstInput = document.getElementById('pin1');
                setTimeout(() => {
                    this.invalidPasscode = false;
                    firstInput.readOnly = false;
                    firstInput.focus();
                }, 500);
            });

            Livewire.on('validPasscode', () => {
                this.validPasscode = true;
            });

            Livewire.on('invalidPassword', () => {
                this.invalidPassword = true;
                setTimeout(() => {
                    this.invalidPassword = false;
                    this.inputPassword = '';
                }, 750);
            });

            Livewire.on('validPassword', () => {
                this.invalidPassword = false;
                this.validPassword = true;
                setTimeout(() => {
                    this.validPassword = false;
                }, 500);
            });

            let modalTimeout;

            Livewire.on('goToUrl', (data) => {
                window.location.href = data[0];

                modalTimeout = setTimeout(() => {
                    this.$wire.displayActionUnsupported(data[1]);
                }, 2000);

                document.addEventListener('visibilitychange', () => this.handleVisibilityChange(modalTimeout));
            });
        },

        get dark() {
            return Alpine.store('theme').dark;
        },

        inputKod: document.getElementById('inputKod'),
        notFocus: false,
        inputPassword: '',
        validPasscode: false,
        validPassword: false,
        invalidPasscode: false,
        invalidPassword: false,
        displayClasses: 'hidden',
        passcode: [],
        currentId: 'pin1',

        closeModal() {
            this.validPasscode = false;
            this.validPassword = false;
            this.inputKod.focus();
            this.inputKod.textContent = '';
            this.inputKod.classList.add('empty');
            this.$wire.resetAll();
        },

        handleInputPasscode(event, index) {
            const input = event.target;
            this.focusNextInput(input, input.dataset.focusInputPrev, input.dataset.focusInputNext);
        },

        focusNextInput(current, prevId, nextId) {
            const nextInput = document.getElementById(nextId);
            if (nextInput && nextId !== 'pin7') {
                nextInput.readOnly = false;
                nextInput.focus();
                this.currentId = nextId;
                current.readOnly = true;
            } else {
                current.readOnly = true;
                this.$wire.call('handlePasscode', this.passcode);
            }
        },

        handlePassword() {
            this.$wire.call('handlePassword', this.inputPassword);
        },

        handleEvent(event) {
            event.preventDefault();
            if (this.passcode.length === 0) {
                const firstInput = document.getElementById('pin1');
                firstInput.readOnly = false;
                firstInput.blur();
                firstInput.focus();
            } else if (event.target.id !== this.currentId) {
                const currentElement = document.getElementById(this.currentId);
                if (currentElement && !currentElement.contains(document.activeElement)) {
                    currentElement.focus();
                }
            }
        },

        handleKeydown(event, index) {
            if (index === 0) {
                if (this.isDeleteOrBackspaceKey(event)) {
                    event.preventDefault();
                }
            } else {
                if (this.isDeleteOrBackspaceKey(event)) {
                    event.preventDefault();
                    const input = event.target;
                    const prevInput = document.getElementById(input.dataset.focusInputPrev);
                    this.passcode[index - 1] = '';
                    input.readonly = true;
                    prevInput.readOnly = false;
                    prevInput.focus();
                    this.currentId = prevInput.id;
                }
            }
        },

        isDeleteOrBackspaceKey(event) {
            const deleteKeys = ['Delete', 'Backspace'];
            const codes = [46, 8];
            return deleteKeys.includes(event.key) || codes.includes(event.keyCode) || codes.includes(event.which);
        },

        visibilityPageChange: () => {
            if (!document.hidden) {
                this.$dispatch('close-modal', { id: 'action-unsupported' });
            }
        },

        handleVisibilityChange: (modalTimeout) => {
            if (document.hidden) {
                clearTimeout(modalTimeout);
            }
        },
    };
}

function preconnect(url) {
    const preconnectLink = document.createElement('link');
    preconnectLink.setAttribute('rel', 'preconnect');
    preconnectLink.setAttribute('href', url);
    preconnectLink.setAttribute('crossorigin', '');
    document.head.appendChild(preconnectLink);
}


