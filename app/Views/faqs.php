<?= $this->extend('layout/page_layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h3>Apa Kata Klien Kami? (Testimoni)</h3>
            <?php 
            // ASUMSI: Data testimoni diakses melalui variabel $testimonies. 
            // Jika Anda tetap menggunakan $data_faqs, Anda perlu menyesuaikan Controller.
            $testimonies = $data_faqs ?? []; 
            ?>
            <?php foreach ($testimonies as $testimony) : ?>
                <div class="card my-3 p-3">
                    <h5 class="h5">Dari: <?= $testimony['question'] ?></h5>
                    <p class="font-italic">"<?= $testimony['answer'] ?>"</p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>