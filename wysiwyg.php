<style>
.wysiwyg {
    width: 100%;
    border: 1px solid #ccc;
    border-radius: 6px;
    overflow: hidden;
    font-family: Arial, sans-serif;
}

.wysiwyg-toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    padding: 8px;
    background: #f3f3f3;
    border-bottom: 1px solid #ccc;
}

.wysiwyg-toolbar button {
    min-width: 34px;
    height: 32px;
    padding: 4px 9px;
    border: 1px solid #ccc;
    background: white;
    color: #6f6275;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
}

.wysiwyg-toolbar button:hover {
    background: #e2e2e2;
}

.wysiwyg-toolbar button.active {
    background: #d5e5ff;
    border-color: #6095dc;
}

.wysiwyg-editor {
    min-height: 300px;
    padding: 15px;
    outline: none;
    overflow-wrap: anywhere;
    line-height: 1.5;
}

.wysiwyg-editor:focus {
    background: #fff;
}

.wysiwyg-editor img {
    max-width: 100%;
    height: auto;
}

.wysiwyg-editor table {
    width: 100%;
    border-collapse: collapse;
    margin: 10px 0;
}

.wysiwyg-editor td,
.wysiwyg-editor th {
    border: 1px solid #999;
    padding: 8px;
    min-width: 40px;
}

.wysiwyg-editor th {
    background: #eee;
}

.wysiwyg-source {
    display: none;
    width: 100%;
    min-height: 300px;
    padding: 15px;
    box-sizing: border-box;
    border: 0;
    resize: vertical;
    outline: none;
    font-family: monospace;
    font-size: 13px;
}

.wysiwyg-footer {
    padding: 6px 10px;
    background: #f3f3f3;
    border-top: 1px solid #ccc;
    font-size: 12px;
    color: #666;
    text-align: right;
}

.wysiwyg-footer button {
    border: 0;
    background: transparent;
    cursor: pointer;
    color: #2465a8;
}

</style>

<div class="wysiwyg" id="wysiwyg">

    <!-- Toolbar -->
    <div class="wysiwyg-toolbar">

        <button type="button" data-command="bold"
            title="Fett"><b>B</b></button>

        <button type="button" data-command="italic"
            title="Kursiv"><i>I</i></button>

        <button type="button" data-command="underline"
            title="Unterstrichen"><u>U</u></button>

        <button type="button" data-command="strikeThrough"
            title="Durchgestrichen"><s>S</s></button>

        <span>|</span>

        <button type="button" data-command="justifyLeft"
            title="Linksbündig">☰ ←</button>

        <button type="button" data-command="justifyCenter"
            title="Zentriert">☰</button>

        <button type="button" data-command="justifyRight"
            title="Rechtsbündig">→ ☰</button>

        <span>|</span>

        <button type="button" id="insertLink"
            title="Link einfügen">🔗</button>

        <button type="button" id="insertImage"
            title="Bild einfügen">🖼</button>

        <button type="button" id="insertTable"
            title="Tabelle einfügen">▦</button>

        <span>|</span>

        <button type="button" id="toggleHTML"
            title="HTML-Ansicht">HTML</button>

    </div>

    <!-- Visueller Editor -->
    <div class="wysiwyg-editor"
         id="editor"
         contenteditable="true">
        <p>Hier deinen Text eingeben ...</p>
    </div>

    <!-- HTML-Ansicht -->
    <textarea
        class="wysiwyg-source"
        id="source"
        spellcheck="false"></textarea>

    <div class="wysiwyg-footer">
        <span id="editorStatus">WYSIWYG-Editor &copy; <a href="https://shadowanqel.carrd.co/">ShadowAnqel Project</a></span>
    </div>

</div>

<script>

const editor = document.getElementById('editor');
const source = document.getElementById('source');
const toggleHTML = document.getElementById('toggleHTML');

let htmlMode = false;
let savedRange = null;

// Cursorposition speichern
function saveSelection() {
    const selection = window.getSelection();

    if (selection.rangeCount > 0 &&
        editor.contains(selection.anchorNode)) {
        savedRange = selection.getRangeAt(0).cloneRange();
    }
}

// Cursorposition wiederherstellen
function restoreSelection() {
    if (!savedRange) {
        editor.focus();
        return;
    }

    const selection = window.getSelection();
    selection.removeAllRanges();
    selection.addRange(savedRange);
    editor.focus();
}

