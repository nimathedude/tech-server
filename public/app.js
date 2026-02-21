const API = "/api";   // مهم: مطلق، نه ../api

function setToken(t){ localStorage.setItem("token", t); }
function getToken(){ return localStorage.getItem("token"); }

async function apiPost(path, body){
  const headers = {"Content-Type":"application/json"};
  const token = getToken();
  if(token) headers["Authorization"] = `Bearer ${token}`;

  try {
    const res = await fetch(`${API}/${path}`, {
      method: "POST",
      headers,
      body: JSON.stringify(body || {})
    });

    const text = await res.text();        // اول متن خام
    let data;
    try { data = JSON.parse(text); }      // بعد JSON
    catch { data = { error: "Bad JSON", raw: text }; }

    return data;
  } catch (e) {
    return { error: "Network error", detail: String(e) };
  }
}

async function apiGet(path){
  try{
    const res = await fetch(`${API}/${path}`);
    return await res.json();
  }catch(e){
    return { error:"Network error", detail:String(e) };
  }
}
