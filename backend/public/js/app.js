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
    let solutionElement = document.getElementsByName('code');
    //пустой элемент, покрывает элемент ошибками
    if (solutionElement[0].value === '') {
        solutionElement[0].classList.add('error-solution');
    }

    solutionElement[0].classList.remove('error-solution')
    let userSolution = document.getElementsByName('code')[0].value;
    let taskId = document.getElementsByName('task_id')[0].value
    console.log(window.editor.getValue())

    apiRequest(`/webapi/tasks/${taskId}/check-solution`, 'POST', {solution: window.editor.getValue()})
        .then(response => handleResponse(response))
}

function handleResponse(response) {
    console.log(response);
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
