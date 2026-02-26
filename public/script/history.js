const prev = document.getElementById("prev");
const next = document.getElementById("next");

const actions = {
  prev: "previous",
  next: "next",
};

let currentPage =
  new URLSearchParams(window.location.search).get("page") !== null
    ? Number(new URLSearchParams(window.location.search).get("page"))
    : 1;

prev.addEventListener("click", function () {
  changeParams(actions["prev"]);
});

next.addEventListener("click", function () {
  changeParams(actions["next"]);
});

function changeParams(action) {
  const url = new URLSearchParams(window.location.search);

  switch (action) {
    case actions["prev"]:
      if (currentPage !== null && currentPage > 1) {
        currentPage -= 1;
      } else {
        currentPage = 1;
      }

      url.set("page", currentPage);
      break;
    case actions["next"]:
      if (currentPage >= next.dataset.totalPages) {
        return;
      }

      currentPage += 1;

      url.set("page", currentPage);
      break;
  }

  window.location.href = "?" + url.toString();
}
