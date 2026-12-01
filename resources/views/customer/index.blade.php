@extends('layouts.app')

@section('title', 'Kelola Customer - OurWedding')

@section('content')

<style>
.customer-page {
    background: #fcf8f9;
    min-height: 80vh;
    padding: 35px 15px;
    color: #45333a;
}
.customer-wrap {max-width:1200px;margin:auto;}
.customer-heading {
    background:linear-gradient(120deg,#491025,#923b58);
    padding:30px;border-radius:18px;color:white;
    margin-bottom:25px;
}
.customer-heading h1 {
    font-family:'Playfair Display',serif;
    font-size:29px;margin:0 0 8px;
}
.customer-heading p {color:#f4dce4;font-size:13px;margin:0;}
.customer-box {
    background:white;border:1px solid #f0e4e8;
    padding:24px;border-radius:17px;
    box-shadow:0 5px 20px rgba(75,16,37,.04);
}
.customer-toolbar {
    display:flex;justify-content:space-between;
    align-items:center;gap:15px;flex-wrap:wrap;
    margin-bottom:22px;
}
.customer-toolbar h2 {
    font-family:'Playfair Display',serif;
    color:#641c35;font-size:21px;margin:0;
}
.search-form {display:flex;gap:8px;flex-wrap:wrap;}
.search-form input {
    border:1px solid #ead8df;border-radius:9px;
    padding:11px 13px;min-width:230px;outline:none;
}
.search-form input:focus {border-color:#923b58;}
.btn-search,.btn-reset {
    border:0;border-radius:9px;padding:11px 17px;
    text-decoration:none;font-size:12px;cursor:pointer;
}
.btn-search {background:#641c35;color:white;}
.btn-reset {background:#f8e9ee;color:#641c35;}
.customer-table {width:100%;border-collapse:collapse;min-width:650px;}
.customer-table th {
    background:#faf1f4;color:#641c35;
    padding:14px;text-align:left;font-size:11px;
}
.customer-table td {
    padding:15px 14px;border-bottom:1px solid #f3e9ed;
    font-size:12px;
}
.customer-table tr:hover td {background:#fffbfc;}
.customer-avatar {
    width:36px;height:36px;border-radius:50%;
    background:#f8e9ee;color:#641c35;
    display:inline-grid;place-items:center;
    font-weight:bold;margin-right:9px;
}
.customer-name {display:flex;align-items:center;font-weight:600;}
.customer-role {
    background:#f8e9ee;color:#761f3d;
    border-radius:20px;padding:5px 10px;font-size:10px;
}
.action-links {display:flex;gap:6px;flex-wrap:wrap;}
.action-links a,.action-links button {
    border:0;border-radius:7px;padding:7px 10px;
    text-decoration:none;font-size:11px;cursor:pointer;
}
.btn-detail {background:#f0eaf8;color:#63428a;}
.btn-edit {background:#fbf1e3;color:#94682d;}
.btn-delete {background:#fae9ec;color:#a52b45;}
.alert-success {
    background:#eaf6ef;color:#247448;
    padding:13px 16px;border-radius:10px;
    margin-bottom:18px;font-size:13px;
}
.alert-error {
    background:#fae9ec;color:#a52b45;
    padding:13px 16px;border-radius:10px;
    margin-bottom:18px;font-size:13px;
}
.table-responsive {overflow-x:auto;}
.pagination {
    display:flex;justify-content:center;gap:7px;
    flex-wrap:wrap;margin-top:25px;
}
.pagination a,.pagination span {
    padding:8px 12px;border:1px solid #ead8df;
    border-radius:7px;text-decoration:none;
    color:#641c35;font-size:12px;
}
.pagination .active span {
    background:#641c35;color:white;border-color:#641c35;
}
.empty-customer {
    text-align:center;padding:35px;color:#987e87;
}
@media(max-width:600px) {
    .customer-page {padding:20px 8px;}
    .customer-box {padding:15px;}
    .search-form,.search-form input {width:100%;}
    .btn-search,.btn-reset {flex:1;text-align:center;}
}
</style>

<div class="customer-page">
<div class="customer-wrap">

    <div class="customer-heading">
        <h1>Kelola Customer ♡</h1>
        <p>Kelola seluruh akun pelanggan yang terdaftar di OurWedding.</p>
    </div>

    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="customer-box">

        <div class="customer-toolbar">
            <div>
                <h2>Data Customer</h2>
                <small style="color:#987e87;">
                    Total hasil: {{ $customers->total() }} customer
                </small>
            </div>

            <form action="{{ route('admin.customers.index') }}"
                  method="GET" class="search-form">

                <input type="text" name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama atau email...">

                <button class="btn-search" type="submit">
                    🔍 Cari
                </button>

                <a href="{{ route('admin.customers.index') }}"
                   class="btn-reset">Reset</a>
            </form>
        </div>

        <div class="table-responsive">
        <table class="customer-table">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>CUSTOMER</th>
                    <th>EMAIL</th>
                    <th>ROLE</th>
                    <th>TANGGAL DAFTAR</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>
            @forelse($customers as $index => $customer)
                <tr>
                    <td>{{ $customers->firstItem() + $index }}</td>

                    <td>
                        <div class="customer-name">
                            <span class="customer-avatar">
                                {{ strtoupper(substr($customer->name, 0, 1)) }}
                            </span>
                            {{ $customer->name }}
                        </div>
                    </td>

                    <td>{{ $customer->email }}</td>

                    <td>
                        <span class="customer-role">Customer</span>
                    </td>

                    <td>
                        {{ $customer->created_at
                            ? $customer->created_at->format('d/m/Y')
                            : '-' }}
                    </td>

                    <td>
                        <div class="action-links">

                            <a href="{{ route('admin.customers.show', $customer->id) }}"
                               class="btn-detail">Detail</a>

                            <a href="{{ route('admin.customers.edit', $customer->id) }}"
                               class="btn-edit">Edit</a>

                            <form action="{{ route('admin.customers.destroy', $customer->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus akun customer ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-customer">
                            ♡<br><br>
                            Belum ada customer yang ditemukan.
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
        </div>

        <div class="pagination">
            {{ $customers->links() }}
        </div>

    </div>

</div>
</div>

@endsection
