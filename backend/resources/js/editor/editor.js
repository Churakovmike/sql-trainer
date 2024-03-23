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
    //последний рабочий вариант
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
        {
            label: 'count',
            insertText: 'count()',
            range: range
        },
        {
            label: 'and',
            insertText: 'and',
            range: range
        },
        {
            label: 'or',
            insertText: 'or',
            range: range
        },
        {
            label: 'is null',
            insertText: 'is null',
            range: range
        },
        {
            label: 'not null',
            insertText: 'not null',
            range: range
        },
        {
            label: 'distinct',
            insertText: 'distinct()',
            range: range
        }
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

        let taskAutocompletion = [];

        window.taskAutocompletion.forEach((item) => {
            let newCompletion = {
                label: item,
                insertText: item,
                range: range
            };
            taskAutocompletion.push(newCompletion)
        });

        return {
            suggestions: createDependencyProposals(range).concat(taskAutocompletion),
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

});

function checkSolution() {
    let userSolution = window.myEditor.getModel().getValue()
    if (userSolution.length < 1) {
        document.querySelector('.js-editor-container').classList.add('error-solution')
        return;
    }
    let taskId = document.getElementsByName('task_id')[0].value

    apiRequest(`/webapi/tasks/${taskId}/check-solution`, 'POST', {solution: userSolution})
        .then(response => handleResponse(response))
}

async function handleResponse(response) {
    switch (response.status) {
        case 200:
            renderSuccessSolution(await response.json())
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
function renderSuccessSolution(data) {
    document.querySelector('.task-solution-result-title').innerHTML = ''
    document.querySelector('.task-solution-result-content').innerHTML = ''
    document.querySelector('.js-editor-container').classList.remove('error-solution')
    document.querySelector('.js-editor-container').classList.add('success-solution')
    document.querySelector('.check-solution-btn').classList.add('btn-success');
    document.querySelector('.task-solution-result-title').innerHTML = 'Хорошая работа! Задание выполнено!'
    document.querySelector('.task-solution-result-title').classList.add('success-complete');

    let templateRoot = document.querySelector('.solution-diff-container');
    let template = templateRoot.cloneNode(true)
    template.classList.remove('hidden-template')
    fillSolutionTable(data.userSolution, template.querySelector('.userSolution'));
    fillSolutionTable(data.solution, template.querySelector('.taskSolution'));
    document.querySelector('.task-solution-result-content').appendChild(template)

    document.querySelector('.check-solution-btn').textContent = 'К заданиям';
    document.querySelector('.check-solution-btn').removeEventListener('click', checkSolution);
    document.querySelector('.check-solution-btn').addEventListener('click', goToTask)
}

function goToTask() {
    window.location.href = '/tasks'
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
    let templateRoot = document.querySelector('.solution-diff-container');
    let template = templateRoot.cloneNode(true)
    template.classList.remove('hidden-template')
    fillSolutionTable(data.userSolution, template.querySelector('.userSolution'));
    fillSolutionTable(data.solution, template.querySelector('.taskSolution'));
    document.querySelector('.task-solution-result-content').appendChild(template)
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
    let csrfToken = document.querySelector('input[name="_token"]').value
    return await fetch(url, {
        method: method,
        mode: "cors",
        cache: "no-cache",
        credentials: "same-origin",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-Token": csrfToken
        },
        redirect: "follow",
        body: JSON.stringify(data),
    })
}
