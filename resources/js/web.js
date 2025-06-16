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
    // Add safety checks
    if (!document || !document.body) {
        console.error('Document or document.body not available');
        return;
    }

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
            if (document.body) {
                document.body.innerHTML = '<div class="error">Error: Invalid project data</div>';
            }
            return;
        }

        editor.loadProjectData(parsedData);
        
        if (document.title !== undefined) {
            document.title = pageTitle;
        }

        const html = editor.getHtml();
        const css = editor.getCss();

        // Inject CSS
        if (document.head) {
            let styleElement = document.head.querySelector('style');
            if (!styleElement) {
                styleElement = document.createElement('style');
                document.head.appendChild(styleElement);
            }
            styleElement.textContent = css;
        }

        // Parse HTML with safety checks
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        
        // Safety check for parsed document
        if (!doc || !doc.body) {
            console.error('Failed to parse HTML document');
            if (document.body) {
                document.body.innerHTML = '<div class="error">Error: Failed to parse HTML</div>';
            }
            return;
        }

        // Inject content body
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

        document.body.innerHTML = '';
        Array.from(newBody.children).forEach(child => {
            document.body.appendChild(child);
        });

        // Inject scripts safely
        processAndInjectScripts(doc);

        // Add footer
        const footer = document.createElement('div');
        footer.className = 'kod-micro-footer';
        footer.innerHTML = `<a href="${baseUrl}" target="_blank">< Kod ></a>`;
        document.body.appendChild(footer);

        // Clean URL
        try {
            if (window.history && window.history.replaceState) {
                window.history.replaceState({}, document.title,
                    window.location.href.replace(/\/*\?web$/, ''));
            }
        } catch (err) {
            console.warn('Could not update URL:', err);
        }

    } catch (e) {
        console.error('Error rendering project:', e);
        if (document.body) {
            document.body.innerHTML += '<div class="error">Error rendering project</div>';
        }
    }
}

/**
 * Safely processes and injects scripts in correct order
 * Handles importmap, modules, externals, and inline
 */
function processAndInjectScripts(doc) {
    // Safety checks
    if (!doc || !doc.querySelectorAll) {
        console.warn('Invalid document passed to processAndInjectScripts');
        return;
    }

    if (!document || !document.head || !document.body) {
        console.warn('Main document not ready for script injection');
        return;
    }

    const allScripts = Array.from(doc.querySelectorAll('script'));
    const importMapScripts = [];
    const externalScripts = [];
    const moduleScripts = [];
    const inlineScripts = [];

    // Temporarily disabled script filtering and sequential loading
    allScripts.forEach(script => {
        if (!script) return; // Safety check
        
        const newScript = document.createElement('script');

        // Copy attributes
        if (script.attributes) {
            for (const attr of script.attributes) {
                newScript.setAttribute(attr.name, attr.value);
            }
        }

        // Content
        if (script.src) {
            newScript.src = script.src;
        } else if (script.textContent && script.textContent.trim()) {
            newScript.textContent = script.textContent;
        }

        // Remove from doc
        if (script.remove) {
            script.remove();
        }

        // Inject all scripts directly
        if (document.body) {
             document.body.appendChild(newScript);
        } else if (document.head && newScript.type === 'importmap') { // importmap still needs to be in head
             document.head.appendChild(newScript);
        } else if (document.head) { // other scripts can also go to head if body not ready, though less ideal
             document.head.appendChild(newScript);
        }

        // Original categorization and loading logic commented out for temporary full script loading:
        /*
        // Sort
        if (newScript.type === 'importmap') {
            importMapScripts.push(newScript);
        } else if (newScript.type === 'module') {
            moduleScripts.push(newScript);
        } else if (newScript.src) {
            externalScripts.push(newScript);
        } else {
            inlineScripts.push(newScript);
        }
        */
    });

    /*
    // 1. Inject import maps immediately
    importMapScripts.forEach(s => {
        if (document.head) {
            document.head.appendChild(s);
        }
    });

    // 2. Load external scripts (src) sequentially
    function loadScriptsSequentially(scripts, callback) {
        if (!scripts.length) {
            if (callback) callback();
            return;
        }

        const script = scripts.shift();
        script.onload = () => loadScriptsSequentially(scripts, callback);
        script.onerror = () => {
            console.warn('Failed to load script:', script.src);
            loadScriptsSequentially(scripts, callback);
        };
        
        if (document.head) {
            document.head.appendChild(script);
        }
    }

    // 3. Once externals are ready, load inline and modules
    loadScriptsSequentially([...externalScripts], () => {
        // Inline scripts
        inlineScripts.forEach(s => {
            if (document.body) {
                document.body.appendChild(s);
            }
        });

        // Module scripts
        moduleScripts.forEach(s => {
            if (document.body) {
                document.body.appendChild(s);
            }
        });
    });
    */
}

// Expose globally
if (typeof window !== 'undefined') {
    window.renderWebProject = renderWebProject;
}