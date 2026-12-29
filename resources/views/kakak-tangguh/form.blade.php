@extends('layouts.app')
@section('content')
<section class="section">
    <div class="section-header"><h1>Data Kakak Tangguh</h1></div>
    <div class="section-body">
        <p class="text-muted">Lengkapi data untuk usulan <strong>{{ $proposal->judul }}</strong> ({{ $proposal->jenis }}). Data ini dipakai LPPM untuk ekspor ke format Kakak Tangguh.</p>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        <form method="POST" action="{{ route('kakak-tangguh.store', $proposal->id) }}">
            @csrf
            @php
                $v = fn($k, $d = '') => old($k, $kt[$k] ?? $d);
                $sel = function ($name, $label, $options, $col = 'col-md-4') use ($v) {
                    echo '<div class="'.$col.' form-group"><label>'.$label.'</label><select name="'.$name.'" class="form-control"><option value="">— Pilih —</option>';
                    foreach ($options as $o) echo '<option value="'.e($o).'"'.($v($name) === $o ? ' selected' : '').'>'.e($o).'</option>';
                    echo '</select></div>';
                };
                $inp = function ($name, $label, $type = 'text', $col = 'col-md-4', $default = '') use ($v) {
                    echo '<div class="'.$col.' form-group"><label>'.$label.'</label><input type="'.$type.'" name="'.$name.'" class="form-control" value="'.e($v($name, $default)).'"></div>';
                };
            @endphp

            <div class="card"><div class="card-header"><h4>Data Program</h4></div><div class="card-body">
                <div class="row">
                    {!! $inp('tanggal_mulai','Tanggal Mulai','date','col-md-3', optional($proposal->created_at)->format('Y-m-d')) !!}
                    {!! $inp('tanggal_selesai','Tanggal Selesai','date','col-md-3') !!}
                    {!! $inp('tema','Tema Kegiatan','text','col-md-6') !!}
                    {!! $sel('konsorsium','Konsorsium',$opsi['konsorsium'],'col-md-8') !!}
                    {!! $sel('urgensi','Urgensi',$opsi['urgensi'],'col-md-4') !!}
                    {!! $sel('kolaborasi','Kolaborasi Mitra',$opsi['kolaborasi'],'col-md-6') !!}
                    {!! $sel('kerjasama_ptn','Kerjasama PTN',['Ya','Tidak'],'col-md-3') !!}
                    {!! $sel('status_kegiatan','Status Kegiatan',['Selesai','Berlangsung'],'col-md-3') !!}
                </div>
                <div class="form-group"><label>SDG (centang yang sesuai)</label><div class="row">
                    @foreach($opsi['sdg'] as $sdg)
                        <div class="col-md-4"><label class="font-weight-normal"><input type="checkbox" name="sdg[]" value="{{ $sdg }}" {{ in_array($sdg, $kt['sdg'] ?? []) ? 'checked' : '' }}> {{ $sdg }}</label></div>
                    @endforeach
                </div></div>
                <div class="row">
                    {!! $inp('jumlah_dosen','Jumlah Dosen','number','col-md-2') !!}
                    {!! $inp('jumlah_mahasiswa','Jumlah Mahasiswa','number','col-md-2') !!}
                    {!! $inp('jumlah_kader','Jumlah Kader','number','col-md-2') !!}
                    {!! $inp('kepakaran','Kepakaran Dosen','text','col-md-3') !!}
                    {!! $inp('prodi_mahasiswa','Program Studi Mahasiswa','text','col-md-3') !!}
                </div>
                <div class="row">
                    <div class="col-md-3 form-group"><label>Provinsi</label>
                        <select name="provinsi" id="ktProvinsi" class="form-control" data-awal="{{ $v('provinsi','Jawa Timur') }}"></select></div>
                    {!! $sel('koridor','Koridor (khusus Jawa Timur)',$opsi['koridor'],'col-md-3') !!}
                    <div class="col-md-3 form-group"><label>Kabupaten/Kota</label>
                        <select name="kabupaten" id="ktKabupaten" class="form-control" data-awal="{{ $v('kabupaten','Kota Probolinggo') }}"></select></div>
                    <div class="col-md-3 form-group"><label>Kecamatan</label>
                        <select name="kecamatan" id="ktKecamatan" class="form-control" data-awal="{{ $v('kecamatan') }}"></select></div>
                    <div class="col-md-4 form-group"><label>Desa/Kelurahan</label>
                        <select name="desa" id="ktDesa" class="form-control" data-awal="{{ $v('desa') }}"></select></div>
                </div>
                <div class="form-group"><label>Deskripsi Program</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ $v('deskripsi') }}</textarea></div>
                <div class="row">
                    {!! $inp('url_laporan','URL Laporan Kegiatan (link publik/Drive)','url','col-md-4', $proposal->gdrive_link) !!}
                    {!! $inp('url_dokumentasi','URL Dokumentasi Kegiatan','url','col-md-4') !!}
                    {!! $inp('url_mou','URL MOU Mitra','url','col-md-4') !!}
                </div>
            </div></div>

            <div class="card"><div class="card-header"><h4>Sumber Dana, Mitra &amp; Luaran</h4></div><div class="card-body">
                @php
                    $danaList = $kt['sumber_dana_list'] ?? [['jenis'=>$kt['sumber_dana'] ?? '', 'nilai'=>$kt['nilai_dana'] ?? ($proposal->dana_disetujui ?? $proposal->dana_usulan)]];
                    $mitraList = $kt['mitra_list'] ?? [['tipe'=>$kt['tipe_mitra'] ?? '', 'nama'=>$kt['nama_mitra'] ?? '', 'peran'=>$kt['peran_mitra'] ?? '']];
                    $luaranList = $kt['luaran_list'] ?? [['kategori'=>$kt['kategori_luaran'] ?? '', 'judul'=>$kt['judul_luaran'] ?? '', 'jenis_publikasi'=>$kt['jenis_publikasi'] ?? '', 'status_hki'=>$kt['status_hki'] ?? '', 'url'=>$kt['url_luaran'] ?? '']];
                @endphp
                <label class="font-weight-bold">Sumber Dana</label>
                <div id="danaRows">
                @foreach($danaList as $i => $d)
                <div class="row kt-row">
                    <div class="col-md-5 form-group"><select name="sumber_dana_list[{{ $i }}][jenis]" class="form-control">
                        <option value="">— Pilih —</option>
                        @foreach($opsi['sumber_dana'] as $o)<option value="{{ $o }}" {{ ($d['jenis'] ?? '') === $o ? 'selected' : '' }}>{{ $o }}</option>@endforeach
                    </select></div>
                    <div class="col-md-5 form-group"><input type="number" name="sumber_dana_list[{{ $i }}][nilai]" class="form-control" placeholder="Nilai Dana (Rp)" value="{{ $d['nilai'] ?? '' }}"></div>
                    <div class="col-md-2 form-group"><button type="button" class="btn btn-outline-danger kt-hapus">Hapus</button></div>
                </div>
                @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary mb-3" data-tambah="danaRows">+ Tambah Sumber Dana</button>

                <label class="font-weight-bold d-block">Mitra</label>
                <div id="mitraRows">
                @foreach($mitraList as $i => $m)
                <div class="row kt-row">
                    <div class="col-md-3 form-group"><select name="mitra_list[{{ $i }}][tipe]" class="form-control">
                        <option value="">— Tipe Mitra —</option>
                        @foreach($opsi['tipe_mitra'] as $o)<option value="{{ $o }}" {{ ($m['tipe'] ?? '') === $o ? 'selected' : '' }}>{{ $o }}</option>@endforeach
                    </select></div>
                    <div class="col-md-4 form-group"><input type="text" name="mitra_list[{{ $i }}][nama]" class="form-control" placeholder="Nama Mitra" value="{{ $m['nama'] ?? '' }}"></div>
                    <div class="col-md-3 form-group"><input type="text" name="mitra_list[{{ $i }}][peran]" class="form-control" placeholder="Peran Mitra" value="{{ $m['peran'] ?? '' }}"></div>
                    <div class="col-md-2 form-group"><button type="button" class="btn btn-outline-danger kt-hapus">Hapus</button></div>
                </div>
                @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary mb-3" data-tambah="mitraRows">+ Tambah Mitra</button>

                <label class="font-weight-bold d-block">Luaran</label>
                <div id="luaranRows">
                @foreach($luaranList as $i => $l)
                <div class="row kt-row">
                    <div class="col-md-3 form-group"><select name="luaran_list[{{ $i }}][kategori]" class="form-control">
                        <option value="">— Kategori —</option>
                        @foreach($opsi['kategori_luaran'] as $o)<option value="{{ $o }}" {{ ($l['kategori'] ?? '') === $o ? 'selected' : '' }}>{{ $o }}</option>@endforeach
                    </select></div>
                    <div class="col-md-3 form-group"><input type="text" name="luaran_list[{{ $i }}][judul]" class="form-control" placeholder="Judul Luaran" value="{{ $l['judul'] ?? '' }}"></div>
                    <div class="col-md-2 form-group"><select name="luaran_list[{{ $i }}][jenis_publikasi]" class="form-control">
                        <option value="">— Publikasi —</option>
                        @foreach($opsi['jenis_publikasi'] as $o)<option value="{{ $o }}" {{ ($l['jenis_publikasi'] ?? '') === $o ? 'selected' : '' }}>{{ $o }}</option>@endforeach
                    </select></div>
                    <div class="col-md-2 form-group"><select name="luaran_list[{{ $i }}][status_hki]" class="form-control">
                        <option value="">— HKI —</option>
                        @foreach(['Didaftarkan','Granted'] as $o)<option value="{{ $o }}" {{ ($l['status_hki'] ?? '') === $o ? 'selected' : '' }}>{{ $o }}</option>@endforeach
                    </select></div>
                    <div class="col-md-2 form-group"><button type="button" class="btn btn-outline-danger kt-hapus">Hapus</button></div>
                    <div class="col-md-10 form-group"><input type="url" name="luaran_list[{{ $i }}][url]" class="form-control" placeholder="URL Bukti Luaran" value="{{ $l['url'] ?? '' }}"></div>
                </div>
                @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary" data-tambah="luaranRows">+ Tambah Luaran</button>
            </div></div>

            @if($pengabdian)
            <div class="card"><div class="card-header"><h4>Dampak Pengabdian (Form A)</h4></div><div class="card-body">
                <div class="row">
                    {!! $sel('ada_penerima','Ada Penerima Langsung?',['Ya','Tidak'],'col-md-3') !!}
                    {!! $sel('rentang_wilayah','Rentang Wilayah Terdampak (desa)',['<5','5-10','10<'],'col-md-3') !!}
                    {!! $inp('penerima_langsung','Jumlah Penerima Langsung','number','col-md-3') !!}
                    {!! $inp('penerima_tidak_langsung','Jumlah Penerima Tidak Langsung','number','col-md-3') !!}
                    {!! $sel('satuan','Satuan Penerima',$opsi['satuan'],'col-md-3') !!}
                    {!! $inp('jumlah_laki','Jumlah Laki-laki','number','col-md-3') !!}
                    {!! $inp('jumlah_perempuan','Jumlah Perempuan','number','col-md-3') !!}
                    {!! $sel('manfaat_berlanjut','Manfaat Berlanjut?',['Ya','Sebagian','Tidak','Belum dapat dinilai'],'col-md-3') !!}
                    {!! $inp('nilai_sebelum','Nilai Sebelum','number','col-md-3') !!}
                    {!! $inp('nilai_sesudah','Nilai Sesudah','number','col-md-3') !!}
                    {!! $inp('persentase','Persentase Perubahan','number','col-md-3') !!}
                    {!! $sel('rentang_usia','Rentang Usia',$opsi['usia'],'col-md-3') !!}
                </div>
                <div class="form-group"><label>Kelompok Penerima Langsung</label><div class="row">
                    @foreach($opsi['kelompok'] as $k)
                        <div class="col-md-3"><label class="font-weight-normal"><input type="checkbox" name="kelompok[]" value="{{ $k }}" {{ in_array($k, $kt['kelompok'] ?? []) ? 'checked' : '' }}> {{ $k }}</label></div>
                    @endforeach
                </div></div>
                <div class="row">
                    {!! $inp('bentuk_manfaat','Bentuk Manfaat','text','col-md-4') !!}
                    {!! $inp('indikator_dampak','Indikator Dampak','text','col-md-4') !!}
                    {!! $inp('mekanisme','Mekanisme Keberlanjutan','text','col-md-4') !!}
                </div>
                <div class="form-group"><label>Ringkasan Hasil</label>
                    <textarea name="ringkasan_hasil" class="form-control" rows="3">{{ $v('ringkasan_hasil') }}</textarea></div>
                <div class="row">
                    {!! $sel('jenis_bukti','Jenis Bukti',$opsi['jenis_bukti'],'col-md-4') !!}
                    {!! $inp('url_bukti_a','URL Bukti','url','col-md-8') !!}
                </div>
            </div></div>
            @else
            <div class="card"><div class="card-header"><h4>Dampak Penelitian (Form B)</h4></div><div class="card-body">
                <div class="row">
                    {!! $inp('penerima_langsung','Jumlah Penerima Langsung','number','col-md-3') !!}
                    {!! $inp('penerima_tidak_langsung','Jumlah Penerima Tidak Langsung','number','col-md-3') !!}
                    {!! $sel('skala_dampak','Skala Dampak (1-5)',['1','2','3','4','5'],'col-md-3') !!}
                    {!! $sel('status_penerapan','Status Penerapan',$opsi['status_penerapan'],'col-md-3') !!}
                    {!! $sel('rentang_sitasi','Rentang Sitasi',$opsi['sitasi'],'col-md-4') !!}
                    {!! $sel('kolaborasi_konsorsium','Kolaborasi Konsorsium?',['ya','tidak'],'col-md-4') !!}
                    {!! $sel('perubahan_utama','Perubahan Utama',$opsi['perubahan_b'],'col-md-4') !!}
                </div>
                <div class="form-group"><label>Penerima Manfaat</label><div class="row">
                    @foreach($opsi['penerima_b'] as $k)
                        <div class="col-md-3"><label class="font-weight-normal"><input type="checkbox" name="penerima_b[]" value="{{ $k }}" {{ in_array($k, $kt['penerima_b'] ?? []) ? 'checked' : '' }}> {{ $k }}</label></div>
                    @endforeach
                </div></div>
                <div class="form-group"><label>Kontribusi Keilmuan</label><div class="row">
                    @foreach($opsi['keilmuan'] as $k)
                        <div class="col-md-6"><label class="font-weight-normal"><input type="checkbox" name="keilmuan[]" value="{{ $k }}" {{ in_array($k, $kt['keilmuan'] ?? []) ? 'checked' : '' }}> {{ $k }}</label></div>
                    @endforeach
                </div></div>
            </div></div>
            @endif

            <button class="btn btn-primary btn-lg">Simpan Data Kakak Tangguh</button>
            <a href="{{ route('dosen.laporan.index') }}" class="btn btn-secondary btn-lg">Kembali</a>
        </form>
    </div>
