@extends('app.app.app')

@section('content')
<div class="card mb-3 shadow-5" style="background-color: #EEEEEE">
    <div class="card-body" style="margin-top:40px">
        <center>
            <h3 class="card-title">GIỎ HÀNG</h3>
        </center>
    </div>
    <br>
</div>

<div class="container">
    <br>
    
    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/trang-chu">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Giỏ hàng</li>
        </ol>
    </nav>
    <br>

    <div class="table-responsive">
        <!-- table-hover -->
        <table class="table" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th scope="col"></th>
                    <th scope="col">Hình ảnh</th>
                    <th scope="col">Tên giày</th>
                    <th scope="col">Size</th>
                    <th scope="col">Đơn giá</th>
                    <th scope="col">Khuyến mãi</th>
                    <th scope="col">Số lượng</th>
                    <th scope="col">Thành tiền</th>
                    <th scope="col">Thay đổi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($giohangs as $id=>$giohang)
                <tr>
                    <th>
                        <div class="form-check info">
                            <input class="form-check-input" type="checkbox" value="{{$id}}" name="check-gio-hang[]" form="thanh-toan" checked/>
                        </div>
                    </th>
                    <td scope="row">
                        <img src="/storage/images/{{$giohang['hinh_anh_1']}}" alt="..." class="img-fluid rounded-start"
                            width="100px" />
                    </td>
                    <td>{{$giohang['ten_giay']}}</td>
                    <td>
                        @if(!empty($giohang['size']))
                            <span class="badge bg-primary">{{ $giohang['size'] }}</span>
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{number_format($giohang['don_gia'])}} VNĐ</td>
                    <td>{{$giohang['khuyen_mai']}}%</td>

                    <form action="/gio-hang/cap-nhat" method="POST">
                        @csrf
                        <input type="hidden" class="form-control" name="id" value="{{$id}}"/>

                        <td>
                            <div class="d-flex">
                                <div class="btn btn-info px-3 mr-1"
                                    onclick="this.parentNode.querySelector('input[type=number]').stepDown()" style="margin-right:2px">
                                    <i class="fas fa-minus"></i>
                                </div>

                                <div class="form-outline" style="width:80px">
                                    <input id="form1" min="1" max="100" name="so_luong" value="{{$giohang['so_luong']}}"
                                        type="number" autocomplete="off" class="form-control" />
                                    <label class="form-label" for="form1">Số lượng</label>
                                </div>&nbsp;

                                <div class="btn btn-info px-3 mr-1"
                                    onclick="this.parentNode.querySelector('input[type=number]').stepUp()">
                                    <i class="fas fa-plus"></i>
                                </div>
                            </div>
                        </td>
                        <td><b>{{number_format($km = sprintf('%d', ($giohang['so_luong'] * $giohang['don_gia']) - ($giohang['so_luong'] * $giohang['don_gia'] * $giohang['khuyen_mai'] * 0.01)))}} VNĐ<b>
                        </td>
                        <td>
                            <button type="submit" class="btn btn-info">Cập nhật</button>

                            <a href="/gio-hang/xoa/id={{$id}}" onclick="return confirm('Bạn có thật sự muốn xóa ?');" type="button"
                                class="btn btn-danger">Xóa</a>
                        </td>
                    </form>
                </tr>
                @endforeach

            </tbody>
        </table>

        <script>
        $(document).ready(function() {
                $('#dataTable').DataTable();
        });
        </script>
    </div>

    <br>
    <br>

    @php
    $tongtien = 0;
    @endphp

    @foreach($giohangs as $id => $giohang)
    @php
    $tongtien += ($giohang['so_luong'] * $giohang['don_gia']) - ($giohang['so_luong'] * $giohang['don_gia'] * $giohang['khuyen_mai'] * 0.01);
    @endphp
    @endforeach


    <div class="card ">
        <div class="card-header">
            <div class="float-start">
                <h4 class="card-title text-success" style="margin-top: 20px">Tổng tiền:  {{number_format($tongtien)}} VNĐ
                </h4>
            </div>
                    <div class="float-end">
                    <a href="/gio-hang/xoa-tat-ca" class="btn btn-danger" style="margin: 15px" onclick="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?');">Xóa toàn bộ</a>
                    <button type="button" id="btnCheckoutGo" class="btn btn-success" style="margin: 15px">Thanh Toán</button>
                </div>
            </div>
        </div>
    </div>
 
    <br>
    <br>

</div>

