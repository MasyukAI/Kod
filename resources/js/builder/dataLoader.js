/**
 * Project data loading functionality
 */

/**
 * Load project data into editor
 * @param {Object} editor GrapesJS editor instance
 * @param {Object} config Builder configuration
 */
export function loadProjectData(editor, config) {
    if (config.projectData) {
        try {
            const data = JSON.parse(config.projectData);
            editor.loadProjectData(data);
        } catch (error) {
            console.error('Error loading project data:', error);
        }
    }
}
