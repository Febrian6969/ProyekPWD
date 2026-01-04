function sendComment(id) {
    fetch("../comments/store.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "recipe_id="+id+"&comment="+comment.value
    }).then(() => loadComment(id));
}

function loadComment(id) {
    fetch("../comments/load.php?recipe_id="+id)
        .then(r => r.text())
        .then(html => {
            document.getElementById("comments").innerHTML = html;
        });
}
