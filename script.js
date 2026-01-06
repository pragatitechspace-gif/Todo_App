const todoInput = document.querySelector(".todo-input");
const todoButton = document.querySelector(".todo-button");
const todoList = document.querySelector(".todo-list");
const filterOption = document.querySelector(".filter-todo");

document.addEventListener("DOMContentLoaded", loadTodos);
todoButton.addEventListener("click", addTodo);
todoList.addEventListener("click", handleClick);
filterOption.addEventListener("change", filterTodos);

// Add new task
async function addTodo(e) {
  e.preventDefault();
  const text = todoInput.value.trim();
  if (!text) return;

  let formData = new FormData();
  formData.append("task", text);

  await fetch("add_task.php", {
    method: "POST",
    body: formData,
    credentials: "same-origin"
  });

  todoInput.value = "";
  loadTodos();
}

// Render a single todo
function renderTodo(todo) {
  const todoDiv = document.createElement("div");
  todoDiv.classList.add("todo");
  if (todo.completed == 1) todoDiv.classList.add("completed");

  const todoItem = document.createElement("li");
  todoItem.innerText = todo.task;
  todoItem.classList.add("todo-item");
  todoDiv.appendChild(todoItem);

  const completeBtn = document.createElement("button");
  completeBtn.innerHTML = '<i class="fas fa-check-circle"></i>';
  completeBtn.classList.add("complete-btn");
  todoDiv.appendChild(completeBtn);

  const deleteBtn = document.createElement("button");
  deleteBtn.innerHTML = '<i class="fas fa-trash"></i>';
  deleteBtn.classList.add("trash-btn");
  todoDiv.appendChild(deleteBtn);

  todoDiv.dataset.id = todo.id;

  todoList.appendChild(todoDiv);
}

// Handle complete/delete clicks
async function handleClick(e) {
  const item = e.target;
  const todoDiv = item.closest(".todo");
  const id = todoDiv.dataset.id;

  if (item.classList.contains("fa-trash")) {
    let fd = new FormData();
    fd.append("id", id);
    await fetch("delete_task.php", {
      method: "POST",
      body: fd,
      credentials: "same-origin"
    });
    todoDiv.remove();
  } 
  else if (item.classList.contains("fa-check-circle")) {
    // Toggle complete status in DB
    const isCompleted = todoDiv.classList.contains("completed") ? 0 : 1;
    let fd = new FormData();
    fd.append("id", id);
    fd.append("completed", isCompleted);

    await fetch("update_task.php", {
      method: "POST",
      body: fd,
      credentials: "same-origin"
    });

    todoDiv.classList.toggle("completed");
  }
}

// Filter tasks
function filterTodos(e) {
  const todos = todoList.querySelectorAll(".todo");
  todos.forEach((todo) => {
    const isCompleted = todo.classList.contains("completed");
    switch (e.target.value) {
      case "all":
        todo.style.display = "flex";
        break;
      case "completed":
        todo.style.display = isCompleted ? "flex" : "none";
        break;
      case "incomplete":
        todo.style.display = !isCompleted ? "flex" : "none";
        break;
    }
  });
}

// Load all tasks from backend
async function loadTodos() {
  todoList.innerHTML = "";
  const res = await fetch("tasks.php", { credentials: "same-origin" });
  const todos = await res.json();
  todos.forEach((todo) => renderTodo(todo));
}
