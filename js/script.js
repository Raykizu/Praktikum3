document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("searchInput");

    if (!searchInput) return;

    searchInput.addEventListener("keyup", function () {

        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll("tbody tr");

        rows.forEach(function (row) {

            const rowText = row.innerText.toLowerCase();

            if (rowText.includes(keyword)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }

        });

    });

});