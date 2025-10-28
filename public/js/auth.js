// public/js/auth.js

export const mockAuthAPI = (() => {
  const USERS_KEY = "ticketapp_mock_users";
  const DELAY_MS = 700;

  const wait = (ms = DELAY_MS) => new Promise((res) => setTimeout(res, ms));

  function loadUsers() {
    const raw = localStorage.getItem(USERS_KEY);
    return raw ? JSON.parse(raw) : [];
  }

  function saveUsers(users) {
    localStorage.setItem(USERS_KEY, JSON.stringify(users));
  }

  function makeToken(email) {
    return btoa(JSON.stringify({ email, iat: Date.now() }));
  }

  async function signup(email, password, name) {
    await wait();
    const users = loadUsers();
    if (!email || !password || !name) throw new Error("All fields are required");
    if (users.find(u => u.email.toLowerCase() === email.toLowerCase())) {
      throw new Error("User already exists");
    }
    const newUser = { id: Date.now().toString(), email, password, name };
    users.push(newUser);
    saveUsers(users);
    return { user: newUser, token: makeToken(email) };
  }

  async function login(email, password) {
    await wait();
    const users = loadUsers();
    const user = users.find(u => u.email.toLowerCase() === email.toLowerCase() && u.password === password);
    if (!user) throw new Error("Invalid credentials");
    return { user, token: makeToken(email) };
  }

  return { signup, login };
})();