<!-- Thanh toán form + modal -->
<form id="thanh-toan" action="/thanh-toan" method="POST">
    @csrf

    <div class="modal fade" id="modalKiemTraThongTin" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title fw-bold">Xác nhận thông tin khách hàng</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Tên người nhận</label>
                <input type="text" name="ten_nguoi_nhan" class="form-control" value="{{ $data->ten ?? ($data->name ?? '') }}" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="sdt" class="form-control" value="{{ $data->sdt ?? ($data->phone ?? '') }}" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Địa chỉ nhận</label>
                <input type="text" name="dia_chi_nhan" class="form-control" value="{{ $data->dia_chi_nhan ?? ($data->address ?? '') }}" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Ghi chú</label>
                <textarea name="ghi_chu" class="form-control" rows="2"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Hình thức thanh toán</label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="hinh_thuc_thanh_toan" id="httt_tienmat" value="TIEN_MAT" checked>
                        <label class="form-check-label" for="httt_tienmat">Tiền mặt</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="hinh_thuc_thanh_toan" id="httt_momo" value="MOMO">
                        <label class="form-check-label" for="httt_momo">Momo</label>
                    </div>
                </div>
            </div>
          </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="button" id="btnOpenConfirm" class="btn btn-primary">Xác nhận và tiếp tục</button>
                    </div>
        </div>
      </div>
    </div>

</form>

<!-- Xác nhận cuối trước khi submit -->
<div class="modal fade" id="modalXacNhanThanhToan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Xác nhận thanh toán</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body">
                <p>Bạn sắp thực hiện thanh toán. Tổng tiền: <strong id="confirmAmount">0 VNĐ</strong></p>
                <p id="confirmMethod"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" id="btnProceedPayment" class="btn btn-success">Tiếp tục</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var btnOpen = document.getElementById('btnOpenConfirm');
    var confirmModal = new bootstrap.Modal(document.getElementById('modalXacNhanThanhToan'));
    var mainModalEl = document.getElementById('modalKiemTraThongTin');
    var mainModal = bootstrap.Modal.getOrCreateInstance(mainModalEl);
    var btnProceed = document.getElementById('btnProceedPayment');
    var confirmAmountEl = document.getElementById('confirmAmount');
    var confirmMethodEl = document.getElementById('confirmMethod');
    var openInfoBtn = document.getElementById('btnOpenInfoModal');

    console.log('checkout script init', { btnOpen: !!btnOpen, btnProceed: !!btnProceed, openInfoBtn: !!openInfoBtn });

    // fallback: if bootstrap data attributes don't open the modal (bootstrap not loaded yet), attach click to open
    if (openInfoBtn && !mainModalEl.classList.contains('show')) {
        openInfoBtn.addEventListener('click', function (e) {
            try {
                mainModal.show();
            } catch (err) {
                console.error('Could not open main modal via JS', err);
            }
        });
    }

    btnOpen && btnOpen.addEventListener('click', function () {
        // read total from server-side rendered value
        var total = '{{ number_format($tongtien) }} VNĐ';
        confirmAmountEl.textContent = total;
        var method = document.querySelector('input[name="hinh_thuc_thanh_toan"]:checked');
        confirmMethodEl.textContent = method ? ('Hình thức: ' + (method.nextElementSibling ? method.nextElementSibling.textContent : method.value)) : '';

        // hide main modal and show confirm modal
        mainModal.hide();
        confirmModal.show();
    });

    btnProceed && btnProceed.addEventListener('click', function () {
        // submit the form
        document.getElementById('thanh-toan').submit();
    });
});
</script>

<script>
// Navigate to /thanh-toan with selected items when user clicks Checkout on cart page
document.addEventListener('DOMContentLoaded', function () {
    var btnGo = document.getElementById('btnCheckoutGo');
    if (!btnGo) return;

    btnGo.addEventListener('click', function () {
        // collect checked item ids
        var checks = document.querySelectorAll('input[name="check-gio-hang[]"]:checked');
        var ids = Array.from(checks).map(function(c){ return encodeURIComponent(c.value); });
        if (ids.length === 0) {
            alert('Vui lòng chọn ít nhất một sản phẩm để thanh toán.');
            return;
        }

        // build querystring: check-gio-hang[]=id1&check-gio-hang[]=id2
        var qs = ids.map(function(id){ return 'check-gio-hang[]=' + id; }).join('&');
        var url = '/thanh-toan?' + qs;
        window.location.href = url;
    });
});
</script>
@endsection