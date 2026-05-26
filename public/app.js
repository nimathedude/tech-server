const API = "../api";

function setToken(token) {
  localStorage.setItem("token", token);
}

function getToken() {
  return localStorage.getItem("token");
}

function escapeHtml(value) {
  return String(value ?? "").replace(/[&<>\"']/g, (char) => ({
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#39;"
  }[char]));
}

function fmt(value, fallback = "-") {
  return value === null || value === undefined || value === "" ? fallback : value;
}

function money(value) {
  const num = Number(value || 0);
  if (Number.isNaN(num)) return fmt(value);
  return new Intl.NumberFormat("en-US", {
    minimumFractionDigits: 0,
    maximumFractionDigits: 2
  }).format(num);
}

function setMessage(target, text, type) {
  const el = typeof target === "string" ? document.getElementById(target) : target;
  if (!el) return;
  el.textContent = text || "";
  el.className = "message";
  if (type) el.classList.add(type === "error" ? "error" : type === "success" ? "success" : "warning");
}

function listOrEmpty(itemsHtml, emptyText) {
  return itemsHtml && itemsHtml.trim() ? itemsHtml : `<div class="empty-state">${escapeHtml(emptyText)}</div>`;
}

async function request(path, options = {}) {
  const headers = { ...(options.headers || {}) };
  const token = getToken();
  if (token) headers.Authorization = `Bearer ${token}`;

  const res = await fetch(`${API}/${path}`, { ...options, headers });
  const text = await res.text();

  try {
    return JSON.parse(text);
  } catch {
    return { error: "Bad JSON", raw: text, status: res.status };
  }
}

async function apiPost(path, body) {
  try {
    return await request(path, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(body || {})
    });
  } catch (error) {
    return { error: "Network error", detail: String(error) };
  }
}

async function apiGet(path) {
  try {
    return await request(path, { method: "GET" });
  } catch (error) {
    return { error: "Network error", detail: String(error) };
  }
}
