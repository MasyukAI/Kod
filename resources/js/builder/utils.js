/**
 * Utility functions for GrapesJS builder
 */

/**
 * Escape name for use as selector
 * @param {string} name The name to escape
 * @returns {string} The escaped name
 */
export function escapeName(name) {
    return `${name}`.trim().replace(/([^a-z0-9\w-:/]+)/gi, '-');
}

/**
 * Get CSRF token from meta tag
 * @returns {string} The CSRF token
 */
export function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content;
}