// Editorbefehle
document.querySelectorAll('[data-command]').forEach(button => {

    button.addEventListener('click', () => {

        restoreSelection();

        document.execCommand(
            button.dataset.command,
            false,
            null
        );

        editor.focus();
        saveSelection();
    });

});

// Link einfügen
document.getElementById('insertLink')
.addEventListener('click', () => {

    restoreSelection();

    const url = prompt('URL eingeben:');

    if (!url) return;

    try {
        const parsed = new URL(url);

        if (!['http:', 'https:', 'mailto:'].includes(parsed.protocol)) {
            throw new Error('Ungültiges Protokoll');
        }

        document.execCommand('createLink', false, url);

        editor.querySelectorAll('a').forEach(link => {
            if (link.getAttribute('href') === url) {
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
            }
        });

    } catch (error) {
        alert('Bitte eine gültige URL eingeben.');
    }

    editor.focus();
    saveSelection();
});

// Bild einfügen
document.getElementById('insertImage')
.addEventListener('click', () => {

    restoreSelection();

    const url = prompt('Bild-URL eingeben:');

    if (!url) return;

    try {
        const parsed = new URL(url);

        if (!['http:', 'https:'].includes(parsed.protocol)) {
            throw new Error('Ungültiges Protokoll');
        }

        const img = document.createElement('img');
        img.src = parsed.href;
        img.alt = 'Eingefügtes Bild';

        const selection = window.getSelection();

        if (selection.rangeCount) {
            const range = selection.getRangeAt(0);
            range.deleteContents();
            range.insertNode(img);
            range.setStartAfter(img);
            range.collapse(true);
            selection.removeAllRanges();
            selection.addRange(range);
        } else {
            editor.appendChild(img);
        }

    } catch (error) {
        alert('Bitte eine gültige Bild-URL eingeben.');
    }

    editor.focus();
    saveSelection();
});

// Tabelle einfügen
document.getElementById('insertTable')
.addEventListener('click', () => {

    restoreSelection();

    let rows = parseInt(prompt('Anzahl der Zeilen:', '3'));
    let cols = parseInt(prompt('Anzahl der Spalten:', '3'));

    if (!Number.isInteger(rows) ||
        !Number.isInteger(cols) ||
        rows < 1 || cols < 1 ||
        rows > 30 || cols > 20) {
        alert('Bitte gültige Werte eingeben (1–30 Zeilen, 1–20 Spalten).');
        return;
    }

    let table = document.createElement('table');
    let tbody = document.createElement('tbody');

    for (let i = 0; i < rows; i++) {

        let tr = document.createElement('tr');

        for (let j = 0; j < cols; j++) {

            let td = document.createElement('td');
            td.innerHTML = '&nbsp;';

            tr.appendChild(td);
        }

        tbody.appendChild(tr);
    }

    table.appendChild(tbody);

    const selection = window.getSelection();

    if (selection.rangeCount) {

        const range = selection.getRangeAt(0);
        range.deleteContents();
        range.insertNode(table);

        range.setStartAfter(table);
        range.collapse(true);

        selection.removeAllRanges();
        selection.addRange(range);

    } else {
        editor.appendChild(table);
    }

    editor.focus();
    saveSelection();

});

// HTML-Ansicht umschalten
toggleHTML.addEventListener('click', () => {

    htmlMode = !htmlMode;

    if (htmlMode) {

        source.value = editor.innerHTML;

        editor.style.display = 'none';
        source.style.display = 'block';

        toggleHTML.classList.add('active');

        document.getElementById('editorStatus').textContent =
            'HTML-Quellcode';

    } else {

        editor.innerHTML = source.value;

        source.style.display = 'none';
        editor.style.display = 'block';

        toggleHTML.classList.remove('active');

        document.getElementById('editorStatus').textContent =
            'Visueller Editor';
    }

});

// Cursorposition beobachten
editor.addEventListener('keyup', saveSelection);
editor.addEventListener('mouseup', saveSelection);
editor.addEventListener('input', saveSelection);

// Inhalt für PHP-Formulare abrufen
function getEditorContent() {

    return htmlMode ? source.value : editor.innerHTML;

}

</script>
