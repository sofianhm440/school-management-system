import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

// MOBILE NAVBAR
const hamburger = document.getElementById("hamburger");
const navbarMenu = document.getElementById("navbar-menu");

if (hamburger && navbarMenu) {
    hamburger.addEventListener("click", function () {
        navbarMenu.classList.toggle("active");
        hamburger.classList.toggle("active");

        const isOpen = navbarMenu.classList.constains("active");

        hamburger.setAttribute("aria-expanded", isOpen);
    });
}

// CLOSE MENU AFTER CLICKING A LINK
const navLinks = navbarMenu.querySelectorAll("a");

navLinks.forEach(function (link) {
    link.addEventListener("click", function () {
        navbarMenu.classList.remove("active");
        hamburger.classList.remove("active");

        hamburger.setAttribute("aria-expanded", "false");
    });
});

// CLOSE MENU WHEN CLICKING OUTSIDE
document.addEventListener("click", function (event) {
    const clickedInsideNavbar = event.target.closest(".navbar");

    if (!clickedInsideNavbar && navbarMenu.classList.contains("active")) {
        navbarMenu.classList.remove("active");
        hamburger.classList.remove("active");

        hamburger.setAttribute("aria-expanded", "false");
    }
});

// FACILITIES LIGHTBOX
const facilityImages = document.querySelectorAll(".facility-image-button");
const facilityLightbox = document.getElementById("facilityLightbox");
const lightboxImage = document.getElementById("lightboxImage");
const lightboxClose = document.getElementById("lightboxClose");

// Buka foto ketika diklik
facilityImages.forEach(function (button) {
    button.addEventListener("click", function () {
        const image = button.querySelector("img");

        lightboxImage.src = image.src;
        lightboxImage.alt = image.alt;

        facilityLightbox.classList.add("active");
    });
});

// Tutup melalui tombol X
if (lightboxClose) {
    lightboxClose.addEventListener("click", function () {
        facilityLightbox.classList.remove("active");
    });
}

// Tutup ketika klik area gelap
if (facilityLightbox) {
    facilityLightbox.addEventListener("click", function (event) {
        if (event.target === facilityLightbox) {
            facilityLightbox.classList.remove("active");
        }
    });
}

// Tutup menggunakan tombol Escape
document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
        facilityLightbox.classList.remove("active");
    }
});

// GALLERY LIGHTBOX
const galleryImages = document.querySelectorAll(".gallery-image-button");
const galleryLightbox = document.getElementById("galleryLightbox");
const galleryLightboxImage = document.getElementById("galleryLightboxImage");
const galleryLightboxClose = document.getElementById("galleryLightboxClose");

galleryImages.forEach(function (button) {
    button.addEventListener("click", function () {
        const image = button.querySelector("img");

        galleryLightboxImage.src = image.src;
        galleryLightboxImage.alt = image.alt;

        galleryLightbox.classList.add("active");
    });
});

if (galleryLightboxClose) {
    galleryLightboxClose.addEventListener("click", function () {
        galleryLightbox.classList.remove("active");
    });
}

if (galleryLightbox) {
    galleryLightbox.addEventListener("click", function (event) {
        if (event.target === galleryLightbox) {
            galleryLightbox.classList.remove("active");
        }
    });
}

// CLOSE GALLERY DENGAN TOMBOL ESCAPE
document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
        galleryLightbox.classList.remove("active");
    }
});

// SCROLL REVEAL ANIMATION
document.addEventListener("DOMContentLoaded", function () {
    const revealElements = document.querySelectorAll(".reveal");

    const revealObserver = new IntersectionObserver(
        function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    console.log("Reveal aktif:", entry.target);

                    entry.target.classList.add("active");

                    console.log("Class sekarang:", entry.target.className);

                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.05,
        },
    );

    revealElements.forEach(function (element) {
        revealObserver.observe(element);
    });
});

