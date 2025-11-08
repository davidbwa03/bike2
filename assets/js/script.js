// ===== BikeBuddy Custom Scripts =====

// Confirm deletion before performing admin delete actions
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll("a.btn-danger").forEach(btn => {
    btn.addEventListener("click", (e) => {
      if (!confirm("Are you sure you want to delete this item?")) {
        e.preventDefault();
      }
    });
  });
});

// Auto-hide alerts after 4 seconds
setTimeout(() => {
  document.querySelectorAll(".alert").forEach(alert => {
    alert.style.transition = "opacity 0.5s";
    alert.style.opacity = "0";
    setTimeout(() => alert.remove(), 500);
  });
}, 4000);
