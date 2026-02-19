// ================================================================================
// START CLOSE SIDEBAR WHEN CLICKED ON MENU ITEMS
// document.addEventListener("DOMContentLoaded", function () {
//   const sidebarLinks = document.querySelectorAll(".sidebar .e-off-canvas__main a");

//   sidebarLinks.forEach(link => {
//     link.addEventListener("click", () => {
//       const closeBtn = document.querySelector(".e-off-canvas__close-button, .e-off-canvas__overlay, .e-off-canvas__toggle");
      
//       if (closeBtn) {
//         closeBtn.click();
//       } else {
//         const offCanvas = document.querySelector(".e-off-canvas");
//         if (offCanvas) offCanvas.classList.remove("e-off-canvas--open");
//       }
//     });
//   });
// });
// END CLOSE SIDEBAR WHEN CLICKED ON MENU ITEMS
// ================================================================================
// Remove the class from the off-canvas menu
// jQuery(document).ready(function ($) {
//   if ($(".e-off-canvas__content nav.elementor-nav-menu__container")) {
//     $(".e-off-canvas__content nav.elementor-nav-menu__container").removeClass(
//       "elementor-nav-menu--main",
//     );
//   }
// });
// ================================================================================