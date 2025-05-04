document.addEventListener("DOMContentLoaded", function () {
    let offset = 3;

    document.getElementById("voirPlus").addEventListener("click", function () {
        fetch("/ajax/charger_plus.php?offset=" + offset)
            .then(response => response.text())
            .then(data => {
                document.getElementById("recettes-list").insertAdjacentHTML("beforeend", data);
                offset += 3;
            })
            .catch(error => {
                console.error("Erreur AJAX :", error);
            });
    });
});
