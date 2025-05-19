import '../css/web.css';
import grapesjs from 'grapesjs';

/**
 * Renders a web project using GrapesJS
 *
 * @param {string} projectData - JSON string containing the project data
 * @param {string} pageTitle - Title for the document
 * @param {string} baseUrl - Base URL for the footer link
 */
function renderWebProject(projectData, pageTitle, baseUrl) {
    // Initialize the editor
    const editor = grapesjs.init({ 
        headless: true,
        allowScripts: true 
    });
    
    try {
        editor.loadProjectData(JSON.parse(projectData));
        document.title = pageTitle;

        const html = editor.getHtml();
        const css = editor.getCss();
        const doc = new DOMParser().parseFromString(html, 'text/html');

        // Create a temporary body for batched DOM updates
        const tempBody = document.createElement('body');

        // Set body attributes
        Array.from(doc.body.attributes).forEach(attr => {
            tempBody.setAttribute(attr.name, attr.value);
        });

        // Set body content
        tempBody.innerHTML = doc.body.innerHTML;

        // Explicitly append script tags to ensure they are included
        const scripts = doc.body.getElementsByTagName('script');
        Array.from(scripts).forEach(script => {
            const newScript = document.createElement('script');
            if (script.src) {
                newScript.src = script.src;
            } else {
                newScript.textContent = script.textContent;
            }
            tempBody.appendChild(newScript);
        });

        // Add footer
        const footer = document.createElement('div');
        footer.className = 'kod-micro-footer';
        footer.innerHTML = `<a href="${baseUrl}" target="_blank">< Kod ></a>`;
        tempBody.appendChild(footer);

        // Update body in one go
        document.body.replaceWith(tempBody);

        // Update styles
        let styleElement = document.head.querySelector('style');
        if (!styleElement) {
            styleElement = document.createElement('style');
            document.head.appendChild(styleElement);
        }

        styleElement.textContent = css;
        
        // Clean up URL
        window.history.replaceState({}, document.title, 
            window.location.href.replace(/\/*\?web$/, ''));
        
    } catch (e) {
        console.error('Error loading project data:', e);
    }
}

// Export the function globally
window.renderWebProject = renderWebProject;