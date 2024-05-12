@if ($message = Session::get('success'))
    <script>
        $(function() {
            toastr.success("{{ $message }}", "Succès !", {
                timeOut: "3000", closeButton: !0
            });
        });
    </script>
@endif
@if ($message = Session::get('info'))
    <script>
        $(function() {
            toastr.info("{{ $message }}", "Information", {
                timeOut: "10000", closeButton: !0
            });
        });
    </script>
@endif
@if ($message = Session::get('warning'))
    <script>
        $(function() {
            toastr.warning("{{ $message }}", "Attention !", {
                timeOut: "5000", closeButton: !0
            });
        });
    </script>
@endif
@if ($message = Session::get('error'))
    <script>
        $(function() {
            toastr.error("{{ $message }}", "Erreur !", {
                timeOut: "5000", closeButton: !0
            });
        });
    </script>
@endif
@if($errors->any())
    @foreach ($errors->all() as $error)
        <script>
            $(function() {
                toastr.error("{{ $error }}", "Erreur !", {
                    timeOut: "5000", closeButton: !0
                });
            });
        </script>
    @endforeach
@endif
