@extends('layouts.index')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Selamat Datang di RCK Helpdesk!</h1>
    </div><!-- End Page Title -->
    <section class="section">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header">
                        <div class="row">
                            <div class="col">
                                <p class="card-text fw-bold text-dark fs-5">{{ Auth::user()->role == 'user' ?
                                    "Pengaduan" :
                                    "Pengaduan Baru" }}</p>
                            </div>
                            <div class="col text-end">
                                <!-- Button trigger modal -->
                                @if (Auth::user()->userDetail->position->name !=
                                'Teknisi IT')
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#addComplaint">
                                    Buat Pengaduan
                                </button>
                                @endif
                                @include('helpdesk.complaints.modals.addComplaint')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-body">
                        <div class="row mt-2">
                            <div class="col">
                                <table data-toggle="table" data-search="true" data-pagination="true" id="itdocs"
                                    class="table table-bordered" style="width:100%">
                                    <thead class="table-dark">
                                        <tr class="text-center">
                                            <th data-width="165" class="fw-bold">Trouble ID</th>
                                            <th data-width="105">Tanggal</th>
                                            @if (Auth::user()->role != 'user' or
                                            Auth::user()->userDetail->position->name == 'Teknisi IT')
                                            <th>Pengguna</th>
                                            @endif
                                            <th>Kategori</th>
                                            <th>Permasalahan</th>
                                            @if (Auth::user()->role == 'user' and
                                            Auth::user()->userDetail->position->name != 'Teknisi IT')
                                            <th>Status</th>
                                            @endif
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        @foreach ($troubles as $item)
                                        @include('helpdesk.complaints.modals.editComplaint')
                                        @include('helpdesk.complaints.modals.deleteComplaint')
                                        @include('helpdesk.complaints.modals.setTechnicians')
                                        <tr>
                                            <td>{{ $item->troubleID }}</td>
                                            <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                            @if (Auth::user()->role != 'user' or
                                            Auth::user()->userDetail->position->name
                                            == 'Teknisi IT')
                                            <td>{{ $item->userDetail->fullname}}</td>
                                            @endif
                                            <td>
                                                @if ($item->category)
                                                {{ $item->category->name }}
                                                @else
                                                <span class="text-danger">Kategori tidak ditemukan</span>
                                                @endif
                                            </td>
                                            <td>{{ $item->trouble }}</td>
                                            @if (Auth::user()->role == 'user' and
                                            Auth::user()->userDetail->position->name != 'Teknisi IT')
                                            <td>@if ($item->status == "Added")
                                                <i class="bi bi-exclamation-triangle-fill text-warning fs-4"
                                                    title="Pengaduan Baru"></i>
                                                @elseif($item->status =="On Process") <i
                                                    class="bi bi-hourglass-split text-primary fs-4"
                                                    title="Diproses"></i>
                                                @else
                                                <i class="bi bi-check-square-fill text-success fs-4"
                                                    title="Selesai"></i>
                                                @endif
                                            </td>
                                            @endif
                                            <td>
                                                @if (Auth::user()->role == 'user' and
                                                Auth::user()->userDetail->position->name != 'Teknisi IT')
                                                @if ($item->status == "Added")
                                                <div class="btn-group dropstart">
                                                    <button class="btn btn-sm btn-secondary dropdown-toggle"
                                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-justify"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <button type="button"
                                                                class="btn btn-sm dropdown-item text-success"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editComplaint{{ $item->troubleID }}">
                                                                <i class="bi bi-pencil"></i>
                                                                Edit
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button type="button"
                                                                class="btn btn-sm dropdown-item text-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deleteComplaint{{ $item->troubleID }}">
                                                                <i class="bi bi-trash"></i>
                                                                Hapus
                                                        </li>
                                                    </ul>
                                                </div>
                                                {{-- @else
                                                <button type="button" class="btn btn-sm btn-secondary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editComplaint{{ $item->troubleID }}">
                                                    <i class="bi bi-pencil"></i>
                                                    Edit
                                                </button> --}}
                                                @endif
                                                @endif
                                                @if (Auth::user()->role != 'user')
                                                @if ($item->status == "Added")
                                                <div class="btn-group dropstart">
                                                    <button class="btn btn-sm btn-secondary dropdown-toggle"
                                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-justify"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <button type="button"
                                                                class="btn btn-sm dropdown-item text-success"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editComplaint{{ $item->troubleID }}">
                                                                <i class="bi bi-eye"></i>
                                                                Lihat Detail
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button type="button"
                                                                class="btn btn-sm dropdown-item text-secondary"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#setTechnicians{{ $item->troubleID }}">
                                                                <i class="bi bi-pencil"></i>
                                                                Pilih Teknisi
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button type="button"
                                                                class="btn btn-sm dropdown-item text-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deleteComplaint{{ $item->troubleID }}">
                                                                <i class="bi bi-trash"></i>
                                                                Hapus
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                                @endif
                                                @endif
                                                @if (Auth::user()->role == 'user' and
                                                Auth::user()->userDetail->position->name == 'Teknisi IT')
                                                @if ($item->status == "On Process")
                                                <button type="button" class="btn btn-sm btn-secondary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editComplaint{{ $item->troubleID }}">
                                                    <i class="bi bi-eye"></i>
                                                    Proses
                                                </button>
                                                @endif
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
</main><!-- End #main -->
@endsection