// ===================================
// EMAIL TEMPLATE MANAGEMENT WITH EDITABLE PREVIEW
// ===================================

// Shared configuration for Email Variables
const EMAIL_VARIABLES = {
    'sendername': '👤 Nom',
    'senderemail': '📧 Email',
    'senderphone': '📞 Téléphone',
    'sendertopic': '📋 Sujet',
    'sendermessage': '💬 Message'
};

// Helper: Create HTML for a variable pill
function createPillHtml(varName) {
    const label = EMAIL_VARIABLES[varName] || varName;
    return `<span data-original-var="${varName}" contenteditable="false" style="display:inline-block;background:#10b981;color:white;padding:2px 8px;border-radius:12px;font-size:12px;font-weight:bold;margin:0 2px;white-space:nowrap;user-select:none;cursor:default;vertical-align:middle;">${label}</span>`;
}

// Helper: Transform all {{variables}} in HTML to styled pills
function getHtmlWithPills(html) {
    let htmlWithPills = html;

    // Replace each variable with a styled pill
    Object.keys(EMAIL_VARIABLES).forEach(varName => {
        const regex = new RegExp(`\\{\\{${varName}\\}\\}`, 'g');
        htmlWithPills = htmlWithPills.replace(regex, createPillHtml(varName));
    });

    return htmlWithPills;
}

