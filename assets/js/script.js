document.addEventListener("DOMContentLoaded", function () {

    const ca1 = document.getElementById("ca1");
    const ca2 = document.getElementById("ca2");
    const exam = document.getElementById("exam");

    function validateScores() {

        if (!ca1 || !ca2 || !exam) return;

        if (Number(ca1.value) > 20) {
            ca1.value = 20;
        }

        if (Number(ca2.value) > 20) {
            ca2.value = 20;
        }

        if (Number(exam.value) > 60) {
            exam.value = 60;
        }

        if (Number(ca1.value) < 0) {
            ca1.value = 0;
        }

        if (Number(ca2.value) < 0) {
            ca2.value = 0;
        }

        if (Number(exam.value) < 0) {
            exam.value = 0;
        }
    }

    ca1?.addEventListener("input", validateScores);
    ca2?.addEventListener("input", validateScores);
    exam?.addEventListener("input", validateScores);

});