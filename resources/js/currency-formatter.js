// Currency formatter for input fields
class CurrencyFormatter {
    constructor() {
        this.init();
    }

    init() {
        // Auto-format all inputs with class 'currency-input'
        document.addEventListener('DOMContentLoaded', () => {
            this.attachToAllCurrencyInputs();
        });
    }

    // Format number to currency string
    formatCurrency(value) {
        // Remove non-numeric characters except decimal point
        let number = value.toString().replace(/[^0-9.]/g, '');
        
        // Convert to float
        let floatNumber = parseFloat(number) || 0;
        
        // Format with 2 decimal places and comma separators
        return floatNumber.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    // Parse currency string to number
    parseCurrency(value) {
        return parseFloat(value.toString().replace(/[^0-9.-]/g, '')) || 0;
    }

    // Format input field
    formatInput(input) {
        let value = this.parseCurrency(input.value);
        let formatted = this.formatCurrency(value);
        
        // Store raw value for form submission
        input.setAttribute('data-raw-value', value);
        
        // Display formatted value
        input.value = formatted;
    }

    // Attach formatter to input
    attachToInput(input) {
        // Add currency symbol prefix
        const wrapper = document.createElement('div');
        wrapper.className = 'currency-input-wrapper';
        wrapper.style.position = 'relative';
        
        const symbol = document.createElement('span');
        symbol.className = 'currency-symbol';
        symbol.textContent = '$';
        symbol.style.cssText = `
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
            z-index: 1;
        `;
        
        // Wrap input
        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(symbol);
        wrapper.appendChild(input);
        
        // Adjust input padding to make room for symbol
        input.style.paddingLeft = '2rem';
        
        // Format on blur
        input.addEventListener('blur', () => {
            this.formatInput(input);
        });
        
        // Clear formatting on focus for easier editing
        input.addEventListener('focus', () => {
            let value = this.parseCurrency(input.value);
            if (value === 0) {
                input.value = '';
            } else {
                input.value = value.toString();
            }
        });
        
        // Format on input for live feedback
        input.addEventListener('input', () => {
            // Store cursor position
            let cursorPos = input.selectionStart;
            let oldLength = input.value.length;
            
            // Get raw value
            let value = this.parseCurrency(input.value);
            input.setAttribute('data-raw-value', value);
            
            // Don't format while typing
            // Format will happen on blur
        });
        
        // Initial format
        if (input.value) {
            this.formatInput(input);
        }
    }

    // Attach to all currency inputs
    attachToAllCurrencyInputs() {
        const inputs = document.querySelectorAll('.currency-input, input[type="number"][name*="monto"], input[type="number"][name*="saldo"], input[type="number"][step="0.01"]');
        inputs.forEach(input => {
            // Skip if already formatted
            if (!input.parentElement.classList.contains('currency-input-wrapper')) {
                this.attachToInput(input);
            }
        });
    }

    // Format display text (for non-input elements)
    formatDisplay(element) {
        let value = this.parseCurrency(element.textContent);
        element.textContent = '$' + this.formatCurrency(value);
    }

    // Format all display elements
    formatAllDisplays() {
        const elements = document.querySelectorAll('.currency-display, [data-currency]');
        elements.forEach(element => {
            this.formatDisplay(element);
        });
    }
}

// Initialize currency formatter
window.currencyFormatter = new CurrencyFormatter();

// Helper function for manual formatting
window.formatCurrency = function(value) {
    return window.currencyFormatter.formatCurrency(value);
};

// Helper function for parsing
window.parseCurrency = function(value) {
    return window.currencyFormatter.parseCurrency(value);
};

// Format all currency displays on page load
document.addEventListener('DOMContentLoaded', () => {
    // Format table cells with currency
    document.querySelectorAll('td[data-currency], .currency-cell').forEach(cell => {
        let value = window.parseCurrency(cell.textContent);
        cell.textContent = '$' + window.formatCurrency(value);
    });
    
    // Add currency formatter to dynamically added inputs
    const observer = new MutationObserver(() => {
        window.currencyFormatter.attachToAllCurrencyInputs();
    });
    
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
});