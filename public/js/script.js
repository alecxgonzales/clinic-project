document.getElementById("appointmentForm")
.addEventListener("submit", function(e){

    e.preventDefault();

    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let date = document.getElementById("date").value;
    let service = document.getElementById("service").value;
    let notes = document.getElementById("notes").value.trim();

    if(
        name === "" || email === "" || phone === "" || date === "" || service === ""){
        alert("Please complete all required fields.");
        return;
    }

    let modal =
    new bootstrap.Modal(document.getElementById("successModal"));

    modal.show();

    // console.log({
    //     name,
    //     email,
    //     phone,
    //     date,
    //     service,
    //     notes
    // });


    this.reset();
});


document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
    link.addEventListener('click', () => {
        const navbarCollapse = document.querySelector('.navbar-collapse');
        const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);

        if (bsCollapse) {
            bsCollapse.hide();
        }
    });
});


