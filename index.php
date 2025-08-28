<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Table Target Belajar Mandiri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="p-3">

    <div class="row mb-3 mt-3">
      <div class="col">
        <h1>Table Target Belajar Mandiri</h1>
      </div>
      <div class="col text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Add</button>
      </div>
    </div>

    <table class="table table-striped table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Mata Pelajaran</th>
          <th>Deskripsi Belajar</th>
          <th>Tanggal</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="targetTable"></tbody>
    </table>

    <!-- Modal Tambah -->
    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form id="addForm">
            <div class="modal-header">
              <h5 class="modal-title" id="addLabel">Tambah Target Belajar Mandiri</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label">Mata Pelajaran</label>
                <input type="text" class="form-control" name="judul" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Deskripsi Belajar</label>
                <input type="text" class="form-control" name="deskripsi" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" class="form-control" name="tanggal" required>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-success">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script>
      const API_URL = 'http://localhost:8000/api/target_belajar_mandiri';

      // Render table
      function renderTable() {
        fetch(`${API_URL}`)
          .then(res => res.json())
          .then(data => {
            let tbody = document.getElementById('targetTable');
            let element = '';

            if (!data.data || data.data.length === 0) {
              element = `<tr><td colspan="5" class="text-center">No Data Found</td></tr>`;
            } else {
              data.data.forEach((item, key) => {
                element += `
                  <tr>
                    <td>${key + 1}</td>
                    <td>${item.mata_pelajaran}</td>
                    <td>${item.deskripsi_belajar}</td>
                    <td>${item.tanggal}</td>
                    <td>
                      <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal${item.id}">Edit</button>
                      <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal${item.id}">Delete</button>

                      <!-- Modal Edit -->
                      <div class="modal fade" id="editModal${item.id}" tabindex="-1" aria-labelledby="editLabel${item.id}" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <form id="editForm${item.id}" onsubmit="updateTarget(event, ${item.id})">
                              <div class="modal-header">
                                <h5 class="modal-title" id="editLabel${item.id}">Update Target</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body">
                                <div class="mb-3">
                                  <label class="form-label">Judul</label>
                                  <input type="text" class="form-control" name="judul" value="${item.mata_pelajaran}" required>
                                </div>
                                <div class="mb-3">
                                  <label class="form-label">Deskripsi</label>
                                  <input type="text" class="form-control" name="deskripsi" value="${item.deskripsi_belajar}" required>
                                </div>
                                <div class="mb-3">
                                  <label class="form-label">Tanggal</label>
                                  <input type="date" class="form-control" name="tanggal" value="${item.tanggal}" required>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Update</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>

                      <!-- Modal Delete -->
                      <div class="modal fade" id="deleteModal${item.id}" tabindex="-1" aria-labelledby="deleteLabel${item.id}" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="deleteLabel${item.id}">Konfirmasi Hapus</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                              Yakin ingin menghapus target <b>${item.mata_pelajaran}</b>?
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                              <button type="button" class="btn btn-danger" onclick="deleteTarget(${item.id})" data-bs-dismiss="modal">Hapus</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </td>
                  </tr>
                `;
              });
            }

            tbody.innerHTML = element;
          })
          .catch(err => console.error('Error fetching data:', err));
      }

      renderTable();

      // Add Target
      function addTarget(event) {
        event.preventDefault();
        let form = event.target;
        let data = Object.fromEntries(new FormData(form).entries());

        fetch(`${API_URL}/store.php`    , {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(result => {
          console.log('Added:', result);
          renderTable();
          bootstrap.Modal.getInstance(document.getElementById('addModal')).hide();
          form.reset();
        })
        .catch(err => console.error(err));
      }

      document.getElementById('addForm').addEventListener('submit', addTarget);

      // Update Target
      function updateTarget(event, id) {
        event.preventDefault();
        let form = document.getElementById(`editForm${id}`);
        let data = Object.fromEntries(new FormData(form).entries());

        fetch(`${API_URL}/update.php?id=${id}`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(result => {
          console.log('Updated:', result);
          renderTable();
          bootstrap.Modal.getInstance(document.getElementById(`editModal${id}`)).hide();
        })
        .catch(err => console.error(err));
      }

      // Delete Target
      function deleteTarget(id) {
        fetch(`${API_URL}/destroy.php?id=${id}`, { method: 'DELETE' })
        .then(res => res.json())
        .then(result => {
          console.log('Deleted:', result);
          renderTable();
        })
        .catch(err => console.error(err));
      }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>