// Switch between email template tabs
window.switchEmailTemplate = function (type) {
    document.querySelectorAll('.email-template-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    document.getElementById(`tab-${type}`).classList.add('active');

    document.querySelectorAll('.template-editor').forEach(editor => {
        editor.classList.add('hidden');
    });
    document.getElementById(`template-${type}`).classList.remove('hidden');
};

// Switch between views (code, wysiwyg/preview, final preview)
window.switchView = function (type, view) {
    // Update view tabs
    document.querySelectorAll(`[id^="view-tab-${type}-"]`).forEach(tab => {
        tab.classList.remove('active');
    });
    document.getElementById(`view-tab-${type}-${view}`).classList.add('active');

    // Update views
    document.querySelectorAll(`[id^="view-${type}-"]`).forEach(viewEl => {
        viewEl.classList.add('hidden');
    });
    document.getElementById(`view-${type}-${view}`).classList.remove('hidden');

    // Load HTML into iframe when switching to WYSIWYG view
    if (view === 'wysiwyg') {
        const codeEditor = document.getElementById(`email-html-code-${type}`);
        const iframe = document.getElementById(`email-wysiwyg-${type}`);

        if (iframe && codeEditor && codeEditor.value) {
            const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;

            // Remove any potential old listeners by replacing body (nuclear, but safe for iframe init)
            // Actually document.open/write/close does this.

            // Write content with styled pills
            iframeDoc.open();
            iframeDoc.write(getHtmlWithPills(codeEditor.value));
            iframeDoc.close();

            // Make body editable
            if (iframeDoc.body) {
                iframeDoc.body.contentEditable = 'true';
                iframeDoc.body.style.minHeight = '400px';
                iframeDoc.body.style.fontFamily = 'Arial, sans-serif';

                // Save selection on cursor movement or blur so we can restore it
                const saveSelection = () => {
                    const sel = iframeDoc.getSelection();
                    if (sel && sel.rangeCount > 0) {
                        const range = sel.getRangeAt(0);
                        if (range.startContainer === iframeDoc.body || iframeDoc.body.contains(range.startContainer)) {
                            iframe._savedSelection = {
                                startContainer: range.startContainer,
                                startOffset: range.startOffset,
                                endContainer: range.endContainer,
                                endOffset: range.endOffset
                            };
                        }
                    }
                };

                iframeDoc.addEventListener('selectionchange', saveSelection);

                // Add sync listener
                const verifyAndSync = () => {
                    // Always get fresh document reference
                    const currentDoc = iframe.contentDocument || iframe.contentWindow.document;
                    let currentHtml = currentDoc.documentElement.outerHTML;

                    // Revert pills to original variables
                    Object.keys(EMAIL_VARIABLES).forEach(varName => {
                        const regex = new RegExp(`<span[^>]*data-original-var="${varName}"[^>]*>.*?<\\/span>`, 'g');
                        currentHtml = currentHtml.replace(regex, `{{${varName}}}`);
                    });

                    // Remove contenteditable attributes
                    currentHtml = currentHtml.replace(/\scontenteditable(=["']?\w+["']?)?/gi, '');

                    // Ensure DOCTYPE exists
                    if (!currentHtml.trim().toLowerCase().startsWith('<!doctype')) {
                        currentHtml = '<!DOCTYPE html>' + currentHtml;
                    }

                    // Update value ONLY - DO NOT DISPATCH INPUT EVENT
                    // Dispatching input triggers legacy listeners in admin.js which corrupt HTML
                    codeEditor.value = currentHtml;
                };

                // Sync on input
                iframeDoc.body.addEventListener('input', verifyAndSync);
            }
        }
    } else if (view === 'preview') {
        refreshPreview(type);
    }
};

// Insert variable at cursor
window.insertVariable = function (type, variable) {
    // Check if we are in WYSIWYG mode
    const currentView = document.querySelector(`[id^="view-tab-${type}-"].active`)?.id.replace(`view-tab-${type}-`, '');

    if (currentView === 'wysiwyg') {
        // Insert directly into the iframe
        const iframe = document.getElementById(`email-wysiwyg-${type}`);
        if (iframe) {
            const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;

            iframe.contentWindow.focus();

            // Restore selection or default to end
            let range;
            if (iframe._savedSelection) {
                try {
                    const sel = iframeDoc.getSelection();
                    range = iframeDoc.createRange();
                    range.setStart(iframe._savedSelection.startContainer, iframe._savedSelection.startOffset);
                    range.setEnd(iframe._savedSelection.endContainer, iframe._savedSelection.endOffset);
                    sel.removeAllRanges();
                    sel.addRange(range);
                } catch (e) {
                    console.error('Failed to restore selection', e);
                }
            }

            if (!range) {
                const sel = iframeDoc.getSelection();
                if (sel.rangeCount > 0) {
                    range = sel.getRangeAt(0);
                } else {
                    range = iframeDoc.createRange();
                    range.selectNodeContents(iframeDoc.body);
                    range.collapse(false);
                }
            }

            // DOM Insertion (prevents block breaking)
            const pillSpan = iframeDoc.createElement('span');
            const label = EMAIL_VARIABLES[variable] || variable;

            // styles aligned with createPillHtml
            pillSpan.setAttribute('data-original-var', variable);
            pillSpan.setAttribute('contenteditable', 'false');
            pillSpan.style.cssText = 'display:inline-block;background:#10b981;color:white;padding:2px 8px;border-radius:12px;font-size:12px;font-weight:bold;margin:0 2px;white-space:nowrap;user-select:none;cursor:default;vertical-align:middle;';
            pillSpan.textContent = label;

            range.deleteContents();
            range.insertNode(pillSpan);

            // Insert space after
            const spaceNode = iframeDoc.createTextNode('\u00A0');
            range.setStartAfter(pillSpan);
            range.setEndAfter(pillSpan);
            range.insertNode(spaceNode);

            // Move cursor after space
            range.setStartAfter(spaceNode);
            range.setEndAfter(spaceNode);

            const sel = iframeDoc.getSelection();
            sel.removeAllRanges();
            sel.addRange(range);

            // Trigger sync
            iframeDoc.body.dispatchEvent(new Event('input', { bubbles: true }));
        }
    } else {
        // Insert into Code Editor
        const codeEditor = document.getElementById(`email-html-code-${type}`);
        const variableTag = `{{${variable}}}`;

        // Insert at cursor position in code editor
        const startPos = codeEditor.selectionStart;
        const endPos = codeEditor.selectionEnd;
        const textBefore = codeEditor.value.substring(0, startPos);
        const textAfter = codeEditor.value.substring(endPos);

        codeEditor.value = textBefore + variableTag + textAfter;

        // Move cursor after inserted variable
        codeEditor.selectionStart = codeEditor.selectionEnd = startPos + variableTag.length;
        codeEditor.focus();
    }
};

// Refresh preview with fake data
window.refreshPreview = function (type) {
    const subject = document.getElementById(`email-subject-${type}`).value;
    const code = document.getElementById(`email-html-code-${type}`).value;

    // Fake data for preview
    const fakeData = {
        '{{sendername}}': 'Jean Dupont',
        '{{senderemail}}': 'jean.dupont@example.com',
        '{{senderphone}}': '+33 6 12 34 56 78',
        '{{sendertopic}}': 'Réservation pour 4 personnes',
        '{{sendermessage}}': 'Bonjour,<br><br>Je souhaite réserver une table pour 4 personnes ce samedi soir à 20h.<br><br>Merci d\'avance,<br>Jean Dupont'
    };

    // Replace variables
    let previewHtml = code;
    for (const [variable, value] of Object.entries(fakeData)) {
        previewHtml = previewHtml.replace(new RegExp(variable.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'g'), value);
    }

    // Update preview elements
    document.getElementById(`preview-subject-${type}`).textContent = subject;
    document.getElementById(`preview-html-${type}`).innerHTML = previewHtml;
};
