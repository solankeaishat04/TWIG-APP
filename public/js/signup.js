import { mockAuthAPI } from "./auth.js";

document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("signupForm");
  const toast = document.getElementById("toast");

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();

    if (!name || !email || !password) {
      showToast("❌ All fields are required", "error");
      return;
    }

    try {
      await mockAuthAPI.signup(email, password, name);
      showToast("✅ Account created! Redirecting to login...", "success");
      setTimeout(() => window.location.href = "login.php", 1500);
    } catch (err) {
      showToast(`❌ ${err.message}`, "error");
    }
  });

  function showToast(msg, type) {
    toast.textContent = msg;
    toast.className = `fixed top-5 right-5 px-4 py-2 rounded shadow text-white z-50 ${
      type === "success" ? "bg-green-500" : "bg-red-500"
    }`;
    toast.classList.remove("hidden");
    setTimeout(() => toast.classList.add("hidden"), 3000);
  }
});
