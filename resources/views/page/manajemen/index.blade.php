@extends('layouts.app')

@section('content')
    <h2>Manajemen Produk</h2>

    <div class="container">
        <div class="card">
            <div class="card-header bg-primary text-white py-3"><h3>Tabel Produk</h3></div>
            <div class="card-body">
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Nama produk</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>P001</td>
                            <td>Dimsaaam Clan</td>
                            <td>Rp 75.000</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm bg-primary text-white">Edit</button>
                                    <button class="btn btn-sm bg-danger text-white">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection