// Search club names, categories and descriptions without reloading.
function filterClubs() {
    var search = document.getElementById("club-search").value.toLowerCase().trim();
    var category = document.getElementById("club-category").value;
    var cards = document.querySelectorAll(".club-card");
    var count = 0;
    for (var i = 0; i < cards.length; i++) {
        var card = cards[i];
        var text = (card.dataset.name + " " + card.dataset.category + " " + card.dataset.description).toLowerCase();
        var match = text.indexOf(search) !== -1 && (category === "" || card.dataset.category === category);
        card.hidden = !match;
        if (match) { count++; }
    }
    document.getElementById("club-count").textContent = count + " clubs";
    document.getElementById("no-clubs").hidden = count !== 0;
}
function closeClubInfo() {
    var panel = document.getElementById("club-info");
    if (panel.clubRequest) {
        var request = panel.clubRequest;
        panel.clubRequest = null;
        request.abort();
    }
    panel.hidden = true;
}
