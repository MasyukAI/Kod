/**
 * Command registration and handlers for GrapesJS editor
 */
import { getCsrfToken } from './utils';

/**
 * Register editor commands
 * @param {Object} editor GrapesJS editor instance
 * @param {Object} config Builder configuration
 */
export function registerCommands(editor, config) {
    // Register save command
    editor.Commands.add('save-db', {
        run(editor, sender) {
            if (sender) sender.set('active', false);
            handleSave(editor, config);
        },
    });
}

/**
 * Handle save command
 * @param {Object} editor GrapesJS editor instance
 * @param {Object} config Builder configuration
 */
async function handleSave(editor, config) {
    const data = editor.getProjectData();

    try {
        const response = await fetch(config.actionUrl, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
            },
            body: JSON.stringify({ projectData: data }),
        });

        if (response.ok) {
            alert('Saved!');
        } else {
            alert('Error saving');
        }
    } catch (error) {
        console.error('Save error:', error);
        alert('Network error');
    }
}

/**
 * Register editor panels
 * @param {Object} editor GrapesJS editor instance
 */
export function registerPanels(editor) {
    // Add save button to options panel
    editor.Panels.addButton('options', [
        {
            id: 'save-db',
            label: 'Save',
            className: 'text-sm pt-1.5',
            command: 'save-db',
            attributes: {
                viewBox: '0 0 24 24',
                title: 'Save Changes',
            },
        },
    ]);
}
