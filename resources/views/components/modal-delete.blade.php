<!-- Modal Hapus -->
<div class="modal fade" id="modalDelete" tabindex="-1" aria-labelledby="modalDeleteLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalDeleteLabel">Hapus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus data ini?</p>
                <form id="formDelete" action="#" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="yesDelete">Ya, Hapus!</button>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function () {
        // Saat modal ditampilkan
        $('#modalDelete').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // tombol pemicu modal
            var url = button.data('url'); // ambil URL dari atribut data-url
            $('#formDelete').attr('action', url); // set action form
        });

        // Saat tombol "Ya, Hapus!" diklik
        $('#yesDelete').on('click', function () {
            $('#formDelete').submit();
        });
    });
</script>
@endpush
