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

// Matrix animation component - enhanced implementation for stunning visual background
Alpine.data('matrixAnimation', () => ({
    chars: '=ﾒ7ﾐﾇｺﾎﾀｳ|0ｱﾏﾕﾓ9ｶ*ｻ+日"ﾜ8_ ﾘﾋﾃｾｷ¦ﾗ.6Zｴｦﾅ2ｽ3-ﾈ:4ﾂﾆ1ｵﾔﾑﾊｼ<>/',
    drops: [],
    fontSize: 16,
    columns: 0,
    canvas: null,
    ctx: null,
    animation: null,
    colors: {
        primary: '#00ff41',
        secondary: '#008000',
        accent: '#b8ff00',
        fade: 'rgba(0, 255, 65, 0.1)',
    },

    init() {
        this.canvas = this.$refs.matrix;
        this.ctx = this.canvas.getContext('2d');

        this.resizeCanvas();
        this.initializeDrops();
        this.startAnimation();

        // Apply enhanced visibility state
        this.$el.style.display = Alpine.store('theme').matrixEnabled ? 'block' : 'none';
        this.$el.style.opacity = '0.6';
        this.$el.style.filter = 'blur(0.5px)';

        window.addEventListener('resize', () => {
            this.resizeCanvas();
            this.initializeDrops();
        });
    },

    resizeCanvas() {
        this.canvas.width = window.innerWidth;
        this.canvas.height = window.innerHeight;
        // Calculate columns with wider spacing
        this.columns = Math.floor(this.canvas.width / this.fontSize / 1.5);
    },

    initializeDrops() {
        // Initialize the y position of each drop
        this.drops = Array(this.columns).fill(1);
    },

    startAnimation() {
        // Run at a slower rate for subtlety (50ms interval)
        this.animation = setInterval(() => {
            this.draw();
        }, 50);
    },

    draw() {
        // Enhanced background fade effect for better visual depth
        const isDark = Alpine.store('theme').dark;
        const bgColor = isDark ? 'rgba(0, 26, 20, 0.18)' : 'rgba(232, 245, 232, 0.18)';
        this.ctx.fillStyle = bgColor;
        this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);

        // Enhanced gradient effect for characters
        this.ctx.font = `${this.fontSize}px 'Share Tech Mono', monospace`;

        // Loop through each column
        for (let i = 0; i < this.drops.length; i++) {
            // Pick a random character
            const text = this.chars.charAt(Math.floor(Math.random() * this.chars.length));

            // Calculate position
            const x = i * this.fontSize * 1.5;
            const y = this.drops[i] * this.fontSize;

            // Create color gradient based on position - brighter at the head of the drop
            const progress = this.drops[i] / (this.canvas.height / this.fontSize);
            const opacity = Math.max(0.1, 1 - progress);

            if (isDark) {
                // Enhanced dark theme colors with more vibrancy
                const hue = 120 + Math.sin(Date.now() * 0.001 + i * 0.1) * 20;
                this.ctx.fillStyle = `hsla(${hue}, 100%, ${50 + opacity * 30}%, ${opacity * 0.9})`;
            } else {
                // Enhanced light theme colors
                const hue = 120 + Math.sin(Date.now() * 0.001 + i * 0.1) * 15;
                this.ctx.fillStyle = `hsla(${hue}, 70%, ${20 + opacity * 20}%, ${opacity * 0.7})`;
            }

            // Add glow effect for head characters
            if (progress < 0.1) {
                this.ctx.shadowColor = isDark ? this.colors.primary : this.colors.secondary;
                this.ctx.shadowBlur = 8;
            } else {
                this.ctx.shadowBlur = 0;
            }

            // Draw the character
            this.ctx.fillText(text, x, y);

            // Reset drop to top with enhanced probability control
            if (y > this.canvas.height && Math.random() > 0.988) {
                this.drops[i] = 0;
            }

            // Move the drop down
            this.drops[i]++;
        }
    },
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
    },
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
