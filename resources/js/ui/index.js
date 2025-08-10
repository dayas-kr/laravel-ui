/**
 * Laravel UI Package - Main JavaScript Entry Point
 * 
 * This file contains all JavaScript functionality for UI components
 */

// Switch Component
class UISwitch {
    constructor() {
        this.init();
    }

    init() {
        document.addEventListener('DOMContentLoaded', () => {
            this.bindEvents();
        });
    }

    bindEvents() {
        const switches = document.querySelectorAll('[data-ui-switch]');
        
        switches.forEach(switchElement => {
            const input = switchElement.querySelector('.ui-switch-input');
            const track = switchElement.querySelector('.ui-switch-track');
            
            if (!input || input.disabled) return;
            
            // Handle track clicks
            track?.addEventListener('click', (e) => {
                if (e.target === input) return;
                input.checked = !input.checked;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
            
            // Handle keyboard navigation
            input.addEventListener('keydown', (e) => {
                if (e.key === ' ' || e.key === 'Enter') {
                    e.preventDefault();
                    input.checked = !input.checked;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        });
    }
}

// Modal Component
class UIModal {
    constructor() {
        this.init();
    }

    init() {
        document.addEventListener('DOMContentLoaded', () => {
            this.bindEvents();
        });
    }

    bindEvents() {
        // Modal triggers
        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-modal-toggle]');
            if (trigger) {
                const modalId = trigger.getAttribute('data-modal-toggle');
                const modal = document.getElementById(modalId);
                if (modal) {
                    this.toggle(modal);
                }
            }

            const showTrigger = e.target.closest('[data-modal-show]');
            if (showTrigger) {
                const modalId = showTrigger.getAttribute('data-modal-show');
                const modal = document.getElementById(modalId);
                if (modal) {
                    this.show(modal);
                }
            }

            const hideTrigger = e.target.closest('[data-modal-hide]');
            if (hideTrigger) {
                const modalId = hideTrigger.getAttribute('data-modal-hide');
                const modal = document.getElementById(modalId);
                if (modal) {
                    this.hide(modal);
                }
            }
        });

        // Backdrop clicks
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('ui-modal-backdrop')) {
                const modal = e.target.closest('.ui-modal');
                if (modal && modal.getAttribute('data-backdrop') === 'true') {
                    this.hide(modal);
                }
            }
        });

        // Keyboard events
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const visibleModal = document.querySelector('.ui-modal:not(.hidden)');
                if (visibleModal && visibleModal.getAttribute('data-keyboard') === 'true') {
                    this.hide(visibleModal);
                }
            }
        });
    }

    show(modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        modal.dispatchEvent(new CustomEvent('ui:modal:show'));
    }

    hide(modal) {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        modal.dispatchEvent(new CustomEvent('ui:modal:hide'));
    }

    toggle(modal) {
        if (modal.classList.contains('hidden')) {
            this.show(modal);
        } else {
            this.hide(modal);
        }
    }
}

// Button Component (for loading states, etc.)
class UIButton {
    constructor() {
        this.init();
    }

    init() {
        document.addEventListener('DOMContentLoaded', () => {
            this.bindEvents();
        });
    }

    bindEvents() {
        document.addEventListener('click', (e) => {
            const button = e.target.closest('[data-ui-button]');
            if (button && button.hasAttribute('data-loading')) {
                this.setLoading(button, true);
                
                // Auto-remove loading state after 3 seconds (customize as needed)
                setTimeout(() => {
                    this.setLoading(button, false);
                }, 3000);
            }
        });
    }

    setLoading(button, isLoading) {
        if (isLoading) {
            button.disabled = true;
            button.classList.add('ui-button-loading');
            
            // Store original content
            if (!button.getAttribute('data-original-content')) {
                button.setAttribute('data-original-content', button.innerHTML);
            }
            
            // Add loading spinner
            button.innerHTML = `
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Loading...
            `;
        } else {
            button.disabled = false;
            button.classList.remove('ui-button-loading');
            
            // Restore original content
            const originalContent = button.getAttribute('data-original-content');
            if (originalContent) {
                button.innerHTML = originalContent;
            }
        }
    }
}

// Initialize all components
const uiSwitch = new UISwitch();
const uiModal = new UIModal();
const uiButton = new UIButton();

// Export for module systems
if (typeof window !== 'undefined') {
    window.UIComponents = {
        Switch: UISwitch,
        Modal: UIModal,
        Button: UIButton,
    };
}

// For ES6 modules
export { UISwitch, UIModal, UIButton };

console.log('Laravel UI Package JavaScript loaded successfully!');
