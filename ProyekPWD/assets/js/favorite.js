function toggleFav(id) {
    fetch("../favorites/toggle.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "recipe_id=" + id
    });
}
