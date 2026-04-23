console.log("Vehicle Rental System JS Loaded");

document.addEventListener("DOMContentLoaded", () => {
  // Password confirmation validation
  const password = document.getElementById("password");
  const confirmPassword = document.getElementById("confirm_password");

  if (password && confirmPassword) {
    confirmPassword.addEventListener("input", () => {
      if (confirmPassword.value !== password.value) {
        confirmPassword.setCustomValidity("Passwords do not match");
        confirmPassword.style.borderColor = "#ef4444";
      } else {
        confirmPassword.setCustomValidity("");
        confirmPassword.style.borderColor = "#10b981";
      }
    });

    password.addEventListener("input", () => {
      if (confirmPassword.value) {
        confirmPassword.style.borderColor =
          confirmPassword.value === password.value ? "#10b981" : "#ef4444";
      }
    });
  }

  // Booking date validation
  const startDate = document.getElementById("start");
  const endDate = document.getElementById("end");

  if (startDate && endDate) {
    const today = new Date().toISOString().split("T")[0];
    startDate.min = today;
    endDate.min = today;

    startDate.addEventListener("change", () => {
      endDate.min = startDate.value;
      if (endDate.value < startDate.value) {
        endDate.value = startDate.value;
      }
    });

    endDate.addEventListener("change", () => {
      if (endDate.value < startDate.value) {
        endDate.value = startDate.value;
      }
    });
  }

  // Auto-hide alerts
  document.querySelectorAll(".alert").forEach((alert) => {
    setTimeout(() => {
      alert.style.opacity = "0";
      alert.style.transform = "translateY(-20px)";
      setTimeout(() => alert.remove(), 500);
    }, 5000);
  });

  // Card hover effect
  document.querySelectorAll(".vehicle-card").forEach((card) => {
    card.addEventListener("mouseenter", () => {
      card.style.transform = "translateY(-8px)";
    });
    card.addEventListener("mouseleave", () => {
      card.style.transform = "translateY(-4px)";
    });
  });

  // Price formatting
  document.querySelectorAll('input[name="price"]').forEach((input) => {
    input.addEventListener("blur", () => {
      if (input.value) {
        input.value = parseFloat(input.value).toFixed(2);
      }
    });
  });
});
