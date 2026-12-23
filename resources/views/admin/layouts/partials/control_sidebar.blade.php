<aside class="control-sidebar control-sidebar-light">
    <div class="box-body">
        <div class="box-group" id="accordion">
            <div class="panel box box-default">
                <div class="box-header with-border">
                    <h4 class="box-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse1">Tentang Sistem Informasi
                            <?= config_item('nama_aplikasi') ?: 'Desa Babang' ?></a>
                    </h4>
                </div>
                <div id="collapse1" class="panel-collapse collapse in">
                    <div class="box-body">
                        <p align="justify">Sistem Informasi <strong><?= config_item('nama_aplikasi') ?: 'Desa Babang' ?></strong> adalah platform pelayanan administrasi kependudukan, transparansi anggaran APBDes, dan portal informasi publik resmi <strong><?= config_item('nama_lembaga') ?: 'Pemerintah Desa Babang' ?></strong>, Kecamatan Bulagi Selatan, Kabupaten Banggai Kepulauan.</p>
                    </div>
                </div>
            </div>
            <div class="panel box box-default">
                <div class="box-header with-border">
                    <h4 class="box-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse2">Panduan Pengelolaan</a>
                    </h4>
                </div>
                <div id="collapse2" class="panel-collapse collapse">
                    <div class="box-body">
                        <p align="justify">Gunakan panel administrasi ini untuk mengelola data kependudukan, pelayanan surat warga, pengaduan masyarakat, transparansi APBDes, artikel berita, serta profil wilayah Desa Babang secara terpadu.</p>
                        <dl>
                            <dt>1. Administrator</dt>
                            <dd align="justify">Bertanggung jawab penuh atas pengelolaan data dasar desa, pengaturan sistem, dan publikasi informasi resmi desa.</dd>
                            <dt>2. Operator &amp; Redaksi</dt>
                            <dd align="justify">Membantu pelayanan surat kependudukan, pembaruan data warga, serta penerbitan berita dan pengumuman desa.</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="panel box box-default">
                <div class="box-header with-border">
                    <h4 class="box-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse3">Kontak &amp; Dukungan Teknis</a>
                    </h4>
                </div>
                <div id="collapse3" class="panel-collapse collapse">
                    <div class="box-body">
                        <ul style="padding-left: 18px;">
                            <li><strong>Instansi</strong>: Pemerintah Desa Babang, Kec. Bulagi Selatan</li>
                            <li><strong>Kabupaten</strong>: Banggai Kepulauan, Sulawesi Tengah</li>
                            <li><strong>Email Resmi</strong>: pemdes@babang-bulagiselatan.desa.id</li>
                            <li><strong>Domain Resmi</strong>: <a href="<?= config_item('brand_url') ?: 'https://babang-bulagiselatan.desa.id' ?>" target="_blank">babang-bulagiselatan.desa.id</a></li>
                            <li><strong>Dukungan Infrastruktur</strong>: Diskominfo Kab. Banggai Kepulauan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</aside>
