$(document).ready(function () {
  // Initialize the agent at application startup.
  const fpPromise = import("/assets/js/fingerprint/fingerprintjs_v3.js").then(
    (FingerprintJS) => FingerprintJS.load(),
  );

  // Get the visitor identifier when you need it.
  fpPromise
    .then((fp) => fp.get())
    .then((result) => {
      if (navigator.cookieEnabled) {
        const existingCookie = readCookie("pengunjung");
        if (existingCookie == null) {
          $("#konfirmasi-cookie").data("fingerprint", result.visitorId);
          if (sessionStorage.getItem("cookie_rejected") !== "1") {
            $("#konfirmasi-cookie").modal("show");
          }
        } else {
          // Tampilkan ke browser jika elemen #pengunjung tersedia di halaman
          const elPengunjung = document.getElementById("pengunjung");
          if (elPengunjung) {
            elPengunjung.innerHTML = existingCookie;
          }
        }
      } else {
        $("#aktifkan-cookie").modal("show");
      }
    })
    .catch(function () {
      // Abaikan jika modul fingerprint gagal dimuat agar halaman tetap dapat digunakan
    });
});

function rejectCookie() {
  try {
    sessionStorage.setItem("cookie_rejected", "1");
  } catch (e) {}

  $("#konfirmasi-cookie").modal("hide");

  const $warnModal = $(`<div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Peringatan</h4>
            </div>
            <div class="modal-body bg-danger">
                Id pengunjung tidak digunakan karena akses cookie ditolak pada sesi browser ini.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-social btn-flat btn-danger btn-sm" data-dismiss="modal"><i class='fa fa-sign-out'></i> Tutup</button>
            </div>
        </div>
    </div>
</div>`);

  $warnModal.on("hidden.bs.modal", function () {
    $(this).remove();
  });
  $warnModal.modal("show");
}

function buatPengunjungCookie(name) {
  const cookieName = name || "pengunjung";
  // This is the visitor identifier:
  const browserId =
    $("#konfirmasi-cookie").data("fingerprint") ||
    "visitor-" + Date.now().toString(36);

  try {
    sessionStorage.removeItem("cookie_rejected");
  } catch (e) {}

  // Tampilkan ke browser jika elemen #pengunjung tersedia di halaman
  const elPengunjung = document.getElementById("pengunjung");
  if (elPengunjung) {
    elPengunjung.innerHTML = browserId;
  }

  createCookie(cookieName, browserId, 360);
  $("#konfirmasi-cookie").modal("hide");
}

// Function to create the cookie
function createCookie(name, value, days) {
  var expires;

  if (days) {
    var date = new Date();
    date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
    expires = "; expires=" + date.toGMTString();
  } else {
    expires = "";
  }

  document.cookie = escape(name) + "=" + escape(value) + expires + "; path=/";
}

function readCookie(name) {
  var nameEQ = name + "=";
  var ca = document.cookie.split(";");
  for (var i = 0; i < ca.length; i++) {
    var c = ca[i];
    while (c.charAt(0) == " ") c = c.substring(1, c.length);
    if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
  }
  return null;
}

function eraseCookie(name) {
  createCookie(name, "", -1);
}

$(".copy").on("click", function () {
  var text = $("#pengunjung").get(0);
  if (!text) return;
  var selection = window.getSelection();
  var range = document.createRange();
  range.selectNodeContents(text);
  selection.removeAllRanges();
  selection.addRange(range);
  document.execCommand("copy");
});
