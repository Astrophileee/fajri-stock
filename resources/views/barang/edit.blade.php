<div class="modal fade" tabindex="-1" role="dialog" id="modal_edit_barang">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Data Barang</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form enctype="multipart/form-data">
        <div class="modal-body">
          <input type="hidden" id="barang_id">

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Gambar</label>
                <input type="file" class="form-control" name="gambar" id="edit_gambar" onchange="previewImageEdit()">
                <img src="" class="img-preview img-fluid my-1" id="edit_gambar_preview" style="max-height: 275px; overflow:hidden; border: 1px solid black;">
                <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-gambar"></div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" class="form-control" name="nama_barang" id="edit_nama_barang">
                <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-nama_barang"></div>
              </div>

              <div class="form-group">
                <label>Jenis Barang</label>
                <input type="text" class="form-control" name="jenis_barang" id="edit_jenis_barang">
                <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-edit-jenis_barang"></div>
              </div>

              <div class="form-group">
                <label>Satuan Barang</label>
                <input type="text" class="form-control" name="satuan" id="edit_satuan">
                <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-edit-satuan"></div>
              </div>

              <div class="form-group">
                <label>Stok Minimum</label>
                <input type="number" class="form-control" name="stok_minimum" id="edit_stok_minimum">
                <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-stok_minimum"></div>
              </div>
              
              <div class="form-group">
                <label>Deskripsi</label>
                <textarea class="form-control" name="deskripsi" id="edit_deskripsi"></textarea>
                <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-deskripsi"></div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer bg-whitesmoke br">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
          <button type="button" class="btn btn-primary" id="update">Update</button>
        </div>
      </form>

    </div>
  </div>
</div>
