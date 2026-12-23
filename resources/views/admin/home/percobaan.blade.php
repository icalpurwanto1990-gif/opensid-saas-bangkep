@if ($notif_percobaan)
    @php
        $sisaHari = ceil((strtotime($notif_percobaan['akhir']) - time()) / (60 * 60 * 24));
    @endphp
    <div class="row">
        <div class='col-md-12'>
            <div class="callout callout-danger">
                <h4><i class="fa fa-bullhorn"></i>&nbsp;&nbsp;Informasi Penting!</h4>
                <p align="justify">
                    {{ config_item('nama_aplikasi') ?: 'Desa Babang' }} <span class='btn-default text-red btn-xs'>Masa Evaluasi</span> tersisa <code>{{ $sisaHari }}</code> Hari lagi, silakan hubungi administrator sistem.
                </p>
            </div>
        </div>
    </div>
@endif
