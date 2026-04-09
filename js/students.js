

let modalElement = document.getElementById('addStudentModal');
let addModal = modalElement ? new bootstrap.Modal(modalElement) : null;

$(document).on("click", "#studentsMenu", function(e){
    e.preventDefault();
    $("#studentsSubmenu").slideToggle(200);
});

$("#openAddStudent").click(function(){
    if(addModal) addModal.show();
});