</section>
@push('scripts')
<script>
(function(){
  const url = "{{ route('kakak-tangguh.lokasi') }}";
  const prov=document.getElementById('ktProvinsi'), kab=document.getElementById('ktKabupaten'),
        kec=document.getElementById('ktKecamatan'), desa=document.getElementById('ktDesa'),
        kor=document.querySelector('select[name="koridor"]');
  async function isi(el, level, key){
    const awal = el.dataset.awal || el.value;
    let list=[]; try{ list=await (await fetch(url+'?level='+level+'&key='+encodeURIComponent(key))).json(); }catch(e){}
    el.innerHTML='<option value="">— Pilih —</option>'+list.map(x=>'<option'+(x===awal?' selected':'')+'>'+x+'</option>').join('');
    if(awal && !list.includes(awal)){ const o=document.createElement('option'); o.textContent=awal; o.selected=true; el.appendChild(o); }
    el.dataset.awal='';
  }
  async function rantai(){
    await isi(kab,'kabupaten', prov.value==='Jawa Timur' ? prov.value+'|'+(kor.value||'Lain-lain') : prov.value);
    await isi(kec,'kecamatan', prov.value+'|'+kab.value);
    await isi(desa,'desa', kab.value+'|'+kec.value);
  }
  isi(prov,'provinsi','').then(rantai);
  prov.addEventListener('change',()=>{kab.dataset.awal=kec.dataset.awal=desa.dataset.awal=''; rantai();});
  kor.addEventListener('change',()=>{kab.dataset.awal=kec.dataset.awal=desa.dataset.awal=''; rantai();});
  kab.addEventListener('change',async()=>{kec.dataset.awal=desa.dataset.awal=''; await isi(kec,'kecamatan',prov.value+'|'+kab.value); await isi(desa,'desa',kab.value+'|'+kec.value);});
  kec.addEventListener('change',()=>{desa.dataset.awal=''; isi(desa,'desa',kab.value+'|'+kec.value);});

  document.querySelectorAll('[data-tambah]').forEach(btn=>btn.addEventListener('click',()=>{
    const wrap=document.getElementById(btn.dataset.tambah), rows=wrap.querySelectorAll('.kt-row');
    const clone=rows[rows.length-1].cloneNode(true), idx=rows.length;
    clone.querySelectorAll('input,select').forEach(el=>{ el.name=el.name.replace(/\[\d+\]/,'['+idx+']'); el.value=''; });
    wrap.appendChild(clone);
  }));
  document.addEventListener('click',e=>{
    if(!e.target.classList.contains('kt-hapus')) return;
    const row=e.target.closest('.kt-row');
    if(row.parentElement.querySelectorAll('.kt-row').length>1) row.remove();
    else row.querySelectorAll('input,select').forEach(el=>el.value='');
  });
})();
</script>
@endpush
@endsection
