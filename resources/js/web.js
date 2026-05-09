import '../css/web.css';
import grapesjs from 'grapesjs';
import basicBlocks from 'grapesjs-plugin-forms';

const BLOCKED_ELEMENTS = new Set(['embed', 'iframe', 'link', 'meta', 'object', 'script']);
const URL_ATTRIBUTES = new Set(['action', 'formaction', 'href', 'poster', 'src', 'xlink:href']);

/**
 * Renders a web project using GrapesJS
 *
 * @param {string} projectData - JSON string containing the project data
 * @param {string} pageTitle - Title for the document
 * @param {string} baseUrl - Base URL for the footer link
 */
function renderWebProject(projectData, pageTitle, baseUrl) {
    if (!document || !document.body) {
        console.error('Document or document.body not available');
        return;
    }

    const editor = grapesjs.init({
        headless: true,
        allowScripts: false,
        plugins: [basicBlocks],
    });

    try {
        let parsedData;
        try {
            parsedData = typeof projectData === 'string' ? JSON.parse(projectData) : (projectData ?? {});
        } catch (parseError) {
            console.error('Failed to parse project data:', parseError);
            renderErrorMessage('Error: Invalid project data');
            return;
        }

        editor.loadProjectData(parsedData ?? {});

        if (document.title !== undefined) {
            document.title = pageTitle;
        }

        const html = editor.getHtml();
        const css = sanitizeCss(editor.getCss());

        injectCss(css);

        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');

        if (!doc || !doc.body) {
            console.error('Failed to parse HTML document');
            renderErrorMessage('Error: Failed to parse HTML');
            return;
        }

        sanitizeDocument(doc);
        syncBodyAttributes(doc.body);

        const sanitizedNodes = Array.from(doc.body.childNodes).map((node) => document.importNode(node, true));

        document.body.replaceChildren(...sanitizedNodes);

        appendFooter(baseUrl);

        try {
            if (window.history && window.history.replaceState) {
                window.history.replaceState({}, document.title, window.location.href.replace(/\/*\?web$/, ''));
            }
        } catch (err) {
            console.warn('Could not update URL:', err);
        }
    } catch (e) {
        console.error('Error rendering project:', e);
        renderErrorMessage('Error rendering project');
    }
}

function injectCss(css) {
    if (!document.head) {
        return;
    }

    let styleElement = document.getElementById('web-project-styles');

    if (!styleElement) {
        styleElement = document.createElement('style');
        styleElement.id = 'web-project-styles';
        document.head.appendChild(styleElement);
    }

    styleElement.textContent = css;
}

function sanitizeDocument(doc) {
    doc.querySelectorAll(Array.from(BLOCKED_ELEMENTS).join(',')).forEach((element) => {
        element.remove();
    });

    doc.querySelectorAll('*').forEach((element) => {
        Array.from(element.attributes).forEach((attribute) => {
            if (shouldRemoveAttribute(attribute.name, attribute.value)) {
                element.removeAttribute(attribute.name);
                return;
            }

            const sanitizedValue = sanitizeAttributeValue(attribute.name, attribute.value);

            if (sanitizedValue === null || sanitizedValue === '') {
                element.removeAttribute(attribute.name);
                return;
            }

            if (sanitizedValue !== attribute.value) {
                element.setAttribute(attribute.name, sanitizedValue);
            }
        });
    });
}

function syncBodyAttributes(sourceBody) {
    const currentClasses = document.body.className.split(' ').filter(Boolean);
    const incomingClasses = (sourceBody.getAttribute('class') || '').split(' ').filter(Boolean);

    document.body.className = [...new Set([...currentClasses, ...incomingClasses])].join(' ');

    Array.from(sourceBody.attributes).forEach((attribute) => {
        if (attribute.name === 'class' || shouldRemoveAttribute(attribute.name, attribute.value)) {
            return;
        }

        const sanitizedValue = sanitizeAttributeValue(attribute.name, attribute.value);

        if (sanitizedValue !== null && sanitizedValue !== '') {
            document.body.setAttribute(attribute.name, sanitizedValue);
        }
    });
}

function sanitizeCss(css) {
    if (!css) {
        return '';
    }

    return css
        .replace(/@import[^;]+;?/gi, '')
        .replace(/expression\s*\([^)]*\)/gi, '')
        .replace(/behavior\s*:[^;]+;?/gi, '')
        .replace(/url\s*\(\s*(["'])?\s*(javascript|vbscript|data:text\/html)[^)]*\)/gi, 'url()');
}

function shouldRemoveAttribute(name, value) {
    return /^on/i.test(name) || name.toLowerCase() === 'srcdoc' || hasBlockedUrl(name, value);
}

function sanitizeAttributeValue(name, value) {
    if (value == null) {
        return null;
    }

    if (name.toLowerCase() === 'style') {
        return sanitizeCss(value);
    }

    if (URL_ATTRIBUTES.has(name.toLowerCase()) && hasBlockedProtocol(value)) {
        return null;
    }

    return value;
}

function hasBlockedUrl(name, value) {
    return URL_ATTRIBUTES.has(name.toLowerCase()) && hasBlockedProtocol(value);
}

function hasBlockedProtocol(value) {
    return /^\s*(javascript|vbscript|data:text\/html)/i.test(value);
}

function appendFooter(baseUrl) {
    const footer = document.createElement('div');
    footer.className = 'kod-micro-footer';

    const link = document.createElement('a');
    link.href = baseUrl;
    link.target = '_blank';
    link.rel = 'noopener noreferrer';
    link.textContent = '< Kod >';

    footer.appendChild(link);
    document.body.appendChild(footer);
}

function renderErrorMessage(message) {
    const errorElement = document.createElement('div');
    errorElement.className = 'error';
    errorElement.textContent = message;
    document.body.appendChild(errorElement);
}

function initRenderedWebProject() {
    const projectRoot = document.getElementById('web-project-root');
    const projectDataTemplate = document.getElementById('web-project-data');

    if (!projectRoot || !projectDataTemplate) {
        return;
    }

    const serializedProjectData = projectDataTemplate.textContent?.trim() || 'null';
    const pageTitle = projectRoot.dataset.pageTitle || document.title;
    const baseUrl = projectRoot.dataset.baseUrl || window.location.origin;

    try {
        const projectData = JSON.parse(serializedProjectData);
        renderWebProject(projectData, pageTitle, baseUrl);
    } catch (error) {
        console.error('Failed to initialize rendered project:', error);
        renderErrorMessage('Error: Project renderer not available');
    } finally {
        document.getElementById('app-loading')?.remove();
    }
}

if (typeof window !== 'undefined') {
    window.renderWebProject = renderWebProject;
}

if (document.readyState === 'complete' || document.readyState === 'interactive') {
    setTimeout(initRenderedWebProject, 1);
} else {
    document.addEventListener('DOMContentLoaded', initRenderedWebProject);
}
