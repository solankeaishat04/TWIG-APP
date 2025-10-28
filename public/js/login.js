import { mockAuthAPI } from "./auth.js";

document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("loginForm");
  const toast = document.getElementById("toast");

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();

    if (!email || !password) {
      showToast("❌ Email and password are required", "error");
      return;
    }

    try {
      const { user, token } = await mockAuthAPI.login(email, password);
      localStorage.setItem("ticketapp_session", token);
      localStorage.setItem("user", JSON.stringify(user));
      showToast("✅ Login successful! Redirecting...", "success");
      setTimeout(() => window.location.href = "dashboard.php", 1500);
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
