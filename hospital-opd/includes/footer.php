</div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    const showToast = (message, icon = 'success') => {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: icon,
            title: message,
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    };

    $(document).ready(function () {
        $('#liveSearch').on('keyup', function () {
            let value = $(this).val().toLowerCase();
            $('#dataTable tbody tr').filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    });

    const deleteRecord = (id, module) => {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `delete.php`,
                    type: 'POST',
                    data: { id: id },
                    success: function (response) {
                        try {
                            const res = JSON.parse(response);
                            if (res.status === 'success') {
                                showToast(res.message);
                                setTimeout(() => location.reload(), 1500);
                            } else {
                                Swal.fire('Error!', res.message, 'error');
                            }
                        } catch (e) {
                            Swal.fire('Error!', 'Unexpected response from server', 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error!', 'Something went wrong with the AJAX request', 'error');
                    }
                });
            }
        });
    };
</script>

</body>

</html>