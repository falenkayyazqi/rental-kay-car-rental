document.addEventListener("DOMContentLoaded", () => {
  const searchButton = document.getElementById("search-button");
  const searchForm = document.querySelector(".search-form");
  const searchBox = document.getElementById("search-box");
  const navLinks = document.querySelectorAll(".nav-link");
  const sections = document.querySelectorAll("section");
  const carCards = document.querySelectorAll(".car-card");
  const buttonsSelect = document.querySelectorAll(".btn-select");
  const successNotification = document.getElementById("success-notification");
  const unavailableNotification = document.getElementById(
    "unavailable-notification"
  );
  const modal = document.getElementById("booking-modal");
  const closeBtn = document.querySelector(".close");
  const carIdInput = document.getElementById("car_id");
  const bookingForm = document.getElementById("booking-form");
  let selectedCarCard = null;

  searchButton.addEventListener("click", (e) => {
    e.preventDefault();
    searchForm.classList.toggle("active");
    searchBox.focus();
  });

  document.addEventListener("click", (e) => {
    if (!searchButton.contains(e.target) && !searchForm.contains(e.target)) {
      searchForm.classList.remove("active");
    }
  });

  searchBox.addEventListener("input", () => {
    const searchTerm = searchBox.value.toLowerCase();
    carCards.forEach((carCard) => {
      const carName = carCard
        .querySelector(".car-content h3")
        .textContent.toLowerCase();
      if (carName.includes(searchTerm)) {
        carCard.style.display = "block";
        carCard.scrollIntoView({ behavior: "smooth", block: "start" });
      } else {
        carCard.style.display = "none";
      }
    });
  });

  navLinks.forEach((link) => {
    link.addEventListener("click", (event) => {
      event.preventDefault();
      const targetId = link.getAttribute("data-target");
      const targetSection = document.getElementById(targetId);
      sections.forEach((section) => {
        section.classList.add("hidden");
      });
      targetSection.classList.remove("hidden");
    });
  });

  buttonsSelect.forEach((button) => {
    button.onclick = function () {
      const status = this.closest(".car-card")
        .querySelector(".status")
        .textContent.trim();
      if (status === "Not Available") {
        showUnavailableNotification();
      } else {
        selectedCarCard = this.closest(".car-card");
        carIdInput.value = selectedCarCard.id.replace("car", ""); // Set car_id value
        modal.classList.remove("hidden");
        modal.style.display = "flex";
      }
    };
  });

  closeBtn.onclick = function () {
    modal.classList.add("hidden");
    modal.style.display = "none";
  };

  window.onclick = function (event) {
    if (event.target == modal) {
      modal.classList.add("hidden");
      modal.style.display = "none";
    }
  };

  bookingForm.addEventListener("submit", (e) => {
    e.preventDefault();

    const formData = new FormData(bookingForm);

    fetch("../user/process_booking.php", {
      method: "POST",
      body: formData,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          modal.classList.add("hidden");
          modal.style.display = "none";

          showSuccessNotification();
          setTimeout(() => {
            const { order_id, fullname, car_name, total_price } = data;
            const whatsappNumber = "+62895384023397";
            const message = `Pemesanan berhasil!%0A%0ADetail Pemesanan:%0A- Order ID: ${order_id}%0A- Nama Lengkap: ${fullname}%0A- Mobil: ${car_name}%0A- Total Harga: ${total_price}`;
            const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(
              message
            )}`;
            window.location.href = whatsappUrl;
          }, 3000);
        } else {
          alert(
            "Pemesanan gagal. Silakan coba lagi. " +
              (data.error ? data.error : "")
          );
        }
      })
      .catch((error) => {
        console.error("Error:", error);
        alert("Terjadi kesalahan. Silakan coba lagi.");
      });
  });

  function showSuccessNotification() {
    successNotification.classList.add("show");
    setTimeout(() => {
      successNotification.classList.remove("show");
    }, 3000);
  }

  function showUnavailableNotification() {
    unavailableNotification.classList.add("show");
    setTimeout(() => {
      unavailableNotification.classList.remove("show");
    }, 3000);
  }
});
