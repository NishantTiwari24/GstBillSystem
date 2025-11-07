document.addEventListener("DOMContentLoaded", function () {
    // Get all input fields
    const totalAmountInput = document.getElementById("total_amount");
    const cgstRateInput = document.getElementById("cgst_rate");
    const sgstRateInput = document.getElementById("sgst_rate");
    const igstRateInput = document.getElementById("igst_rate");

    const cgstAmountInput = document.getElementById("cgst_amount");
    const sgstAmountInput = document.getElementById("sgst_amount");
    const igstAmountInput = document.getElementById("igst_amount");
    const finalTotalInput = document.getElementById("final_total_amount");
    const totalTaxInput = document.getElementById("tax_amount");
    const netAmountInput = document.getElementById("net_amount");

    function calculateTax() {
        let totalAmount = parseFloat(totalAmountInput.value) || 0;
        let cgstRate = parseFloat(cgstRateInput.value) || 0;
        let sgstRate = parseFloat(sgstRateInput.value) || 0;
        let igstRate = parseFloat(igstRateInput.value) || 0;

        // Tax calculations
        let cgstAmount = (totalAmount * cgstRate) / 100;
        let sgstAmount = (totalAmount * sgstRate) / 100;
        let igstAmount = (totalAmount * igstRate) / 100;

        let finalTotal = totalAmount;
        let totalTax = cgstAmount + sgstAmount + igstAmount;
        let netAmount = totalAmount + totalTax;

        // Update values in form
        cgstAmountInput.value = cgstAmount.toFixed(2);
        sgstAmountInput.value = sgstAmount.toFixed(2);
        igstAmountInput.value = igstAmount.toFixed(2);
        finalTotalInput.value = finalTotal.toFixed(2);
        totalTaxInput.value = totalTax.toFixed(2);
        netAmountInput.value = netAmount.toFixed(2);
    }

    // Trigger calculation whenever inputs change
    [totalAmountInput, cgstRateInput, sgstRateInput, igstRateInput].forEach(input => {
        input.addEventListener("input", calculateTax);
    });
});
