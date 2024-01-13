document.addEventListener("DOMContentLoaded", () => {
    document.querySelector('.checkSolution').addEventListener('click', checkSolution)
});

window.onload = function () {
    window.editor = CodeMirror.fromTextArea(document.getElementById('code'), {
        mode: 'text/x-mariadb',
        indentWithTabs: true,
        smartIndent: true,
        lineNumbers: true,
        matchBrackets: true,
        autofocus: true,
        extraKeys: {"Ctrl-Space": "autocomplete"},
        hintOptions: {
            tables: {
                users: ["name", "score", "birthDate"],
                countries: ["name", "population", "size"]
            }
        }
    });
};

async function checkSolution() {
    let solutionElement = document.querySelector('.CodeMirror');
    //если пустой элемент, покрывает редактор ошибками
    if (window.editor.getValue() === '') {
        solutionElement.classList.add('error-solution');
        return;
    }

    solutionElement.classList.remove('error-solution')
    let taskId = document.getElementsByName('task_id')[0].value

    apiRequest(`/webapi/tasks/${taskId}/check-solution`, 'POST', {solution: window.editor.getValue()})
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
            document.querySelector('.CodeMirror').classList.add('error-solution');
            document.querySelector('.error-solution-message').innerHTML = 'Проверьте правильность синтаксиса!'
            break;
        case 400:
            document.querySelector('.CodeMirror').classList.add('error-solution');
            document.querySelector('.error-solution-message').innerHTML = 'Ошибка при проверке задания!'
            renderErrorSolution(await response.json());
            break;
        case 401:
            window.location.href = '/login'
        case 500:
            break;
    }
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

/**
 * @param data
 * @param data.solution
 * @param data.userSolution
 */
function renderErrorSolution(data) {
    document.querySelector('.task-page__results').style.visibility = 'visible'
    fillSolutionTable(data.userSolution, document.querySelector('.userSolution'));
    fillSolutionTable(data.solution, document.querySelector('.taskSolution'));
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
