<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"') ?>

    <?= form_hidden('username', session()->get('username')) ?>
    
    <input type="hidden" name="kode_voucher" value="<?= esc($voucher_code) ?>">

    <?= form_hidden([
        'name'  => 'total_harga',
        'value' => '', 
        'id'    => 'total_harga'
    ]) ?>

    <div class="col-12">
        <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
        <?= form_input([
            'name'     => 'nama',
            'id'       => 'nama',
            'class'    => 'form-control',
            'value'    => session()->get('username'),
            'readonly' => true]) ?>
    </div>
    
    <div class="col-12">
        <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
        <?= form_input([
            'name'  => 'alamat',
            'id'    => 'alamat',
            'class' => 'form-control',
            'value' => $alamat ?? ''
        ]) ?>
    </div> 

    <div class="col-12"> 
        <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
        <select name="kelurahan" id="kelurahan" class="form-control">
            <?php if (!empty($kelurahan_id)): ?>
                <option value="<?= esc($kelurahan_id) ?>" selected>Daerah Terpilih</option>
            <?php endif; ?>
        </select>
    </div>
    
    <div class="col-12"> 
        <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?> 
        <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
    </div>

    <div class="col-12">
        <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
        <input type="number" name="ongkir" id="ongkir" class="form-control" readonly value="0">
    </div>
    
    <div class="col-12">
        <?= form_label('Kode Voucher Promo', 'kode_voucher_field', ['class' => 'form-label']) ?>
        <div class="input-group">
            <input type="text" id="kode_voucher" class="form-control" value="<?= esc($voucher_code) ?>" placeholder="Masukkan kode voucher di sini...">
            <button type="button" id="btn_apply_voucher" class="btn btn-secondary">Apply</button>
        </div>
        <small class="text-muted">Tersedia: PROMO2025 (10%), PROMO2026 (15%), AKHIRTAHUN (25%)</small>
    </div>

    <div class="col-12">
        <?= form_submit(
            'submit',
            'Buat Pesanan',
            ['class' => 'btn btn-primary w-100 btn-lg']) ?>
    </div>

       <?= form_close() ?> 
    </div>
    
    <div class="col-lg-6">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Sub Total</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (!empty($items)) :
                    foreach ($items as $index => $item) :
                ?>
                        <tr>
                            <td><?= esc($item['name']) ?></td>
                            <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                            <td><?= esc($item['qty']) ?></td>
                            <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                        </tr>
                <?php
                    endforeach;
                endif;
                ?>
                
                <tr class="border-top">
                    <td colspan="2"></td>
                    <td><strong>Subtotal Awal</strong></td>
                    <td class="text-end"><?= number_to_currency($total, 'IDR') ?></td>
                </tr>
                
                <?php if ($diskon_voucher > 0) : ?>
                <tr class="text-danger fw-bold">
                    <td colspan="2"></td>
                    <td>
                        Diskon Voucher 
                        (<?php 
                            if(strtoupper($voucher_code) == 'PROMO2025') echo '10%';
                            elseif(strtoupper($voucher_code) == 'PROMO2026') echo '15%';
                            elseif(strtoupper($voucher_code) == 'AKHIRTAHUN') echo '25%';
                        ?>)
                    </td>
                    <td class="text-end">- <?= number_to_currency($diskon_voucher, 'IDR') ?></td>
                </tr>
                <?php endif; ?>

                <tr>
                    <td colspan="2"></td>
                    <td>Biaya Jasa</td>
                    <td class="text-end"><?= number_to_currency($biaya_jasa, 'IDR') ?></td>
                </tr>

                <?php if ($free_mouse > 0) : ?>
                <tr class="text-success fw-bold">
                    <td colspan="2"></td>
                    <td>Free Mouse</td>
                    <td class="text-end">- <?= number_to_currency($free_mouse, 'IDR') ?></td>
                </tr>
                <?php endif; ?>

                <tr class="table-light fw-bold">
                    <td colspan="2"></td>
                    <td class="text-primary">Subtotal (Jasa + Voucher + Free Mouse)</td>
                    <td class="text-end text-primary"><?= number_to_currency($subtotal_akhir, 'IDR') ?></td>
                </tr>

                <tr>
                    <td colspan="2"></td>
                    <td>Ongkos Kirim</td>
                    <td class="text-end" id="tampil_ongkir">IDR 0</td>
                </tr>

                <tr class="table-warning fw-bold fs-5">
                    <td colspan="2"></td>
                    <td>Grand Total (incl. Ongkir)</td>
                    <td class="text-end text-success"><span id="total"><?= number_to_currency($grand_total, 'IDR') ?></span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    let ongkir = 0;
    let subtotalAkhir = <?= $subtotal_akhir ?>; 
    
    hitungTotal();

    function hitungTotal() {
        let grandTotal = subtotalAkhir + ongkir;

        $("#ongkir").val(ongkir);
        $("#tampil_ongkir").text(`IDR ${ongkir.toLocaleString('id-ID')}`);
        $("#total").text(`IDR ${grandTotal.toLocaleString('id-ID')}`);
        $("#total_harga").val(grandTotal); 
    }

    // Inisialisasi Select2
    $('#kelurahan').select2({
        placeholder: 'Cari daerah tujuan',
        minimumInputLength: 3, 
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) {
                return { q: params.term };
            },
            processResults: function(data) {
                return data;
            },
            cache: true
        }
    });

    // Fungsi pemicu muat layanan cost RajaOngkir
    function loadLayanan(id_kelurahan) {
        if(!id_kelurahan) return;

        $("#layanan").empty();
        ongkir = 0;
        hitungTotal(); 

        $.ajax({
            url: "<?= site_url('ajax/costs') ?>", 
            dataType: "json",
            data: { destination: id_kelurahan },
            success: function (data) { 
                $("#layanan").append('<option value="0">-- Pilih Layanan Pengiriman --</option>');
                data.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                        })
                    );
                });
            }
        });
    }

    // Pemicu saat user merubah pilihan kelurahan secara manual
    $("#kelurahan").on('change', function () {
        loadLayanan($(this).val());
    });

    // OTOMATIS RUN: Jika halaman membawa data kelurahan dari redirect voucher
    let existingKelurahan = $("#kelurahan").val();
    if(existingKelurahan) {
        loadLayanan(existingKelurahan);
    }

    $("#layanan").on('change', function() {
        ongkir = parseInt($(this).val()) || 0;
        hitungTotal();
    }); 

    // Tombol Apply Voucher
    $('#btn_apply_voucher').on('click', function() {
        let kode = $('#kode_voucher').val().trim();
        let alamat = $('#alamat').val();
        let kelurahan = $('#kelurahan').val(); 

        let url = "<?= site_url('checkout') ?>?kode_voucher=" + encodeURIComponent(kode);
        
        if(alamat) {
            url += "&alamat=" + encodeURIComponent(alamat);
        }
        if(kelurahan) {
            url += "&kelurahan=" + encodeURIComponent(kelurahan);
        }

        window.location.href = url;
    });

    // Handle Event Enter di input voucher
    $('#kode_voucher').on('keypress', function(e) {
        if(e.which == 13) {
            e.preventDefault();
            $('#btn_apply_voucher').click();
        }
    });
}); // Scope penutup $(document).ready() yang benar
</script>
<?= $this->endSection() ?>