/**
 * Configuration management for GrapesJS builder
 */

/**
 * Get the builder configuration from the global object
 * @returns {Object} The builder configuration
 */
export function getConfig() {
  return window.builderConfig || {};
}

/**
 * Set the page title based on configuration
 * @param {Object} config The builder configuration
 */
export function setPageTitle(config) {
  document.title = config.pageTitle;
}