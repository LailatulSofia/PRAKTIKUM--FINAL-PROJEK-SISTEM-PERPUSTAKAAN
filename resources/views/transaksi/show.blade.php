@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Detail Transaksi</h3>
    </div>

    <div class="card-body">
        <table class="table">
            <tr>
                <th>Kode</th>
                <td>{{ $transaksi->kode_transaksi }}</td>
            </tr>

            <tr>
                <th>Anggota</th>
                <td>{{ $transaksi->anggota->nama }}</td>
            </tr>

            <tr>
                <th>Buku</th>
                <td>{{ $transaksi->buku->judul }}</td>
            </tr>

            <tr>
                <th>Tanggal Pinjam</th>
                <td>{{ $transaksi->tanggal_pinjam->format('d M Y') }}</td>
            </tr>

            <tr>
                <th>Harus Kembali</th>
                <td>{{ $transaksi->tanggal_kembali->format('d M Y') }}</td>
            </tr>

            <tr>
                <th>Status</th>
                <td>
                    @if($transaksi->status == 'Dipinjam')
                        <span class="badge bg-warning text-dark">
                            Dipinjam
                        </span>
                    @else
                        <span class="badge bg-success">
                            Dikembalikan
                        </span>
                    @endif
                </td>
            </tr>

            <tr>
                <th>Denda</th>
                <td>
                    Rp {{ number_format($transaksi->denda, 0, ',', '.') }}
                </td>
            </tr>
        </table>

        {{-- Tombol Pengembalian --}}
        @if($transaksi->status === 'Dipinjam')
            <button type="button" class="btn btn-success" id="btn-kembalikan">
                <i class="bi bi-arrow-return-left"></i> Kembalikan Buku
            </button>
        
            <form id="form-kembalikan" action="{{ route('transaksi.kembalikan', $transaksi->id) }}" method="POST" class="d-none">
                @csrf
                @method('PATCH')
            </form>
        @else
            @if($transaksi->tanggal_dikembalikan <= $transaksi->tanggal_kembali)
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i> Dikembalikan tepat waktu pada
                    {{ $transaksi->tanggal_dikembalikan->format('d M Y') }}
                </div>
            @else
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i> Terlambat dikembalikan!
                    Denda: Rp {{ number_format($transaksi->denda, 0, ',', '.') }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('btn-kembalikan')?.addEventListener('click', function() {
    Swal.fire({
        title: 'Konfirmasi Pengembalian',
        text: 'Apakah Anda yakin ingin mengembalikan buku ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        confirmButtonText: 'Ya, Kembalikan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('form-kembalikan').submit();
        }
    });
});
</script>
@endpush
