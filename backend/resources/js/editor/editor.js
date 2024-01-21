import * as monaco from 'monaco-editor';
import data from "bootstrap/js/src/dom/data.js";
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

const value = 'select name from products;'

function createDependencyProposals(range) {
    return [
        {
            label: 'SELECT',
            insertText: 'SELECT ',
            range: range
        },
        {
            label: 'WHERE',
            insertText: 'WHERE ',
            range: range
        },
        {
            label: 'FROM',
            insertText: 'FROM ',
            range: range
        },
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

document.addEventListener("DOMContentLoaded", () => {
     window.myEditor = monaco.editor.create(document.getElementById("task-container"), {
        value: value,
        language: "sql",
        automaticLayout: true,
        theme: "vs",
        // useShadowDOM: true,
        minimap: {
            enabled: false
        },
        fontSize: "16px",
        // scrollbar: {
        //     vertical:"hidden",
        //     horizontal: "hidden",
        //     handleMouseWheel:false,
        // },
        // overviewRulerLanes: 0,
        wordWrap: 'on',
    });
    document.querySelector('.check-solution-btn').addEventListener('click', checkSolution)
    console.log(myEditor.getModel().getValue())

});

function checkSolution() {
    let userSolution = window.myEditor.getModel().getValue()
    let taskId = document.getElementsByName('task_id')[0].value
    console.log(value, taskId)

    apiRequest(`/webapi/tasks/${taskId}/check-solution`, 'POST', {solution: userSolution})
        .then(response => handleResponse(response))
}

async function handleResponse(response) {
    switch (response.status) {
        case 200:
            document.querySelector('.error-solution-message').innerHTML = 'Задание успешно решено! <a href="/tasks" class="button" style="color: white">Обратно к списку заданий</a>'
            document.querySelector('.checkSolution').remove()
            document.querySelector('.task-page__results').style.visibility = 'hidden'
            break;
        case 422:
            renderBusinessLogicException(await response.json());
            break;
        case 400:
            renderErrorSolution(await response.json());
            break;
        case 401:
            window.location.href = '/login'
        case 500:
            break;
    }
}

/**
 * @param data
 * @param data.solution
 * @param data.userSolution
 */
function renderErrorSolution(data) {
    document.querySelector('.task-solution-result-title').innerHTML = ''
    document.querySelector('.task-solution-result-content').innerHTML = ''
    document.querySelector('.js-editor-container').classList.add('error-solution')
    document.querySelector('.task-solution-result-title').innerHTML = "Результат запроса отличается от ожидаемого:"
    createTableDiffTemplate()
    fillSolutionTable(data.userSolution, document.querySelector('.userSolution'));
    fillSolutionTable(data.solution, document.querySelector('.taskSolution'));
}

function createTableDiffTemplate() {
    let template = document.querySelector('.task-page__results');
    console.log(template)
}

function fillSolutionTable(solution, tableRoot) {
    let resultContainer = tableRoot.querySelector('.table-results__table');
    resultContainer.innerHTML = '';
    for (let i = 0; i < solution.length; i++) {
        if (i === 0) {
            let head = document.createElement('tr')
            head.classList.add('table-results__row');
            for (const [key, value] of Object.entries(solution[i])) {
                let headCell = document.createElement('th')
                headCell.classList.add('table-results__item')
                headCell.innerHTML = key;
                head.appendChild(headCell)
                resultContainer.appendChild(head)
            }
        }

        let resultRow = document.createElement('tr')
        resultRow.classList.add('table-results__row')
        for (const [key, value] of Object.entries(solution[i])) {
            let resultCell = document.createElement('td')
            resultCell.classList.add('table-results__item')
            resultCell.innerHTML = value;
            resultRow.appendChild(resultCell)
            resultContainer.appendChild(resultRow)
        }
    }
}

function renderBusinessLogicException(data) {
    document.querySelector('.task-solution-result-title').innerHTML = ''
    document.querySelector('.task-solution-result-content').innerHTML = ''
    document.querySelector('.js-editor-container').classList.add('error-solution')
    document.querySelector('.task-solution-result-title').innerHTML = "Запрос вернулся с ошибокой:"
    document.querySelector('.task-solution-result-content').innerHTML = data.message
}

async function apiRequest(url, method, data) {
    return await fetch(url, {
        method: method,
        mode: "cors",
        cache: "no-cache",
        credentials: "same-origin",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
        },
        redirect: "follow",
        body: JSON.stringify(data)
    })
}
