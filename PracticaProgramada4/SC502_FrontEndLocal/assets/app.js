// UI compartida: solo el archivo transport.js cambia entre AJAX y Fetch.
const $id = (id) => document.getElementById(id);
const stage = CONFIG.stage;
let token = "", role = stage < 3 ? "admin" : "", busy = false;
let categorias = []; // categorias (para el selector y el listado de productos)
let usuario = ""; // nombre del usuario con sesion iniciada (lo uso en el navbar)

$id("endpoint").textContent = CONFIG.api;

function message(text, error = false) {
  $id("message").textContent = text;
  $id("message").className = "status alert " + (error ? "alert-danger" : "alert-success");
}

async function call(method, path, body) {
  try {
    const r = await window.request(method, path, body, token);
    const safe = r.data?.data?.token
      ? { ...r.data, data: { ...r.data.data, token: "[oculto]" } } : r.data;
    $id("inspector").textContent = `${method} ${path} | HTTP ${r.status}\n` + JSON.stringify(safe, null, 2);
    if (r.status < 200 || r.status >= 300) {
      if (r.status === 401 && stage === 3 && token) clearSession();
      throw new Error(r.data?.error || "Error HTTP " + r.status);
    } return r.data?.data;
  } catch (e) {
    if (e instanceof TypeError || e.name === "TimeoutError") {
      $id("inspector").textContent =
        `${method} ${path} | sin respuesta accesible`;
      throw new Error("Revise que la API este activa y CORS permita Origin: null para archivos locales.",);
    }if (e.message.startsWith("Sin respuesta"))
      $id("inspector").textContent =
        `${method} ${path} | sin respuesta accesible`;
    throw e;
  }
}

function resetForm() {
  const form = $id("categoryForm");
  if (!form) return;
  form.reset();
  form.elements.idCategoria.value = "";
  $id("catFormTitle").textContent = "Nueva categoria";
}

function resetProductForm() {
  const form = $id("productForm");
  if (!form) return;
  form.reset();
  form.elements.idProducto.value = "";
  $id("formTitle").textContent = "Nuevo producto";
}

function clearSession() { // Vacía las dos tablas y limpia los dos formularios.
  token = "";
  role = "";
  usuario = "";
  $id("workspace").hidden = true;
  $id("loginBox").hidden = false;
  $id("catRows").replaceChildren();
  $id("prodRows").replaceChildren();
  resetForm();
  resetProductForm();
  updateNav();
  setActive($id("navSesion"));
}

function makeButton(label, handler, danger = false) {
  const b = document.createElement("button");
  b.type = "button";
  b.className = "btn btn-sm " + (danger ? "btn-danger" : "btn-outline");
  b.textContent = label;
  b.addEventListener("click", () => run(handler));
  return b;
}

//  NAVBAR
function setActive(link) { // marca como activa la opcion seleccionada
  document.querySelectorAll(".nav-link").forEach((a) => a.classList.toggle("active", a === link));
}

function updateNav() { // muestra u oculta opciones segun la sesion
  const logged = token !== "";
  document.querySelectorAll(".nav-privado").forEach((a) => (a.hidden = !logged));
  $id("navSesion").hidden = logged;
}

document.querySelectorAll(".nav-link").forEach((a) =>
  a.addEventListener("click", () => setActive(a)),
);

//  CATEGORIAS 
async function load() {
  const list = await call("GET", "/categorias");
  categorias = list;
  fillCategorySelect();
  const body = $id("catRows");
  body.replaceChildren();
  for (const row of list) {
    const tr = document.createElement("tr");
    for (const value of [row.id, row.nombre, row.descripcion]) {
      const td = document.createElement("td");
      td.textContent = String(value);
      tr.append(td); // XSS: nunca innerHTML con datos
    }
    const actions = document.createElement("td");
    actions.className = "actions";
    actions.append(
      makeButton("Ver", async () => {
        const data = await call("GET", "/categorias/" + row.id);
        message("Categoria: " + data.nombre + " | " + data.descripcion);
      }),
    );
    if (stage > 1 && role === "admin") {
      actions.append(
        makeButton("Editar", async () => {
          const data = await call("GET", "/categorias/" + row.id);
          const form = $id("categoryForm");
          form.elements.idCategoria.value = data.id;
          form.elements.nombreCat.value = data.nombre;
          form.elements.descripcion.value = data.descripcion;
          $id("catFormTitle").textContent = "Editar categoria " + data.id;
          form.elements.nombreCat.focus();
        }),
      );
      actions.append(
        makeButton(
          "Eliminar",
          async () => {
            if (!confirm("Eliminar " + row.nombre + "?")) return;
            await call("DELETE", "/categorias/" + row.id);
            resetForm();
            await load();
            await loadProductos();
            message("Categoria eliminada.");
          }, true,
),
      );
    }
    tr.append(actions);
    body.append(tr);
  }
  if (!list.length) {
    const tr = document.createElement("tr"),
      td = document.createElement("td");
    td.colSpan = 4;
    td.textContent = "No hay categorias.";
    tr.append(td);
    body.append(tr);
  }
}

function fillCategorySelect() { // Llena categorias del formulario de productos
  const select = $id("categoriaId");
  const actual = select.value;
  select.replaceChildren();
  const empty = document.createElement("option");
  empty.value = "";
  empty.textContent = "Seleccione una categoria";
  select.append(empty);
  for (const c of categorias) {
    const op = document.createElement("option");
    op.value = c.id;
    op.textContent = c.nombre;
    select.append(op);
  }
  select.value = actual;
}


