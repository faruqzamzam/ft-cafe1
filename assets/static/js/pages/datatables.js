let jquery_datatable = $("#table1").DataTable({
    responsive: true
})
let customized_datatable = $(".custom-datatable").DataTable({
    responsive: true,
    scrollX: false,
    pagingType: 'simple_numbers',

    info: false,

    pageLength: 5,
    lengthChange: false,

    dom:
        "<'table-responsive't>" +
        "<'row align-items-center mt-2'" +
            "<'col-6 col-md-6 d-flex justify-content-start'f>" +
            "<'col-6 col-md-6 d-flex justify-content-end'p>" +
        ">",
    "language": {
        "lengthMenu": "_MENU_ ",
        "search": "",
        "searchPlaceholder": "Search..",
        "paginate": {
            previous: "Prev",
            next: "Next"
        }
    }
})

const setTableColor = () => {
    document.querySelectorAll('.dataTables_paginate .pagination').forEach(dt => {
        dt.classList.add('pagination-primary')
    })
}
setTableColor()
jquery_datatable.on('draw', setTableColor)