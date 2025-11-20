// Smooth fade-in for cards
document.addEventListener("DOMContentLoaded", () => {
  const cards = document.querySelectorAll(".card");
  cards.forEach((card, i) => {
    card.style.animationDelay = `${i * 0.1}s`;
    card.classList.add("fade-in");
  });
});

// Auto-hide bootstrap modals after form submit
document.querySelectorAll("form").forEach(form => {
  form.addEventListener("submit", () => {
    const modals = document.querySelectorAll(".modal.show");
    modals.forEach(m => bootstrap.Modal.getInstance(m).hide());
  });
});
