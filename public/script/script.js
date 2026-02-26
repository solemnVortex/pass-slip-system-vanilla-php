const addPersonnel = document.getElementById("add-personnel");
const addPersonnelContainer = document.getElementById(
  "add-personnel-container"
);
const onwards = document.getElementById("onwards");
const expectedReturn = document.getElementById("return");
const optionsBtn = document.getElementById("options");
const optionMenu = document.getElementById("options-menu");
const optionsMenuBackdrop = document.getElementById("menu-backdrop");

const personalCheckbox = document.getElementById("personal");
const officialCheckbox = document.getElementById("official");

const purposeTextarea = document.getElementById("purpose");

const purposesModal = document.getElementById("purposes-modal");
const purposesModalBackdrop = document.getElementById(
  "purposes-modal-backdrop"
);
const modalCancel = document.getElementById("modal-cancel");
const modalConfirm = document.getElementById("modal-confirm");
const selectables = document.querySelectorAll(".selectable");
const otherPurposes = document.getElementById("other-purposes");

const dateAccomplished = document.getElementById("date-accomplished");
const dateRequested = document.getElementById("date-requested");
const passSlipForm = document.getElementById("pass-slip-form");

const confirmDialog = document.getElementById("confirm-dialog");
const reviewBack = document.getElementById("review-back");
const reviewConfirm = document.getElementById("review-confirm");
const dlogDateAccomplished = document.getElementById("dlog-date-accomplished");
const dlogDateRequested = document.getElementById("dlog-date-requested");
const dlogRequest = document.getElementById("dlog-request");
const dlogDeparture = document.getElementById("dlog-departure");
const dlogReturn = document.getElementById("dlog-return");
const dlogDestination = document.getElementById("dlog-destination");
const dlogPurpose = document.getElementById("dlog-purpose");
const dlogSectionChief = document.getElementById("dlog-section-chief");
const dlogEocManager = document.getElementById("dlog-eoc-manager");
const dlogPersonnel = document.getElementById("dlog-personnel");
const dlogPosition = document.getElementById("dlog-position");
const dlogOffice = document.getElementById("dlog-office");

let selectedItemsArray = [];

addPersonnel.addEventListener("click", function () {
  if (addPersonnelContainer.children.length > 5) {
    return;
  }

  const randomKey = Math.floor(Math.random() * 10000 + 1);

  const div = document.createElement("div");
  const removeButton = document.createElement("button");

  div.classList.add("additional-personnel");

  div.innerHTML = personnelTemplate(randomKey);
  removeButton.innerHTML = `<svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z" fill-rule="nonzero"/></svg>`;
  removeButton.setAttribute("type", "button");
  div.appendChild(removeButton);
  addPersonnelContainer.appendChild(div);

  removeButton.addEventListener("click", function () {
    addPersonnelContainer.removeChild(this.parentNode);
  });
});

onwards.addEventListener("change", function () {
  if (this.checked) {
    expectedReturn.disabled = true;
    return;
  }

  expectedReturn.disabled = false;
});

optionsBtn.addEventListener("click", function () {
  optionMenu.classList.toggle("hidden");
  optionsMenuBackdrop.classList.toggle("hidden");
});

optionsMenuBackdrop.addEventListener("click", function () {
  optionMenu.classList.toggle("hidden");
  optionsMenuBackdrop.classList.toggle("hidden");
});

officialCheckbox.addEventListener("change", function () {
  if (personalCheckbox.checked) {
    personalCheckbox.checked = false;
    return;
  }
});

personalCheckbox.addEventListener("change", function () {
  if (officialCheckbox.checked) {
    officialCheckbox.checked = false;
    return;
  }
});

purposeTextarea.addEventListener("click", hidePurposesModal);
modalCancel.addEventListener("click", hidePurposesModal);
modalConfirm.addEventListener("click", function () {
  let purposes = selectedItemsArray.join(", ");

  if (otherPurposes.value !== "" && otherPurposes.value.length !== 0) {
    if (purposes === "") {
      purposes += otherPurposes.value;
    } else {
      purposes += ", " + otherPurposes.value;
    }
  }

  purposeTextarea.value = purposes;

  hidePurposesModal();
});

