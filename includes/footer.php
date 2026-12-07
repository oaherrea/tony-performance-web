<?php // Pie de página: cierra el HTML y carga Bootstrap JS y eventos.js. ?>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-4">
        <div class="container">
            <p class="mb-0">© <?= date('Y') ?> Tony Performance Center · © by Ós</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script src="<?= $ruta ?? '' ?>js/eventos.js"></script>
</body>

</html>
