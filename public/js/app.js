const loginForm = document.getElementById("loginForm");

if (loginForm) {
  const errorMessage = document.getElementById("error-message");
  const usernameField = document.getElementById("username");
  const passwordField = document.getElementById("password");

  loginForm.addEventListener("submit", async (event) => {
    event.preventDefault();

    const username = usernameField.value.trim();
    const password = passwordField.value.trim();

    if (!username || !password) {
      errorMessage.textContent = "Enter your username and password.";
      errorMessage.hidden = false;
      return;
    }

    try {
      const response = await fetch("../../authenticate.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
        body: new URLSearchParams({ username, password }),
        credentials: "omit",
      });
      const result = await response.json();

      if (response.ok && result.success) {
        passwordField.value = "";
        window.location.href = "dashboard.php";
        return;
      }

      errorMessage.textContent = result.message || "The username or password is incorrect.";
      errorMessage.hidden = false;
    } catch {
      errorMessage.textContent = "Login failed. Please try again.";
      errorMessage.hidden = false;
    }
  });
}

function setActivePage(page) {
  document.querySelectorAll(".nav-item").forEach((link) => {
    link.classList.toggle("active", link.dataset.page === page);
  });
}

function getCurrentPage() {
  return document.querySelector(".nav-item.active")?.dataset.page || "home.php";
}

async function loadPage(page) {
  const content = document.getElementById("main-content");
  if (!content) return;

  content.textContent = "Loading page...";
  setActivePage(page);

  try {
    const response = await fetch(page, { credentials: "omit" });
    if (!response.ok) throw new Error("Could not load the page.");
    content.innerHTML = await response.text();
  } catch (error) {
    content.textContent = error.message;
  }
}

function getFormData(form) {
  return Object.fromEntries(new FormData(form).entries());
}

function validateForm(form, data) {
  if (!form.checkValidity()) {
    form.reportValidity();
    return "Please complete all required fields.";
  }

  if (form.dataset.resource === "items") {
    if (!Number.isFinite(Number(data.price)) || Number(data.price) < 0) {
      return "Price must be zero or more.";
    }
    if (!Number.isInteger(Number(data.quantity)) || Number(data.quantity) < 0) {
      return "Stock must be a whole number of zero or more.";
    }
  }

  if (form.dataset.resource === "transactions") {
    for (const field of ["price", "qty", "total_price"]) {
      if (!Number.isInteger(Number(data[field])) || Number(data[field]) < 0) {
        return `${field.replace("_", " ")} must be a whole number of zero or more.`;
      }
    }
  }

  if (form.dataset.resource === "employees" && data.username.trim().length < 3) {
    return "Username must be at least 3 characters.";
  }

  return "";
}

async function sendFormRequest(form, action, extraData = {}) {
  const requestData = {
    ...getFormData(form),
    ...extraData,
    resource: form.dataset.resource,
    action,
  };
  const response = await fetch("../../api.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
    body: new URLSearchParams(requestData),
    credentials: "omit",
  });
  const result = await response.json();

  if (!response.ok || !result.success) {
    throw new Error(result.message || "The request could not be completed.");
  }

  return result;
}

function resetForm(form) {
  form.reset();
  form.querySelector("[name=id]").value = "";
  const transactionIdField = form.querySelector('[name="id_transaction"]');
  if (transactionIdField) transactionIdField.readOnly = false;
  const passwordField = form.querySelector('[name="password"]');
  if (passwordField) passwordField.required = true;
  form.querySelector("[data-submit-label]").textContent =
    form.dataset.resource === "items" ? "Add item"
      : form.dataset.resource === "transactions" ? "Add transaction" : "Add employee";
  form.querySelector("[data-cancel-edit]").hidden = true;
  form.querySelector(".crud-message").textContent = "";
}

function editRow(row) {
  const form = row.closest(".content-area")?.querySelector(".crud-form");
  if (!form) return;

  let values;
  if (form.dataset.resource === "items") {
    values = { id: row.dataset.id, item_name: row.dataset.name, price: row.dataset.price, quantity: row.dataset.quantity };
  } else if (form.dataset.resource === "transactions") {
    values = {
      id: row.dataset.id,
      id_transaction: row.dataset.idTransaction,
      id_item: row.dataset.idItem,
      price: row.dataset.price,
      qty: row.dataset.qty,
      total_price: row.dataset.totalPrice,
      nip: row.dataset.nip,
    };
  } else {
    values = { id: row.dataset.id, name: row.dataset.name, address: row.dataset.address, username: row.dataset.username };
  }

  Object.entries(values).forEach(([name, value]) => {
    const field = form.querySelector(`[name="${name}"]`);
    if (field) field.value = value;
  });

  const transactionIdField = form.querySelector('[name="id_transaction"]');
  if (transactionIdField) transactionIdField.readOnly = true;
  const passwordField = form.querySelector('[name="password"]');
  if (passwordField) passwordField.required = false;
  form.querySelector("[data-submit-label]").textContent = "Save changes";
  form.querySelector("[data-cancel-edit]").hidden = false;
  form.scrollIntoView({ behavior: "smooth", block: "start" });
}

async function deleteRow(button) {
  const form = button.closest(".content-area")?.querySelector(".crud-form");
  if (!form || !window.confirm("Delete this record? This action cannot be undone.")) return;

  try {
    await sendFormRequest(form, "delete", { id: button.dataset.deleteId });
    loadPage(getCurrentPage());
  } catch (error) {
    form.querySelector(".crud-message").textContent = error.message;
  }
}

document.addEventListener("click", (event) => {
  const target = event.target;
  const navLink = target.closest(".nav-item");
  const editButton = target.closest("[data-edit-row]");
  const deleteButton = target.closest("[data-delete-id]");
  const cancelButton = target.closest("[data-cancel-edit]");

  if (navLink) {
    event.preventDefault();
    loadPage(navLink.dataset.page);
  } else if (editButton) {
    editRow(editButton.closest("tr"));
  } else if (deleteButton) {
    deleteRow(deleteButton);
  } else if (cancelButton) {
    resetForm(cancelButton.closest(".crud-form"));
  }
});

document.addEventListener("submit", async (event) => {
  const form = event.target.closest(".crud-form");
  if (!form) return;

  event.preventDefault();
  const formData = getFormData(form);
  const message = form.querySelector(".crud-message");
  const validationMessage = validateForm(form, formData);

  if (validationMessage) {
    message.textContent = validationMessage;
    return;
  }

  try {
    await sendFormRequest(form, formData.id ? "update" : "create");
    loadPage(getCurrentPage());
  } catch (error) {
    message.textContent = error.message;
  }
});

if (document.getElementById("main-content")) {
  loadPage("home.php");
}