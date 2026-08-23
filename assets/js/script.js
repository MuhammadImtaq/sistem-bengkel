
document.querySelectorAll(".btn-delete").forEach((button) => {
  button.addEventListener("click", function (e) {
    if (!confirm("Yakin ingin menghapus data?")) {
      e.preventDefault();
    }
  });
});

const themeToggler = document.querySelector(".theme-toggler");

// Load theme saat halaman dibuka
if (localStorage.getItem("theme") === "dark") {
  document.body.classList.add("dark-theme-variables");

  if(themeToggler){
      themeToggler.querySelector("span:nth-child(1)").classList.remove("active");
      themeToggler.querySelector("span:nth-child(2)").classList.add("active");
  }
}

document.querySelectorAll(".btn-delete").forEach((button) => {
  button.addEventListener("click", function (e) {
    if (!confirm("Yakin ingin menghapus data?")) {
      e.preventDefault();
    }
  });
});

if(themeToggler){

    themeToggler.addEventListener("click", () => {

        document.body.classList.toggle("dark-theme-variables");

        themeToggler
        .querySelector("span:nth-child(1)")
        .classList.toggle("active");

        themeToggler
        .querySelector("span:nth-child(2)")
        .classList.toggle("active");

        if(
            document.body.classList.contains(
                "dark-theme-variables"
            )
        ){
            localStorage.setItem(
                "theme",
                "dark"
            );
        }else{
            localStorage.setItem(
                "theme",
                "light"
            );
        }

    });

}

document.querySelectorAll("a").forEach(link => {

    const href = link.getAttribute("href");

    if(
        href &&
        !href.startsWith("#") &&
        !href.startsWith("javascript:")
    ){

        link.addEventListener("click", function(e){

            e.preventDefault();

            document.body.classList.add("fade-out");

            setTimeout(() => {

                window.location.href = href;

            }, 250);

        });

    }

});

// Jam realtime
function updateClock() {
  const now = new Date();

  const jam = String(now.getHours()).padStart(2, "0");
  const menit = String(now.getMinutes()).padStart(2, "0");
  const detik = String(now.getSeconds()).padStart(2, "0");

  const clock = document.getElementById("clock");

  if (clock) {
    clock.innerHTML = `${jam}:${menit}:${detik}`;
  }
}

setInterval(updateClock, 1000);
updateClock();