$(function(){
    $(document).on('click', '.delete-btn', function(e){
        e.preventDefault();
        var deleteUrl = $(this).data('url');

        Swal.fire({
            title: 'Êtes-vous sûr ?',
            text: "de supprimer cet élément ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#007bff',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui, supprimez-le!'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#deleteForm').attr('action', deleteUrl).submit();
            }
        });
    });
});