//  PRODUCTOS 
function categoryName(id) {
  const c = categorias.find((c) => Number(c.id) === Number(id));
  return c ? c.nombre : "Categoria " + id;
}

async function loadProductos() {
  const list = await call("GET", "/productos");
  const body = $id("prodRows");
  body.replaceChildren();
  for (const row of list) {
    const tr = document.createElement("tr");
    for (const value of [
      row.id,
      row.nombre,
      row.precio,
      row.existencias,
      categoryName(row.categoriaId),
    ]) {
      const td = document.createElement("td");
      td.textContent = String(value);
      tr.append(td); // XSS: nunca innerHTML con datos
    }
    const actions = document.createElement("td");
    actions.className = "actions";
    actions.append(
      makeButton("Ver", async () => {
        const data = await call("GET", "/productos/" + row.id);
        message(
          "Producto: " + data.nombre +
          " | Precio: " + data.precio +
          " | Existencias: " + data.existencias +
          " | " + categoryName(data.categoriaId),
        );
      }),
    );
    if (stage > 1 && role === "admin") {
      actions.append(
        makeButton("Editar", async () => {
          const data = await call("GET", "/productos/" + row.id);
          const form = $id("productForm");
          form.elements.idProducto.value = data.id;
          form.elements.nombreProd.value = data.nombre;
          form.elements.precio.value = data.precio;
          form.elements.existencias.value = data.existencias;
          form.elements.categoriaId.value = data.categoriaId;
          $id("formTitle").textContent = "Editar producto " + data.id;
          form.elements.nombreProd.focus();
        }),
      );
      actions.append(
        makeButton(
          "Eliminar",
          async () => {
            if (!confirm("Eliminar " + row.nombre + "?")) return;
            await call("DELETE", "/productos/" + row.id);
            resetProductForm();
            await loadProductos();
            message("Producto eliminado.");
          },
          true,
        ),
      );
    }
    tr.append(actions);
    body.append(tr);
  }
  if (!list.length) {
    const tr = document.createElement("tr"),
      td = document.createElement("td");
    td.colSpan = 6;
    td.textContent = "No hay productos.";
    tr.append(td);
    body.append(tr);
  }
}

async function loadAll() {
  await load();
  await loadProductos();
}

async function run(work) {
  if (busy) return;
  busy = true;
  const buttons = [...document.querySelectorAll("button")];
  buttons.forEach((b) => (b.disabled = true));
  try {
    await work();
  } catch (e) {
    message(e.message, true);
  } finally {
    busy = false;
    buttons.forEach((b) => (b.disabled = false));
  }
}
$id("reload").addEventListener("click", () =>
  run(async () => {
    await loadAll();
    message("Listado actualizado.");
  }),
);
$id("reloadProd").addEventListener("click", () =>
  run(async () => {
    await loadAll();
    message("Listado actualizado.");
  }),
);
if (stage > 1) {
  $id("catCancel").addEventListener("click", resetForm);
  $id("categoryForm").addEventListener("submit", (e) => {
    e.preventDefault();
    run(async () => {
      const form = e.currentTarget || $id("categoryForm");
      const id = form.elements.idCategoria.value;
      const data = {
        nombre: form.elements.nombreCat.value,
        descripcion: form.elements.descripcion.value,
      };
      await call(
        id ? "PUT" : "POST",
        "/categorias" + (id ? "/" + id : ""),
        data,
      );
      resetForm();
      await loadAll();
      message(id ? "Categoria actualizada." : "Categoria creada.");
    });
  });
  $id("prodCancel").addEventListener("click", resetProductForm);
  $id("productForm").addEventListener("submit", (e) => {
    e.preventDefault();
    run(async () => {
      const form = e.currentTarget || $id("productForm");
      const id = form.elements.idProducto.value;
      const data = {
        nombre: form.elements.nombreProd.value,
        precio: Number(form.elements.precio.value),
        existencias: Number(form.elements.existencias.value),
        categoriaId: Number(form.elements.categoriaId.value),
      };
      await call(
        id ? "PUT" : "POST",
        "/productos" + (id ? "/" + id : ""),
        data,
      );
      resetProductForm();
      await loadProductos();
      message(id ? "Producto actualizado." : "Producto creado.");
    });
  });
}
if (stage === 3) {
  $id("login").addEventListener("submit", (e) => {
    e.preventDefault();
    const form = e.currentTarget;
    run(async () => {
      const data = await call("POST", "/sesion", {
        usuario: form.elements.usuario.value,
        clave: form.elements.clave.value,
      });
      token = data.token;
      role = data.rol;
      usuario = data.usuario;
      form.reset();
      $id("loginBox").hidden = true;
      $id("who").textContent = data.usuario + " | " + role;
      $id("workspace").hidden = false;
      $id("editorCategoria").hidden = role !== "admin";
      $id("editorProducto").hidden = role !== "admin";
      $id("workspace").classList.toggle("readonly", role !== "admin");
      updateNav();
      setActive(document.querySelector('.nav-link[href="#editorCategoria"]'));
      await loadAll();
      message("Sesion iniciada.");
    });
  });
  $id("logout").addEventListener("click", () =>
    run(async () => {
      await call("DELETE", "/sesion");
      clearSession();
      location.hash = "#sesion";
      message("Sesion cerrada.");
    }),
  );
} else run(loadAll);
