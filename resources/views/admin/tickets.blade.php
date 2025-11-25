@extends('layouts.admin')

@section('title', 'Kelola Tiket - AIRtix.id Admin')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="back-btn">← Kembali ke Dashboard</a>
            <h1 class="page-title">🎫 Kelola Tiket</h1>
            <p class="page-subtitle">Manage tiket penerbangan</p>
        </div>
        <button class="btn-primary" onclick="document.getElementById('addModal').style.display='block'">
            ➕ Tambah Tiket
        </button>
    </div>

    <div class="data-table">
        <div class="table-header">
            <h2>📊 Daftar Tiket ( Total: {{ $tickets->count() }} )</h2>
        </div>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Rute</th>
                        <th>Maskapai</th>
                        <th>Harga per Kursi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $ticket)
                        <tr>
                            <td>{{ $ticket->id_tiket }}</td>
                            <td>
                                <strong>{{ $ticket->asal_kota }}</strong>
                                →
                                <strong>{{ $ticket->tujuan_kota }}</strong>
                            </td>
                            <td>{{ $ticket->maskapai->nama_maskapai }}</td>
                            <td>Rp {{ number_format($ticket->maskapai->harga_satukursi, 0, ',', '.') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-edit" onclick='editTicket(@json($ticket))'>
                                        ✏️ Edit
                                    </button>
                                    
                                    <form method="POST" action="{{ route('admin.tickets.delete', $ticket->id_tiket) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" 
                                                onclick="return confirm('Yakin ingin menghapus tiket ini?')">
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
            <h2>➕ Tambah Tiket Baru</h2>
            <span class="close" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
        </div>
        <form method="POST" action="{{ route('admin.tickets.store') }}">
            @csrf
            <div class="form-group">
                <label>Kota Asal</label>
                <input type="text" name="asal_kota" placeholder="Contoh: Jakarta" required>
            </div>
            <div class="form-group">
                <label>Kota Tujuan</label>
                <input type="text" name="tujuan_kota" placeholder="Contoh: Surabaya" required>
            </div>
            <div class="form-group">
                <label>Maskapai</label>
                <select name="id_maskapai" required>
                    <option value="">-- Pilih Maskapai --</option>
                    @foreach($airlines as $airline)
                        <option value="{{ $airline->id_maskapai }}">
                            {{ $airline->nama_maskapai }} 
                            (Rp {{ number_format($airline->harga_satukursi, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary">💾 Simpan</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>✏️ Edit Tiket</h2>
            <span class="close" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
        </div>
        <form method="POST" id="editForm">
            @csrf
            @method('PUT')
            <input type="hidden" name="id_tiket" id="edit_id">
            <div class="form-group">
                <label>Kota Asal</label>
                <input type="text" name="asal_kota" id="edit_asal" required>
            </div>
            <div class="form-group">
                <label>Kota Tujuan</label>
                <input type="text" name="tujuan_kota" id="edit_tujuan" required>
            </div>
            <div class="form-group">
                <label>Maskapai</label>
                <select name="id_maskapai" id="edit_maskapai" required>
                    <option value="">-- Pilih Maskapai --</option>
                    @foreach($airlines as $airline)
                        <option value="{{ $airline->id_maskapai }}">
                            {{ $airline->nama_maskapai }} 
                            (Rp {{ number_format($airline->harga_satukursi, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary">💾 Update</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function editTicket(ticket) {
        document.getElementById('edit_id').value = ticket.id_tiket;
        document.getElementById('edit_asal').value = ticket.asal_kota;
        document.getElementById('edit_tujuan').value = ticket.tujuan_kota;
        document.getElementById('edit_maskapai').value = ticket.id_maskapai;
        document.getElementById('editForm').action = `/admin/tickets/${ticket.id_tiket}`;
        document.getElementById('editModal').style.display = 'block';
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }
</script>
@endpush