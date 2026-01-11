// Calculator Core Functions - Shared across all calculators

const CalculatorCore = {
    // Format number with commas
    formatNumber: function(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    },

    // Parse formatted number back to float
    parseNumber: function(str) {
        return parseFloat(str.replace(/,/g, ''));
    },

    // Validate input is a number
    validateNumber: function(value) {
        const num = parseFloat(value);
        return !isNaN(num) && isFinite(num);
    },

    // Round to specified decimal places
    roundTo: function(num, decimals = 2) {
        return Math.round(num * Math.pow(10, decimals)) / Math.pow(10, decimals);
    },

    // Calculate percentage
    calculatePercentage: function(value, percentage) {
        return (value * percentage) / 100;
    },

    // Show loading state
    showLoading: function(buttonId) {
        const btn = document.getElementById(buttonId);
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span> Calculating...';
        }
    },

    // Hide loading state
    hideLoading: function(buttonId, originalText = 'Calculate') {
        const btn = document.getElementById(buttonId);
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    },

    // Display error message
    showError: function(elementId, message) {
        const element = document.getElementById(elementId);
        if (element) {
            element.innerHTML = `<div class="alert alert-error">${message}</div>`;
            element.style.display = 'block';
        }
    },

    // Display success message
    showSuccess: function(elementId, message) {
        const element = document.getElementById(elementId);
        if (element) {
            element.innerHTML = `<div class="alert alert-success">${message}</div>`;
            element.style.display = 'block';
        }
    },

    // Clear messages
    clearMessage: function(elementId) {
        const element = document.getElementById(elementId);
        if (element) {
            element.innerHTML = '';
            element.style.display = 'none';
        }
    },

    // Validate form inputs
    validateForm: function(formId) {
        const form = document.getElementById(formId);
        if (!form) return false;
        
        const inputs = form.querySelectorAll('input[required], select[required]');
        let isValid = true;
        
        inputs.forEach(input => {
            if (!input.value || input.value.trim() === '') {
                isValid = false;
                input.classList.add('error');
            } else {
                input.classList.remove('error');
            }
        });
        
        return isValid;
    },

    // Create chart (if Chart.js is loaded)
    createChart: function(canvasId, type, data, options = {}) {
        if (typeof Chart === 'undefined') {
            console.error('Chart.js not loaded');
            return null;
        }
        
        const ctx = document.getElementById(canvasId);
        if (!ctx) return null;
        
        return new Chart(ctx, {
            type: type,
            data: data,
            options: options
        });
    },

    // Save calculation to localStorage
    saveCalculation: function(calculatorType, data) {
        const key = `calc_${calculatorType}_${Date.now()}`;
        localStorage.setItem(key, JSON.stringify(data));
    },

    // Get saved calculations
    getSavedCalculations: function(calculatorType) {
        const saved = [];
        for (let i = 0; i < localStorage.length; i++) {
            const key = localStorage.key(i);
            if (key.startsWith(`calc_${calculatorType}_`)) {
                saved.push(JSON.parse(localStorage.getItem(key)));
            }
        }
        return saved;
    },

    // Clear saved calculations
    clearSavedCalculations: function(calculatorType) {
        const keys = [];
        for (let i = 0; i < localStorage.length; i++) {
            const key = localStorage.key(i);
            if (key.startsWith(`calc_${calculatorType}_`)) {
                keys.push(key);
            }
        }
        keys.forEach(key => localStorage.removeItem(key));
    },

    // Print results
    printResults: function(elementId) {
        const element = document.getElementById(elementId);
        if (!element) return;
        
        const printWindow = window.open('', '', 'height=600,width=800');
        printWindow.document.write('<html><head><title>Calculator Results</title>');
        printWindow.document.write('<style>body{font-family:Arial,sans-serif;padding:20px;}</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write(element.innerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.print();
    },

    // Download results as PDF (requires jsPDF)
    downloadPDF: function(elementId, filename = 'calculation.pdf') {
        if (typeof jsPDF === 'undefined') {
            console.error('jsPDF not loaded');
            return;
        }
        
        const element = document.getElementById(elementId);
        if (!element) return;
        
        const pdf = new jsPDF();
        pdf.html(element, {
            callback: function(doc) {
                doc.save(filename);
            }
        });
    },

    // Copy results to clipboard
    copyToClipboard: function(text) {
        navigator.clipboard.writeText(text).then(() => {
            this.showSuccess('message', 'Copied to clipboard!');
            setTimeout(() => this.clearMessage('message'), 3000);
        }).catch(err => {
            console.error('Failed to copy:', err);
        });
    },

    // Debounce function for input events
    debounce: function(func, wait = 300) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
};

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CalculatorCore;
}
