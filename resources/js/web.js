import '../css/web.css';
import grapesjs from 'grapesjs';
import basicBlocks from 'grapesjs-plugin-forms';

/**
 * Renders a web project using GrapesJS
 *
 * @param {string} projectData - JSON string containing the project data
 * @param {string} pageTitle - Title for the document
 * @param {string} baseUrl - Base URL for the footer link
 */
function renderWebProject(projectData, pageTitle, baseUrl) {
    const editor = grapesjs.init({
        headless: true,
        allowScripts: true,
        plugins: [basicBlocks],
    });

    try {
        let parsedData;
        try {
            parsedData = JSON.parse(projectData);
        } catch (parseError) {
            console.error('Failed to parse project data:', parseError);
            document.body.innerHTML = '<div class="error">Error: Invalid project data</div>';
            return;
        }

        editor.loadProjectData(parsedData);
        document.title = pageTitle || 'Web Project';

        const html = editor.getHtml();
        const css = editor.getCss();

        // Inject CSS
        let styleElement = document.head.querySelector('style#kod-project-styles');
        if (!styleElement) {
            styleElement = document.createElement('style');
            styleElement.id = 'kod-project-styles';
            document.head.appendChild(styleElement);
        }
        styleElement.textContent = css;

        // Parse HTML to DOM
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');

        // Prepare script collections
        const allScripts = doc.querySelectorAll('script');
        const importMaps = [];
        const normalScripts = [];

        allScripts.forEach(script => {
            const newScript = document.createElement('script');

            // Copy all attributes
            for (const attr of script.attributes) {
                newScript.setAttribute(attr.name, attr.value);
            }

            // Add src or textContent
            if (script.src) {
                newScript.src = script.src;
            } else if (script.textContent.trim()) {
                newScript.textContent = script.textContent;
            }

            // Remove original from doc
            script.remove();

            // Categorize
            if (script.type === 'importmap') {
                importMaps.push(newScript);
            } else {
                normalScripts.push(newScript);
            }
        });

        // Set body attributes
        const newBody = document.createElement('div');
        newBody.innerHTML = doc.body.innerHTML;

        if (doc.body.hasAttributes()) {
            const attrs = doc.body.attributes;
            for (let i = 0; i < attrs.length; i++) {
                const attr = attrs[i];
                if (attr.name === 'class') {
                    const current = document.body.className.split(' ').filter(Boolean);
                    const incoming = attr.value.split(' ').filter(Boolean);
                    document.body.className = [...new Set([...current, ...incoming])].join(' ');
                } else {
                    document.body.setAttribute(attr.name, attr.value);
                }
            }
        }

        // Clear and rebuild body
        document.body.innerHTML = '';
        Array.from(newBody.children).forEach(child => {
            document.body.appendChild(child);
        });

        // Inject import maps first
        importMaps.forEach(script => {
            document.head.appendChild(script);
        });

        // Helper: inject normal scripts sequentially
        function injectScriptsSequentially(scripts) {
            if (scripts.length === 0) return;

            const script = scripts.shift();
            const next = () => injectScriptsSequentially(scripts);

            if (script.src || script.type === 'module') {
                script.onload = next;
                script.onerror = next;
                document.body.appendChild(script);
            } else {
                document.body.appendChild(script);
                next();
            }
        }

        // Delay to ensure import maps are parsed
        setTimeout(() => {
            injectScriptsSequentially(normalScripts);
        }, 0);

        // Add footer
        const footer = document.createElement('div');
        footer.className = 'kod-micro-footer';
        footer.innerHTML = `<a href="${baseUrl}" target="_blank">< Kod ></a>`;
        document.body.appendChild(footer);

        // Clean URL
        try {
            window.history.replaceState({}, document.title,
                window.location.href.replace(/\/*\?web$/, ''));
        } catch (err) {
            console.warn('Could not update URL:', err);
        }

    } catch (e) {
        console.error('Error rendering project:', e);
        document.body.innerHTML += '<div class="error">Error rendering project</div>';
    }
}

// Expose globally
window.renderWebProject = renderWebProject;