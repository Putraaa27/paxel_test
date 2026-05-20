// ANIMATION SCROLL

const boxes = document.querySelectorAll(
    '.req-box, .step-box, .stats-card, .form-container, .admin-container'
);

window.addEventListener('scroll', () => {

    boxes.forEach(box => {

        const boxTop = box.getBoundingClientRect().top;

        if(boxTop < window.innerHeight - 100){

            box.style.opacity = "1";
            box.style.transform = "translateY(0px)";

        }

    });

});

// INITIAL STYLE

boxes.forEach(box => {

    box.style.opacity = "0";
    box.style.transform = "translateY(40px)";
    box.style.transition = "all 0.8s ease";

});

// SEARCH TABLE ADMIN

const searchInput = document.getElementById('searchInput');

if(searchInput){

    searchInput.addEventListener('keyup', function(){

        let filter = searchInput.value.toLowerCase();

        let rows = document.querySelectorAll('table tbody tr');

        rows.forEach(row => {

            let text = row.innerText.toLowerCase();

            if(text.includes(filter)){

                row.style.display = '';

            }else{

                row.style.display = 'none';

            }

        });

    });

}

// BUTTON EFFECT

const buttons = document.querySelectorAll('button, .btn-start');

buttons.forEach(btn => {

    btn.addEventListener('mouseenter', () => {

        btn.style.transform = "translateY(-3px) scale(1.02)";

    });

    btn.addEventListener('mouseleave', () => {

        btn.style.transform = "translateY(0px) scale(1)";

    });

});

// NAVBAR SHADOW

const navbar = document.querySelector('.navbar');

window.addEventListener('scroll', () => {

    if(window.scrollY > 50){

        navbar.style.boxShadow =
        "0 10px 35px rgba(0,0,0,0.08)";

    }else{

        navbar.style.boxShadow =
        "0 8px 30px rgba(0,0,0,0.05)";

    }

});

// FORM SUCCESS EFFECT

const form = document.querySelector('form');

if(form){

    form.addEventListener('submit', () => {

        const button = document.querySelector('button');

        button.innerHTML = "Mengirim...";

    });

}