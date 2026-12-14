(function () {
    "use strict";

    const visual = document.querySelector(".province-profile-visual");
    const choices = document.querySelectorAll(".province-profile-highlights button[data-image]");
    if (!visual || !choices.length) return;

    choices.forEach(function (choice) {
        choice.addEventListener("click", function () {
            const imagePath = choice.dataset.image;
            if (!imagePath) return;

            const figure = document.createElement("figure");
            figure.className = "province-profile-photo";

            const image = document.createElement("img");
            image.src = imagePath;
            image.alt = choice.dataset.caption;
            image.decoding = "async";
            figure.appendChild(image);

            const caption = document.createElement("figcaption");
            const captionText = document.createElement("span");
            captionText.textContent = choice.dataset.caption;
            const credit = document.createElement("a");
            credit.href = choice.dataset.credit;
            credit.textContent = "Kredit foto";
            caption.append(captionText, credit);
            figure.appendChild(caption);

            visual.replaceChildren(figure);
            choices.forEach(function (item) {
                item.setAttribute("aria-pressed", item === choice ? "true" : "false");
            });
        });
    });
}());
