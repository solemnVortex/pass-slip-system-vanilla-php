const editButtons = document.querySelectorAll(".edit");
const editFormDialog = document.getElementById("edit-form-dialog");
const editForm = document.querySelector("#edit-form-dialog form");
const cancelDialog = document.getElementById("cancel-dialog");

const idInput = document.getElementById("id");
const nameInput = document.getElementById("name");
const positionInput = document.getElementById("position");
const officeInput = document.getElementById("office");
const dialogSubmit = document.getElementById("dialog-submit");
const formTitle = document.getElementById("form-title");
const sectionChief = document.getElementById("sec-chief");
const eocManager = document.getElementById("eoc-manager");

const createButton = document.getElementById("create");
const deleteForms = document.querySelectorAll(".delete-form");

deleteForms.forEach((form) => {
  form.addEventListener("submit", (e) => {
    e.preventDefault();
    if (
      confirm(
        "Are you sure you want to delete this record? This action cannot be undone."
      )
    ) {
      form.submit();
    }
  });
});

editButtons.forEach((button) => {
  button.addEventListener("click", function () {
    const [name, position, office] = this.dataset.empDetails.split("%");
    const isSectionManager = Number(this.dataset.section);
    const isEocManager = Number(this.dataset.eoc);

    editForm.setAttribute("action", "edit.php");
    formTitle.textContent = "Edit Employee";
    dialogSubmit.textContent = "Update";

    idInput.value = this.dataset.empId;
    nameInput.value = name;
    positionInput.value = position;
    officeInput.value = office;

    sectionChief.checked = isSectionManager ? true : false;
    eocManager.checked = isEocManager ? true : false;

    editFormDialog.showModal();
  });
});

cancelDialog.addEventListener("click", function () {
  idInput.value = "";
  nameInput.value = "";
  positionInput.value = "";
  officeInput.value = "";

  sectionChief.checked = false;
  eocManager.checked = false;

  editFormDialog.close();
});

createButton.addEventListener("click", function () {
  editForm.setAttribute("action", "create.php");
  formTitle.textContent = "Create Employee";
  dialogSubmit.textContent = "Create";

  editFormDialog.showModal();
});
