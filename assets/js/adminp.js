document.addEventListener("DOMContentLoaded", function () {
  function showPage(pageId) {
    const pages = document.querySelectorAll(".page");
    pages.forEach((page) => {
      page.style.display = "none";
    });
    document.getElementById(pageId).style.display = "block";
  }

  const menuLinks = document.querySelectorAll(".menu a");
  menuLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      const pageId =
        this.getAttribute("onclick").match(/showPage\('(.+)'\)/)[1];
      showPage(pageId);
    });
  });

  showPage("dashboard");

  const actionButtons = document.querySelectorAll(".action-button");
  actionButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const orderId = this.dataset.orderId;

      fetch("change_status_order.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: new URLSearchParams({ order_id: orderId }),
      })
        .then((response) => response.text())
        .then((data) => {
          alert(data); // Opsional: Tampilkan pesan berhasil/gagal
          location.reload(); // Reload halaman untuk memperbarui status
        })
        .catch((error) => console.error("Error:", error));
    });
  });
});
