<!-- Smart Instant Coastal Loader (v3.0.0 — zero artificial 1.5s blocking delay) -->
<div id="babangPageLoader" class="babang-page-loader" aria-hidden="true">
    <div class="babang-loader-core">
        <div class="babang-loader-ring"></div>
        <div class="babang-loader-emblem">
            <img src="{{ gambar_desa($desa['logo']) }}"
                 alt="Logo {{ ucfirst(setting('sebutan_desa')) . ' ' . ucwords($desa['nama_desa']) }}"
                 width="38" height="38">
        </div>
    </div>
</div>
<script>
    (function () {
        var loader = document.getElementById('babangPageLoader');
        if (!loader) return;
        var dismissed = false;
        function dismissLoader() {
            if (dismissed) return;
            dismissed = true;
            loader.classList.add('is-hidden');
            setTimeout(function () {
                if (loader && loader.parentNode) {
                    loader.style.display = 'none';
                }
            }, 380);
        }
        if (document.readyState === 'interactive' || document.readyState === 'complete') {
            requestAnimationFrame(function () { setTimeout(dismissLoader, 90); });
        } else {
            document.addEventListener('DOMContentLoaded', function () {
                requestAnimationFrame(function () { setTimeout(dismissLoader, 90); });
            }, { once: true });
        }
        window.addEventListener('load', dismissLoader, { once: true });
        setTimeout(dismissLoader, 420);
    })();
</script>