// NEWS FILTER & PAGINATION
document.addEventListener("DOMContentLoaded", function () {
    const filterButtons = document.querySelectorAll(".news-filter-button");
    const newsCards = document.querySelectorAll(".all-news-card");

    const prevButton = document.querySelectorAll(".pagination-button")[0];
    const nextButton = document.querySelectorAll(".pagination-button")[1];
    const pageButtons = document.querySelectorAll(".pagination-number");

    const itemsPerPage = 3;

    let currentPage = 1;
    let selectedCategory = "all";

    function renderNews() {
        // Filter berita berdasarkan kategori
        const filteredCards = Array.from(newsCards).filter(function (card) {
            return (
                selectedCategory === "all" ||
                card.dataset.category === selectedCategory
            );
        });

        // Hitung jumlah halaman
        const totalPages = Math.max(
            1,
            Math.ceil(filteredCards.length / itemsPerPage),
        );

        // Pastikan halaman tetap valid
        currentPage = Math.min(currentPage, totalPages);

        // Sembunyikan semua berita
        newsCards.forEach(function (card) {
            card.style.display = "none";
        });

        // Tampilkan berita sesuai halaman
        const startIndex = (currentPage - 1) * itemsPerPage;
        const visibleCards = filteredCards.slice(
            startIndex,
            startIndex + itemsPerPage,
        );

        visibleCards.forEach(function (card) {
            card.style.display = "";
        });

        // Atur tombol nomor halaman
        pageButtons.forEach(function (button, index) {
            const pageNumber = index + 1;

            button.style.display = pageNumber <= totalPages ? "" : "none";

            button.textContent = pageNumber;
            button.classList.toggle("active", pageNumber === currentPage);
        });

        // Atur tombol sebelumnya dan berikutnya
        prevButton.disabled = currentPage === 1;
        nextButton.disabled = currentPage === totalPages;
    }

    // Filter kategori
    filterButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            selectedCategory = button.dataset.filter;
            currentPage = 1;

            filterButtons.forEach(function (btn) {
                btn.classList.remove("active");
            });

            button.classList.add("active");

            renderNews();
        });
    });

    // Tombol nomor halaman
    pageButtons.forEach(function (button, index) {
        button.addEventListener("click", function () {
            currentPage = index + 1;
            renderNews();
        });
    });

    // Tombol halaman sebelumnya
    prevButton.addEventListener("click", function () {
        if (currentPage > 1) {
            currentPage--;
            renderNews();
        }
    });

    // Tombol halaman berikutnya
    nextButton.addEventListener("click", function () {
        currentPage++;
        renderNews();
    });

    // Tampilkan halaman pertama
    renderNews();
});

// GALLERY CATEGORY FILTER
document.addEventListener("DOMContentLoaded", function () {
    const filterButtons = document.querySelectorAll(".gallery-filter");
    const galleryItems = document.querySelectorAll(".gallery-photo-item");

    filterButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            const selectedCategory = button.dataset.filter;

            filterButtons.forEach(function (btn) {
                btn.classList.remove("active");
            });

            button.classList.add("active");

            galleryItems.forEach(function (item) {
                const itemCategory = item.dataset.category;

                if (
                    selectedCategory === "all" ||
                    selectedCategory === itemCategory
                ) {
                    item.style.display = "";
                } else {
                    item.style.display = "none";
                }
            });
        });
    });
});

// GALLERY LIGHTBOX
document.addEventListener("DOMContentLoaded", function () {
    const galleryItems = document.querySelectorAll(".gallery-photo-item");
    const lightbox = document.querySelector(".gallery-lightbox");
    const lightboxImage = lightbox.querySelector("img");
    const closeButton = document.querySelector(".gallery-lightbox-close");

    galleryItems.forEach(function (item) {
        item.addEventListener("click", function () {
            const image = item.querySelector("img");

            lightboxImage.src = image.src;
            lightboxImage.alt = image.alt;

            lightbox.classList.add("active");
        });
    });

    closeButton.addEventListener("click", function () {
        lightbox.classList.remove("active");
    });

    lightbox.addEventListener("click", function (event) {
        if (event.target === lightbox) {
            lightbox.classList.remove("active");
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            lightbox.classList.remove("active");
        }
    });
});

// PPDB FAQ ACCORDION
document.addEventListener("DOMContentLoaded", function () {
    const faqItems = document.querySelectorAll(".ppdb-faq-item");

    faqItems.forEach(function (item) {
        const question = item.querySelector(".ppdb-faq-question");

        question.addEventListener("click", function () {
            item.classList.toggle("active");
        });
    });
});
