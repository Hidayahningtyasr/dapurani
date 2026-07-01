import './bootstrap';

// Import Bootstrap JavaScript
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

// Initialize Bootstrap components when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Initialize all tooltips
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    [...tooltips].map(tooltipNode => new bootstrap.Tooltip(tooltipNode));

    // Initialize all popovers
    const popovers = document.querySelectorAll('[data-bs-toggle="popover"]');
    [...popovers].map(popoverNode => new bootstrap.Popover(popoverNode));

    // Initialize all dropdowns
    const dropdowns = document.querySelectorAll('.dropdown-toggle');
    [...dropdowns].map(dropdownNode => new bootstrap.Dropdown(dropdownNode));
});

