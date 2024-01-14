import * as monaco from 'monaco-editor';
// import editorWorker from 'monaco-editor/esm/vs/editor/editor.worker'
// import jsWorker from 'monaco-editor/esm/vs/language/typescript/ts.worker'

// window.MonacoEnvironment = {
//     getWorkerUrl: function (workerId, label) {
//         return `data:text/javascript;charset=utf-8,${encodeURIComponent(`
//               self.MonacoEnvironment = { baseUrl: '${window.location.origin}/' };
//               importScripts('${window.location.origin}/vs/base/worker/workerMain.js');
//           `)}`;
//     }
// };



window.MonacoEnvironment = {
    //последний рабочий варинат
    // getWorkerUrl: function (workerId, label) {
    //     return `data:text/javascript;charset=utf-8,${encodeURIComponent(`
    //                   self.MonacoEnvironment = {
    //                     baseUrl: 'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.21.2/min/'
    //                   };
    //                   importScripts('https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.21.2/min/vs/base/worker/workerMain.js');`
    //     )}`
    // }
    // getWorker(workerId, label) {
    //     return new Worker(new URL('monaco-editor/min/vs/base/worker/workerMain.js'), import.meta.url);
    // }
    // getWorkerUrl(workerId, label) {
    //     return new editorWorker();
    // }
}

const value = 'select * from users;'


function createDependencyProposals(range) {
    return [
        {
            label: 'SELECT',
            insertText: 'SELECT ',
            range: range
        },
        {
            label: 'SELECT_KEK',
            insertText: 'SELECT_KEK ',
            range: range
        },
        // {
        //     label: '"lodash"',
        //     kind: monaco.languages.CompletionItemKind.Function,
        //     documentation: "The Lodash library exported as Node.js modules.",
        //     insertText: '"lodash": "*"',
        //     range: range,
        // },
        // {
        //     label: '"express"',
        //     kind: monaco.languages.CompletionItemKind.Function,
        //     documentation: "Fast, unopinionated, minimalist web framework",
        //     insertText: '"express": "*"',
        //     range: range,
        // },
        // {
        //     label: '"mkdirp"',
        //     kind: monaco.languages.CompletionItemKind.Function,
        //     documentation: "Recursively mkdir, like <code>mkdir -p</code>",
        //     insertText: '"mkdirp": "*"',
        //     range: range,
        // },
        // {
        //     label: '"my-third-party-library"',
        //     kind: monaco.languages.CompletionItemKind.Function,
        //     documentation: "Describe your library here",
        //     insertText: '"${1:my-third-party-library}": "${2:1.2.3}"',
        //     insertTextRules:
        //     monaco.languages.CompletionItemInsertTextRule.InsertAsSnippet,
        //     range: range,
        // },
    ];
}

monaco.languages.registerCompletionItemProvider("sql", {
    provideCompletionItems: function (model, position) {
        var textUntilPosition = model.getValueInRange({
            startLineNumber: 1,
            startColumn: 1,
            endLineNumber: position.lineNumber,
            endColumn: position.column,
        });
        var match = textUntilPosition.match(
            // /"dependencies"\s*:\s*\{\s*("[^"]*"\s*:\s*"[^"]*"\s*,\s*)*([^"]*)?$/
            /"dependencies"\s*:\s*\{\s*("[^"]*"\s*:\s*"[^"]*"\s*,\s*)*([^"]*)?$/
        );
        // if (!match) {
        //     return { suggestions: [] };
        // }
        var word = model.getWordUntilPosition(position);
        var range = {
            startLineNumber: position.lineNumber,
            endLineNumber: position.lineNumber,
            startColumn: word.startColumn,
            endColumn: word.endColumn,
        };
        return {
            suggestions: createDependencyProposals(range),
        };
    },
});


const myEditor = monaco.editor.create(document.getElementById("container"), {
    value: value,
    language: "sql",
    automaticLayout: true,
    theme: "vs",
    // useShadowDOM: true,
    minimap: {
        enabled: false
    },
    fontSize: "16px",
});

console.log(myEditor.getModel().getValue())
