const moneyHtml = (value) =>
  `${new Intl.NumberFormat("vi-VN").format(value)}&dstrok;`;

function updateCartSummary() {
  const summary = document.getElementById("cartSummary");
  if (!summary) return;

  const subtotal = Array.from(document.querySelectorAll("tr[data-price]")).reduce(
    (sum, row) => {
      const price = Number(row.dataset.price || 0);
      const qty = Number(row.querySelector("input")?.value || 1);
      return sum + price * qty;
    },
    0,
  );
  const shipping = subtotal > 0 ? 18000 : 0;

  summary.innerHTML = [
    `<div class="d-flex justify-content-between py-2 border-bottom"><span>Tien hang</span><strong>${moneyHtml(subtotal)}</strong></div>`,
    `<div class="d-flex justify-content-between py-2 border-bottom"><span>Phi giao hang</span><strong>${moneyHtml(shipping)}</strong></div>`,
    `<div class="d-flex justify-content-between py-3 fs-5"><span>Tong thanh toan</span><strong class="text-primary">${moneyHtml(subtotal + shipping)}</strong></div>`,
  ].join("\n");
}

document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".js-add-cart").forEach((button) => {
    button.addEventListener("click", () => {
      const badge = document.getElementById("cartBadge");
      if (badge) badge.textContent = Number(badge.textContent || 0) + 1;
      button.innerHTML = '<i class="fa-solid fa-check me-1"></i>Da them';
    });
  });

  document.querySelectorAll(".qty-minus, .qty-plus").forEach((button) => {
    button.addEventListener("click", () => {
      const group = button.closest(".input-group, .d-flex");
      const input = group ? group.querySelector("input") : null;
      if (!input) return;

      const min = Number(input.min || 1);
      const max = Number(input.max || 20);
      const delta = button.classList.contains("qty-plus") ? 1 : -1;
      const next = Math.max(min, Math.min(max, Number(input.value || min) + delta));
      input.value = next;

      const row = button.closest("tr[data-price]");
      if (!row) return;

      const total = row.querySelector(".line-total");
      if (total) {
        total.innerHTML = moneyHtml(Number(row.dataset.price || 0) * next);
      }

      updateCartSummary();
    });
  });

  updateCartSummary();
});
