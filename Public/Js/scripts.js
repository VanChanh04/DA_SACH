// Lắng nghe khi tài liệu đã được tải xong
document.addEventListener('DOMContentLoaded', function () {
    // Dữ liệu cho biểu đồ tỷ lệ doanh thu
    var ctx = document.getElementById('revenuePieChart').getContext('2d');
    
    // Dữ liệu và cấu hình cho biểu đồ
    var revenuePieChart = new Chart(ctx, {
        type: 'pie', // Loại biểu đồ: pie (tròn)
        data: {
            labels: ['Sản phẩm A', 'Sản phẩm B', 'Sản phẩm C'], // Các nhãn
            datasets: [{
                label: 'Doanh thu theo sản phẩm',
                data: [3000000, 4500000, 1500000], // Dữ liệu doanh thu theo từng sản phẩm
                backgroundColor: ['rgba(255, 99, 132, 0.6)', 'rgba(54, 162, 235, 0.6)', 'rgba(255, 206, 86, 0.6)'], // Màu sắc cho các phần của biểu đồ tròn
                borderColor: ['rgba(255, 99, 132, 1)', 'rgba(54, 162, 235, 1)', 'rgba(255, 206, 86, 1)'], // Màu viền
                borderWidth: 1 // Độ dày viền
            }]
        },
        options: {
            responsive: true, // Biểu đồ sẽ phản hồi với kích thước màn hình
            plugins: {
                legend: {
                    position: 'top', // Vị trí của chú thích
                }
            }
        }
    });
});
    // Khi mở modal Cập nhật trạng thái
    $('#updateStatusModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Nút kích hoạt modal
        var orderCode = button.data('order-id'); // Lấy mã đơn hàng
        var currentStatus = button.data('current-status'); // Lấy trạng thái hiện tại

        // Cập nhật giá trị trong form
        var modal = $(this);
        modal.find('#order_code').val(orderCode);
        modal.find('#status').val(currentStatus);
    });