selectables.forEach((selectable) => {
  selectable.addEventListener("click", function (e) {
    if (this.classList.contains("selected")) {
      selectedItemsArray = selectedItemsArray.filter((item) => {
        return item !== e.target.firstElementChild.textContent;
      });

      this.classList.toggle("selected");

      return;
    }

    this.classList.toggle("selected");
    selectedItemsArray.push(this.firstElementChild.textContent);
  });
});

dateAccomplished.value = new Date().toISOString().split("T")[0];
dateRequested.value = new Date().toISOString().split("T")[0];

function personnelTemplate(key) {
  return `
      <div class="form-control">
        <input list="emp-list" autocomplete="off" name="personnel[${key}][name-sign]" id="name-sign-${key}" required>
        <label for="name-sign-${key}">Name</label>
      </div>
    `;
}

function hidePurposesModal() {
  purposesModalBackdrop.classList.toggle("hidden");
  purposesModal.classList.toggle("hidden");
  otherPurposes.focus();
}

passSlipForm.addEventListener("submit", function (e) {
  e.preventDefault();

  const formData = new FormData(passSlipForm);

  const dateAccomplished = formData.get("date-accomplished");
  const dateRequested = formData.get("date-requested");
  const official = formData.get("official");
  const personal = formData.get("personal");
  const departure = formData.get("departure");
  const _return = formData.get("return");
  const onwards = formData.get("onwards");
  const destination = formData.get("destination");
  const purpose = formData.get("purpose");
  const sectionChief = formData.get("section-chief");
  const eocManager = formData.get("eoc-manager");
  const nameSigns = document.querySelectorAll("input[list='emp-list']");

  dlogDateAccomplished.textContent = dateAccomplished || "???";
  dlogDateRequested.textContent = dateRequested || "???";
  dlogRequest.textContent = official || personal || "???";
  dlogDeparture.textContent = departure || "???";
  dlogReturn.textContent = _return
    ? _return
    : onwards === "on"
    ? "Onwards"
    : "???";
  dlogDestination.textContent = destination || "???";
  dlogPurpose.textContent = purpose || "???";
  dlogSectionChief.textContent = sectionChief || "???";
  dlogEocManager.textContent = eocManager || "???";

  dlogDateAccomplished.style.color = "red";
  dlogDateRequested.style.color = "red";
  dlogRequest.style.color = "red";
  dlogDeparture.style.color = "red";
  dlogReturn.style.color = "red";
  dlogDestination.style.color = "red";
  dlogPurpose.style.color = "red";
  dlogSectionChief.style.color = "red";
  dlogEocManager.style.color = "red";

  nameSigns.forEach((per) => {
    const li = document.createElement("li");
    const li2 = document.createElement("li");
    const li3 = document.createElement("li");
    const [name, position, office] = per.value.split(" | ");
    li.textContent = name || "???";
    li2.textContent = position || "???";
    li3.textContent = office || "???";

    li.style.color = "red";
    li2.style.color = "red";
    li3.style.color = "red";

    dlogPersonnel.appendChild(li);
    dlogPosition.appendChild(li2);
    dlogOffice.appendChild(li3);
  });

  confirmDialog.showModal();
  reviewConfirm.classList.add("not-allowed");
  reviewConfirm.classList.remove("allowed");

  let seconds = 4;
  const reviewConfirmTimer = setInterval(() => {
    reviewConfirm.textContent = `Confirm in ${seconds}s`;

    if (seconds === 0) {
      clearInterval(reviewConfirmTimer);
      reviewConfirm.textContent = "Confirm";
      reviewConfirm.classList.remove("not-allowed");
      reviewConfirm.classList.add("allowed");

      reviewConfirm.addEventListener("click", reviewConfirmHandler);
    }

    --seconds;
  }, 1000);

  reviewBack.addEventListener("click", function () {
    document.getElementById("confirm-dialog").close();
    clearInterval(reviewConfirmTimer);
    reviewConfirm.textContent = "Confirm in 5s";
    reviewConfirm.removeEventListener("click", reviewConfirmHandler);
  });

  confirmDialog.addEventListener("close", function () {
    clearInterval(reviewConfirmTimer);
    reviewConfirm.textContent = "Confirm in 5s";
    reviewConfirm.removeEventListener("click", reviewConfirmHandler);

    dlogPersonnel.innerHTML = "";
    dlogPosition.innerHTML = "";
    dlogOffice.innerHTML = "";
  });
});

function reviewConfirmHandler(e) {
  e.target.disabled = true;
  passSlipForm.submit();
}
