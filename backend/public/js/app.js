document.addEventListener("DOMContentLoaded", () => {
    document.querySelector('.checkSolution').addEventListener('click', checkSolution)
});

window.onload = function() {
    var mime = 'text/x-mariadb';
    // get mime type
    if (window.location.href.indexOf('mime=') > -1) {
        mime = window.location.href.substr(window.location.href.indexOf('mime=') + 5);
    }
    window.editor = CodeMirror.fromTextArea(document.getElementById('code'), {
        mode: mime,
        indentWithTabs: true,
        smartIndent: true,
        lineNumbers: true,
        matchBrackets : true,
        autofocus: true,
        extraKeys: {"Ctrl-Space": "autocomplete"},
        hintOptions: {tables: {
                users: ["name", "score", "birthDate"],
                countries: ["name", "population", "size"]
        }}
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
            console.log('успешно')
            break;
        case 422:
            console.log('ошибка валидации')
            break;
        case 400:
            renderErrorSolution(await response.json());
            break;
        case 500:
            console.log('еб твою')
            break;
    }

    let data = await response.json();
    console.log(data);
    console.log('хендлим респонз')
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

function renderErrorSolution(userSolution, solution) {

}
