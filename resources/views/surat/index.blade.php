@extends('layouts.index')


@section('content')
<button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#exampleModal">
    Tambah Surat
</button>
        <div class="card">
            <div class = "card_body">
                <table class = "table table-sm">
            <tr> 
                <td>No</td>
                <td>Nomor Surat</td>
                <td>Tgl surat</td>
                <td>Nama surat</td>
                <td>Aksi</td>
            </tr>

                @if ($surat->isEmpty())
                    <tr> 
                        <td class= "text-center" colspan="5" >
                            Tidak Ada Data</td>
                    </tr>
                @endif
                <tbody>
                @foreach ($surat as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->no_surat }}</td>
                        <td>{{ $item->tgl_surat }}</td>
                        <td>{{ $item->jenis?->nama_surat }}</td>
                        
                        <td>
                            <a target = "_blank" class="btn btn-secondary" 
                            href="{{ route('surat.show', $item->id)}}">preview</a>
                            <a class="btn btn-warning" href="{{ route('surat.edit', $item->id)}}">edit</a>    
                            <form action="{{ route('surat.destroy', $item->id)}}" method ="POST"
                                 style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit" 
                                onclick="return confirm('anda yakin?')">delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </div>
    </div>
</table>



<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Pilih Surat</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('surat.create') }}">
            <select name="jenis" id="jenis" class="form-select">
                @foreach ($jenis_surat as $jenis)
                    <option value="{{ $jenis->id }}">{{ $jenis->nama_surat }}</option>
                @endforeach    
            </select>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Buat Surat</button>
      </div>
      </form>
    </div>
  </div>
</div>
@endsection
