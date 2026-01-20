@extends('layouts.home')
@section('title_page','Data Rapot')
@section('content')

    @if (Session::has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ Session::get('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <a href="{{ route('rapot.create') }}" class="btn btn-primary">Tambah Rapot</a><br><br>
        </div>
        <div class="col-md-4 mb-3">
            <form action="#" class="flex-sm">
                <div class="input-group">
                    <input type="text" name="keyword" class="form-control" placeholder="Search" value="{{ Request::get('keyword') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary mr-2 rounded-right" type="submit"><i class="fas fa-search"></i></button>
                        <button onclick="window.location.href='{{ route('rapot.index') }}'" type="button" class="btn btn-md btn-secondary rounded"><i class="fas fa-sync-alt"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Santri</th>
                    <th>Kelas</th>
                    <th>NISN</th>
                    <th>NISM</th>
                    <th>Nilai Tahsin</th>
                    <th>Kegiatan</th>
                    <th>Keterangan</th>
                    <th>Mata Pelajaran</th>
                    <th>Nilai</th>
                    <th>Catatan Orang Tua</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rapots as $index => $rapot)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $rapot->santri->name ?? '-' }}</td>
                        <td>{{ $rapot->kelas_santri ?? '-' }}</td>
                        <td>{{ $rapot->nisn_santri ?? '-' }}</td>
                        <td>{{ $rapot->nism_santri ?? '-' }}</td>
                        <td>{{ $rapot->nilaiTahsin->nilai ?? '-' }}</td>
                        <td>{{ $rapot->kegiatan ?? '-' }}</td>
                        <td>{{ $rapot->keterangan ?? '-' }}</td>
                        <td>{{ $rapot->mataPelajaran->nama ?? '-' }}</td>
                        <td>{{ $rapot->nilai_mata_pelajaran ?? '-' }}</td>
                        <td>{{ $rapot->catatan_orang_tua_wali ?? '-' }}</td>
                        <td>
                            <button class="btn btn-sm btn-primary btn-download">Unduh Data</button>
                        </td>
                        {{-- <td>
                            <a href="{{ route('rapot.downloadPDF', $rapot->id) }}" class="btn btn-sm btn-primary">
                                Unduh Data
                            </a>
                        </td> --}}

                    </tr>
                @empty
                    <tr>
                        <td colspan="12">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 float-right">
        {{ $rapots->links() }}
    </div>

@endsection

@section('modal')
    <!-- Modal Delete -->
    <div class="modal fade" id="deleterapotModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form action="javascript:void(0)" id="deleteForm" method="post">
                @method('DELETE')
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Hapus Rapot</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah anda yakin ingin menghapus rapot ini?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" onclick="formSubmit()" class="btn btn-danger">Hapus</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script>
        function deleteData(id) {
            let url = '{{ route("rapot.destroy", ":id") }}';
            url = url.replace(':id', id);
            $("#deleteForm").attr('action', url);
        }
        function formSubmit() {
            $("#deleteForm").submit();
        }
    </script>

{{-- <script>
    document.addEventListener("DOMContentLoaded", function() {
        const { jsPDF } = window.jspdf;

        document.querySelectorAll(".btn-download").forEach(button => {
            button.addEventListener("click", function() {
                let row = this.closest("tr"); // Ambil baris tabel
                let pdf = new jsPDF();

                let content = `
                    Santri: ${row.children[1].textContent}
                    Kelas: ${row.children[2].textContent}
                    NISN: ${row.children[3].textContent}
                    NISM: ${row.children[4].textContent}
                    Nilai Tahsin: ${row.children[5].textContent}
                    Kegiatan: ${row.children[6].textContent}
                    Keterangan: ${row.children[7].textContent}
                    Mata Pelajaran: ${row.children[8].textContent}
                    Nilai: ${row.children[9].textContent}
                    Catatan Orang Tua: ${row.children[10].textContent}
                `;

                pdf.text(content, 10, 10);
                pdf.save(`Rapot_${row.children[1].textContent}.pdf`);
            });
        });
    });
</script> --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const { jsPDF } = window.jspdf;

        document.querySelectorAll(".btn-download").forEach(button => {
            button.addEventListener("click", function() {
                let row = this.closest("tr"); // Ambil data dari baris tabel
                let pdf = new jsPDF();

                // Pastikan autoTable tersedia
                if (!pdf.autoTable) {
                    console.error("autoTable tidak ditemukan. Pastikan library telah dimuat dengan benar.");
                    return;
                }

                // Ambil data dari tabel
                let namaSantri = row.children[1].textContent;
                let kelasSantri = row.children[2].textContent;
                let nisnSantri = row.children[3].textContent;
                let nismSantri = row.children[4].textContent;
                let nilaiTahsin = row.children[5].textContent;
                let kegiatan = row.children[6].textContent;
                let keterangan = row.children[7].textContent;
                let mataPelajaran = row.children[8].textContent;
                let nilaiMataPelajaran = row.children[9].textContent;
                let catatanOrtu = row.children[10].textContent;

                pdf.setFont("helvetica", "bold");
                pdf.setFontSize(12);

                // Header
                pdf.text("LAPORAN HASIL BELAJAR SANTRI", 60, 10);
                pdf.setFontSize(10);
                pdf.text(`NAMA SANTRI : ${namaSantri}`, 10, 20);
                pdf.text(`NISN        : ${nisnSantri}`, 140, 20);
                pdf.text(`KELAS       : ${kelasSantri}`, 10, 30);
                pdf.text(`NISM        : ${nismSantri}`, 140, 30);

                // A. PENGETAHUAN KEAGAMAAN
                pdf.setFont("helvetica", "bold");
                pdf.text("A. PENGETAHUAN KEAGAMAAN", 10, 40);

                // 1. TAHSIN/TAHFIDZ
                pdf.text("1. TAHSIN/TAHFIDZ", 10, 50);
                pdf.autoTable({
                    startY: 55,
                    head: [["Juz/Surat/Ayat", "Keterangan", "Deskripsi"]],
                    body: [[kegiatan, keterangan, nilaiTahsin]],
                    theme: "grid"
                });

                // 2. LITERASI KEAGAMAAN
                pdf.text("2. LITERASI KEAGAMAAN", 10, pdf.autoTable.previous.finalY + 10);
                pdf.autoTable({
                    startY: pdf.autoTable.previous.finalY + 15,
                    head: [["Kitab", "Nilai", "Predikat"]],
                    body: [[mataPelajaran, nilaiMataPelajaran, "-"]],
                    theme: "grid"
                });

                // B. CATATAN SIKAP
                pdf.text("B. CATATAN SIKAP", 10, pdf.autoTable.previous.finalY + 10);
                pdf.autoTable({
                    startY: pdf.autoTable.previous.finalY + 15,
                    head: [["Predikat", "Deskripsi"]],
                    body: [["-", "-"]],
                    theme: "grid"
                });

                // C. CATATAN ORANG TUA/WALI
                pdf.text("C. CATATAN ORANG TUA/WALI", 10, pdf.autoTable.previous.finalY + 10);
                pdf.autoTable({
                    startY: pdf.autoTable.previous.finalY + 15,
                    head: [["Catatan"]],
                    body: [[catatanOrtu]],
                    theme: "grid"
                });

                // Simpan PDF
                pdf.save(`Rapot_${namaSantri}.pdf`);
            });
        });
    });
</script>


@endsection
