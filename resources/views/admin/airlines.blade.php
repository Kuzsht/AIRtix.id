@extends('layouts.admin')

@section('title', 'Kelola Maskapai - AIRtix.id Admin')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="back-btn">← Kembali ke Dashboard</a>
            <h1 class="page-title">✈️ Kelola Maskapai</h1>
            <p class="page-subtitle">Manage maskapai penerbangan</p>
        </div>
        <button class="btn-primary" onclick="document.getElementById('addModal').style.display='block'">
            ➕ Tambah Maskapai
        </button>
    </div>

    <div class="data-table">
        <div class="table-header">
            <h2>📊 Daftar Maskapai ( Total: {{ $airlines->count() }} )</h2>
        </div>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Maskapai</th>
                        <th>Harga per Kursi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($airlines as $airline)
                        <tr>
                            <td>{{ $airline->id_maskapai }}</td>
                            <td><strong>{{ $airline->nama_maskapai }}</strong></td>
                            <td>Rp {{ number_format($airline->harga_satukursi, 0, ',', '.') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-edit" onclick='editAirline(@json($airline))'>
                                        ✏️ Edit
                                    </button>
                                    
                                    <form method="POST" action="{{ route('admin.airlines.delete', $airline->id_maskapai) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" 
                                                onclick="return confirm('Yakin ingin menghapus maskapai ini?')">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>➕ Tambah Maskapai Baru</h2>
            <span class="close" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
        </div>
        <form method="POST" action="{{ route('admin.airlines.store') }}">
            @csrf
            <div class="form-group">
                <label>Nama Maskapai</label>
                <input type="text" name="nama_maskapai" required>
            </div>
            <div class="form-group">
                <label>Harga per Kursi</label>
                <input type="number" name="harga_satukursi" min="1" required>
            </div>
            <button type="submit" class="btn-primary">💾 Simpan</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>✏️ Edit Maskapai</h2>
            <span class="close" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
        </div>
        <form method="POST" id="editForm">
            @csrf
            @method('PUT')
            <input type="hidden" name="id_maskapai" id="edit_id">
            <div class="form-group">
                <label>Nama Maskapai</label>
                <input type="text" name="nama_maskapai" id="edit_nama" required>
            </div>
            <div class="form-group">
                <label>Harga per Kursi</label>
                <input type="number" name="harga_satukursi" id="edit_harga" min="1" required>
            </div>
            <button type="submit" class="btn-primary">💾 Update</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function editAirline(airline) {
        document.getElementById('edit_id').value = airline.id_maskapai;
        document.getElementById('edit_nama').value = airline.nama_maskapai;
        document.getElementById('edit_harga').value = airline.harga_satukursi;
        document.getElementById('editForm').action = `/admin/airlines/${airline.id_maskapai}`;
        document.getElementById('editModal').style.display = 'block';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }
</script>
@endpush