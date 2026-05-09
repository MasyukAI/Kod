/**
 * Configuration helper functions
 */

/**
 * Get configuration from global object
 * @returns {Object} Configuration object
 */
export function getConfig() {
    return window.builderConfig || {};
}

/**
 * Set page title
 * @param {Object} config Configuration object
 */
export function setPageTitle(config) {
    if (config.pageTitle) {
        document.title = config.pageTitle;
    }
}
