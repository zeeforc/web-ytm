document.addEventListener("DOMContentLoaded", function () {
  const video = document.querySelector("#video");
  const playlistItems = document.querySelectorAll(".video");

  // Inisialisasi: Jangan putar video saat halaman dimuat
  video.pause();

  // Fungsi untuk memutar video dari playlist
  playlistItems.forEach((item) => {
    item.addEventListener("click", function () {
      // Dapatkan sumber video dari elemen yang dipilih
      const newSrc = this.querySelector("video").getAttribute("src");
      video.setAttribute("src", newSrc);

      // Putar video
      video.play();

      // Hentikan video lainnya
      video.pause();
      video.currentTime = 0;
    });
  });

  // Memungkinkan pengendalian play/pause dengan tombol
  document.querySelector("#play").addEventListener("click", function () {
    if (video.paused) {
      video.play();
    } else {
      video.pause();
    }
  });
});
