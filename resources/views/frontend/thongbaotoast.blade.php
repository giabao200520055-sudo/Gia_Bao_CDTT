<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "timeOut": "3000",
        "positionClass": "toast-top-right",
        "showDuration": "300",
        "hideDuration": "1000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    }
</script>

<script type="text/javascript">
    @session('success')
    toastr.success(" {{ $value }}", " ");
    @endsession

    @session('info')
    toastr.info("{{ $value }}", "Thông báo");
    @endsession

    @session('warning')
    toastr.warning("{{ $value }}", "Thông báo");
    @endsession

    @session('error')
    toastr.error("{{ $value }}", "Thông báo");
    @endsession
</script>
