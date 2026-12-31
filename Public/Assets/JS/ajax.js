function getClub(id) {
    var panel = document.getElementById("club-info");
    if (panel.clubRequest) {
        var previous = panel.clubRequest;
        panel.clubRequest = null;
        previous.abort();
    }

    var name = document.getElementById("ajax-name");
    var category = document.getElementById("ajax-category");
    var description = document.getElementById("ajax-description");
    var notice = document.getElementById("ajax-notice");
    var link = document.getElementById("ajax-link");

    panel.hidden = false;
    name.textContent = "Loading club details...";
    category.textContent = "";
    description.textContent = "";
    notice.textContent = "";
    link.hidden = true;
    panel.scrollIntoView({behavior: "smooth", block: "nearest"});

    var xhttp = new XMLHttpRequest();
    panel.clubRequest = xhttp;
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && panel.clubRequest === this) {
            panel.clubRequest = null;
            if (this.status == 200) {
                try {
                    var data = JSON.parse(this.responseText);
                    if (data.error) {
                        name.textContent = data.error;
                    } else {
                        name.textContent = data.name;
                        category.textContent = data.category;
                        description.textContent = data.description;
                        notice.textContent = "Recruitment: " + data.recruitment_notice;
                        link.href = "index.php?page=club&id=" + encodeURIComponent(data.id);
                        link.hidden = false;
                    }
                } catch (error) {
                    name.textContent = "Invalid response. Try again.";
                }
            } else {
                name.textContent = "Unable to load club information. Try again.";
            }
        }
    };

    xhttp.open("GET", "index.php?page=club_json&id=" + encodeURIComponent(id), true);
    xhttp.timeout = 10000;
    xhttp.send();
}
