import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.toggle-password').forEach(button => {

        button.addEventListener('click', () => {

            const input = document.getElementById(button.dataset.target);

            if (!input) return;

            const icon = button.querySelector('i');

            if (input.type === 'password') {

                input.type = 'text';

                if (icon) {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }

            } else {

                input.type = 'password';

                if (icon) {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }

            }

        });

    });

});

document.addEventListener("DOMContentLoaded", () => {

    const amount = document.getElementById("amount");

    const radios = document.querySelectorAll("input[name='tenor']");

    const summaryAmount = document.getElementById("summaryAmount");

    const summaryInterest = document.getElementById("summaryInterest");

    const summaryTotal = document.getElementById("summaryTotal");

    const summaryInstallment = document.getElementById("summaryInstallment");

    if (
    !amount ||
    !summaryAmount ||
    !summaryInterest ||
    !summaryTotal ||
    !summaryInstallment
){
    return;
}

    function rupiah(value){

        return "Rp " + Number(value).toLocaleString("id-ID");

    }

    function calculate(){

        const nominal = parseFloat(amount.value) || 0;

        const bunga = nominal * 0.25;

        const admin = 50000;

        const total = nominal + bunga + admin;

        let cicilan = "-";

        const tenor = document.querySelector("input[name='tenor']:checked");

        if(tenor){

            if(tenor.value==="harian"){

                cicilan = rupiah(total/25) + " / Hari";

            }

            if(tenor.value==="mingguan"){

                cicilan = rupiah(total/5) + " / Minggu";

            }

        }

        summaryAmount.innerHTML = rupiah(nominal);

        summaryInterest.innerHTML = rupiah(bunga);

        summaryTotal.innerHTML = rupiah(total);

        summaryInstallment.innerHTML = cicilan;

    }
if (amount) {
    amount.addEventListener("input", calculate);
}

if (radios.length) {
    radios.forEach(r => {
        r.addEventListener("change", calculate);
    });
}

});

/*==========================================
    DANARA LOAN CALCULATOR
==========================================*/

document.addEventListener("DOMContentLoaded", function () {

    const amountInput = document.getElementById("amount");

    if (!amountInput) return;

    const tenorInputs = document.querySelectorAll("input[name='tenor']");

    const amountText = document.getElementById("summaryAmount");
    const interestText = document.getElementById("summaryInterest");
    const totalText = document.getElementById("summaryTotal");
    const tenorText = document.getElementById("summaryTenor");
    const installmentText = document.getElementById("summaryInstallment");

    const ADMIN = 50000;

    function rupiah(number){

        return "Rp " + Number(number).toLocaleString("id-ID");

    }

    function calculate(){

        let nominal = parseInt(amountInput.value) || 0;

        let bunga = nominal * 0.25;

        let total = nominal + bunga + ADMIN;

        let tenor = document.querySelector("input[name='tenor']:checked");

        amountText.innerHTML = rupiah(nominal);

        interestText.innerHTML = rupiah(bunga);

        totalText.innerHTML = rupiah(total);

        if(!tenor){

            tenorText.innerHTML="-";

            installmentText.innerHTML="-";

            return;

        }

        if(tenor.value==="harian"){

            tenorText.innerHTML="25 Hari";

            installmentText.innerHTML=
                rupiah(Math.round(total/25))+" / Hari";

        }

        if(tenor.value==="mingguan"){

            tenorText.innerHTML="5 Minggu";

            installmentText.innerHTML=
                rupiah(Math.round(total/5))+" / Minggu";

        }

    }

    amountInput.addEventListener("input",calculate);

    tenorInputs.forEach(function(item){

        item.addEventListener("change",calculate);

    });

    document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('sidebarToggle');

    if (!sidebar || !overlay || !toggleBtn) return;

    function openSidebar() {
        sidebar.classList.add('active');
        overlay.classList.add('active');
    }

    function closeSidebar() {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    }

    toggleBtn.addEventListener('click', function () {
        sidebar.classList.contains('active') ? closeSidebar() : openSidebar();
    });

    overlay.addEventListener('click', closeSidebar);

    // tutup sidebar otomatis saat klik salah satu menu (mobile UX)
    sidebar.querySelectorAll('.menu a').forEach(function (link) {
        link.addEventListener('click', closeSidebar);
    });

    // kalau resize balik ke desktop, pastikan state ke-reset
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1024) {
            closeSidebar();
        }
    });
});


});